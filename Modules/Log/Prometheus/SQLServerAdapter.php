<?php

namespace Modules\Log\Prometheus;

use Illuminate\Support\Facades\DB;
use Prometheus\MetricFamilySamples;
use Prometheus\Storage\Adapter;

class SQLServerAdapter implements Adapter
{
    protected $connection;

    public function __construct()
    {
        $this->connection = DB::connection();
        $this->initializeSchema();
    }

    protected function initializeSchema(): void
    {
        if (! $this->connection->getSchemaBuilder()->hasTable('metrics')) {
            $this->connection->getSchemaBuilder()->create('metrics', function ($table) {
                $table->string('name');
                $table->text('labels')->nullable();
                $table->string('labels_hash', 64);
                $table->double('value');
                $table->string('type')->default('counter');
                $table->dateTime('created_at', 7)->nullable();
                $table->dateTime('updated_at', 7)->nullable();
                $table->unique(['name', 'labels_hash']);
            });
        }
    }

    public function collect(): array
    {
        $metrics = [];
        $rows = $this->connection->table('metrics')->get();

        $grouped = [];

        foreach ($rows as $row) {
            $labels = json_decode($row->labels ?? '[]', true);
            $baseName = $row->name;
            $type = $row->type ?? 'counter'; // 👈 tipo real desde la BD

            // Agrupar summary (_count y _sum)
            if (str_ends_with($baseName, '_count')) {
                $name = substr($baseName, 0, -6);
                $key = json_encode($labels);
                $grouped[$name]['type'] = 'summary';
                $grouped[$name]['data'][$key] = array_merge($grouped[$name]['data'][$key] ?? [], [
                    'labelNames' => array_keys($labels),
                    'labelValues' => array_values($labels),
                    'count' => $row->value,
                ]);
            } elseif (str_ends_with($baseName, '_sum')) {
                $name = substr($baseName, 0, -4);
                $key = json_encode($labels);
                $grouped[$name]['type'] = 'summary';
                $grouped[$name]['data'][$key] = array_merge($grouped[$name]['data'][$key] ?? [], [
                    'labelNames' => array_keys($labels),
                    'labelValues' => array_values($labels),
                    'sum' => $row->value,
                ]);
            } else {
                // Counter o gauge u otro
                $grouped[$baseName]['type'] = $type;
                $grouped[$baseName]['samples'][] = [
                    'name' => $baseName,
                    'labelNames' => array_keys($labels),
                    'labelValues' => array_values($labels),
                    'value' => $row->value,
                ];
            }
        }

        // Construir MetricFamilySamples
        foreach ($grouped as $name => $data) {
            if ($data['type'] === 'summary') {
                $samples = [];

                foreach ($data['data'] as $entry) {
                    if (isset($entry['count'])) {
                        $samples[] = [
                            'name' => $name . '_count',
                            'labelNames' => $entry['labelNames'],
                            'labelValues' => $entry['labelValues'],
                            'value' => $entry['count'],
                        ];
                    }

                    if (isset($entry['sum'])) {
                        $samples[] = [
                            'name' => $name . '_sum',
                            'labelNames' => $entry['labelNames'],
                            'labelValues' => $entry['labelValues'],
                            'value' => $entry['sum'],
                        ];
                    }
                }

                $metrics[] = new MetricFamilySamples([
                    'name' => $name,
                    'type' => 'summary',
                    'help' => '',
                    'labelNames' => [],
                    'samples' => $samples,
                ]);
            } else {
                $metrics[] = new MetricFamilySamples([
                    'name' => $name,
                    'type' => $data['type'], // ahora es correcto: gauge o counter
                    'help' => '',
                    'labelNames' => [],
                    'samples' => $data['samples'],
                ]);
            }
        }

        return $metrics;
    }


    public function updateCounter(array $data): void
    {
        $this->updateMetric($data, true);
    }

    public function updateGauge(array $data): void
    {
        $data['type'] = 'gauge';
        $this->updateMetric($data, false);
    }

