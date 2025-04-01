<?php

namespace Modules\Fhir\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Modules\Fhir\Models\SyncResource;

class SyncResourceToServer implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected int $modelResourceId;

    public function __construct(int $modelResourceId)
    {
        $this->onQueue('fhir');
        $this->modelResourceId = $modelResourceId;
    }

    public function handle()
    {

        DB::transaction(function () {
            try {
                $serverUrl = "https://dyaku.minsa.gob.pe/fhir";
                $record = SyncResource::where('id', $this->modelResourceId)->lockForUpdate()->first();

                if(!$record || $record->status !== SyncResource::STATUS_PENDING) {
                    return;
                }

                $record->status = SyncResource::STATUS_PROCESING;
                $record->save();

                $resourceId = $record->resource_id;
                $resourceType = $record->resource_type;
                $payload = $record->payload;
                $endpoint = $serverUrl . '/' . $resourceType;
                $method = 'post';

                // verificar si se crear o se actualiza
                if($resourceId) {
                    $endpoint .= '/' . $resourceId;
                    $method = 'put';
                    $payload['id'] = $resourceId;
                }

                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . config('fhir.token'),
                    'Content-Type' => 'application/fhir+json',
                ])->$method($endpoint, $payload);

                $resCode = $response->status();
                $resBody = $response->body();



                if ($resCode === 200 || $resCode === 201) {
                    $resBody = json_decode($resBody, true);
                    $record->status = SyncResource::STATUS_SYNCED;
                    $record->resource_id = $resBody['id'] ?? null;
                    $record->synced_at = now();
                } else {
                    $record->status = SyncResource::STATUS_ERROR;
                    $record->error = json_encode(json_decode($resBody, true));
                    // \Log::info('code: ' . $resCode);
                    \Log::info('body: ' . json_encode(json_decode($resBody, true)));
                }

                // $record->save();
            } catch (\Throwable $e) {
                $record->status = SyncResource::STATUS_ERROR;
                $record->error = $e->getMessage();
                // $record->save();
                // \Log::error("FHIR job exception [{$record->resource_type}]: " . $e->getMessage());
            } finally {
                $record->save();
            }

        });
    }
}
