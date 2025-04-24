<?php

namespace Modules\Log\Prometheus;

use Illuminate\Support\Facades\DB;
use Prometheus\MetricFamilySamples;
use Prometheus\Storage\Adapter;

class SQLiteAdapter implements Adapter
{
    protected $connection;

    public function __construct()
    {
        // $this->connection = DB::connection('prometheus');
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
                $table->timestamps();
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
        // Implementación opcional si planeas usar histogramas
    }

    public function wipeStorage(): void
    {
        $this->connection->table('metrics')->truncate();
    }

    protected function updateMetric(array $data, bool $isIncrement): void
    {
        $labelsJson = json_encode(array_combine($data['labelNames'], $data['labelValues']));

        $existing = $this->connection->table('metrics')
            ->where('name', $data['name'])
            ->where('labels', $labelsJson)
            ->first();

        $metricType = $data['type'] ?? 'counter'; // ✅ recibe el tipo si está presente

        if ($existing) {
            $newValue = $isIncrement ? $existing->value + $data['value'] : $data['value'];

            $this->connection->table('metrics')
                ->where('name', $data['name'])
                ->where('labels', $labelsJson)
                ->update([
                    'value' => $newValue,
                    'updated_at' => now(),
                    'type' => $metricType,
                ]);
        } else {
            $this->connection->table('metrics')->insert([
                'name' => $data['name'],
                'labels' => $labelsJson,
                'value' => $data['value'],
                'type' => $metricType,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }


    public function updateSummary(array $data): void
    {
        $labelsJson = json_encode(array_combine($data['labelNames'], $data['labelValues']));
        $baseName = $data['name'];

        // Guardar _count
        $countName = "{$baseName}_count";
        $countRow = $this->connection->table('metrics')
            ->where('name', $countName)
            ->where('labels', $labelsJson)
            ->first();

        if ($countRow) {
            $this->connection->table('metrics')
                ->where('name', $countName)
                ->where('labels', $labelsJson)
                ->update([
                    'value' => $countRow->value + 1,
                    'updated_at' => now(),
                ]);
        } else {
            $this->connection->table('metrics')->insert([
                'name' => $countName,
                'labels' => $labelsJson,
                'value' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Guardar _sum
        $sumName = "{$baseName}_sum";
        $sumRow = $this->connection->table('metrics')
            ->where('name', $sumName)
            ->where('labels', $labelsJson)
            ->first();

        if ($sumRow) {
            $this->connection->table('metrics')
                ->where('name', $sumName)
                ->where('labels', $labelsJson)
                ->update([
                    'value' => $sumRow->value + $data['value'],
                    'updated_at' => now(),
                ]);
        } else {
            $this->connection->table('metrics')->insert([
                'name' => $sumName,
                'labels' => $labelsJson,
                'value' => $data['value'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