    public function updateHistogram(array $data): void
    {
        $labelsArray = array_combine($data['labelNames'], $data['labelValues']);
        $labelsJson = json_encode($labelsArray);
        $labelsHash = hash('sha256', $labelsJson);
        $baseName = $data['name'];
        $observedValue = $data['value'];
        $buckets = $data['buckets'] ?? [];

        // 1. Actualizar todos los buckets <= value
        foreach ($buckets as $bucket) {
            if ($observedValue <= $bucket) {
                $bucketLabels = array_merge($labelsArray, ['le' => (string)$bucket]);
                $this->updateMetric([
                    'name' => $baseName . '_bucket',
                    'labelNames' => array_keys($bucketLabels),
                    'labelValues' => array_values($bucketLabels),
                    'value' => 1,
                    'type' => 'histogram',
                ], true);
            }
        }

        // 2. Siempre actualizar bucket +Inf
        $infLabels = array_merge($labelsArray, ['le' => '+Inf']);
        $this->updateMetric([
            'name' => $baseName . '_bucket',
            'labelNames' => array_keys($infLabels),
            'labelValues' => array_values($infLabels),
            'value' => 1,
            'type' => 'histogram',
        ], true);

        // 3. Actualizar _count
        $this->updateMetric([
            'name' => $baseName . '_count',
            'labelNames' => array_keys($labelsArray),
            'labelValues' => array_values($labelsArray),
            'value' => 1,
            'type' => 'histogram',
        ], true);

        // 4. Actualizar _sum
        $this->updateMetric([
            'name' => $baseName . '_sum',
            'labelNames' => array_keys($labelsArray),
            'labelValues' => array_values($labelsArray),
            'value' => $observedValue,
            'type' => 'histogram',
        ], true);
    }

    public function wipeStorage(): void
    {
        $this->connection->table('metrics')->truncate();
    }

    protected function now() {
        return now()->format('d-m-Y H:i:s.u');
    }

    protected function updateMetric(array $data, bool $isIncrement): void
    {
        $labelsArray = array_combine($data['labelNames'], $data['labelValues']);
        $labelsJson = json_encode($labelsArray);
        $labelsHash = hash('sha256', $labelsJson);
        $metricType = $data['type'] ?? 'counter';

        $existing = $this->connection->table('metrics')
            ->where('name', $data['name'])
            ->where('labels_hash', $labelsHash)
            ->first();

        if ($existing) {
            $newValue = $isIncrement ? $existing->value + $data['value'] : $data['value'];

            $this->connection->table('metrics')
                ->where('name', $data['name'])
                ->where('labels_hash', $labelsHash)
                ->update([
                    'value' => $newValue,
                    'updated_at' => $this->now(),
                    'type' => $metricType,
                ]);
        } else {
            $this->connection->table('metrics')->insert([
                'name' => $data['name'],
                'labels' => $labelsJson,
                'labels_hash' => $labelsHash,
                'value' => $data['value'],
                'type' => $metricType,
                'created_at' => $this->now(),
                'updated_at' => $this->now(),
            ]);
        }
    }


    public function updateSummary(array $data): void
    {
        $labelsArray = array_combine($data['labelNames'], $data['labelValues']);
        $labelsJson = json_encode($labelsArray);
        $labelsHash = hash('sha256', $labelsJson);
        $baseName = $data['name'];

        foreach (['_count' => 1, '_sum' => $data['value']] as $suffix => $value) {
            $name = $baseName . $suffix;
            $existing = $this->connection->table('metrics')
                ->where('name', $name)
                ->where('labels_hash', $labelsHash)
                ->first();

            if ($existing) {
                $this->connection->table('metrics')
                    ->where('name', $name)
                    ->where('labels_hash', $labelsHash)
                    ->update([
                        'value' => $existing->value + $value,
                        'updated_at' => $this->now(),
                    ]);
            } else {
                $this->connection->table('metrics')->insert([
                    'name' => $name,
                    'labels' => $labelsJson,
                    'labels_hash' => $labelsHash,
                    'value' => $value,
                    'created_at' => $this->now(),
                    'updated_at' => $this->now(),
                ]);
            }
        }
    }
}
