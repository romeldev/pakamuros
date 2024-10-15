<?php

namespace Modules\Center\Models;

use Illuminate\Support\Facades\Http;
use App\Models\ModelBase;
use Illuminate\Support\Facades\DB;

class TramaFhir extends ModelBase
{
    protected $table = 'SISJAEN.dbo.TramasFhir';

    protected $primaryKey = 'IdAtencion'; // = IdAtencion

    public $incrementing = false;

    const CREATED_AT = 'FechaRegistro';
    const UPDATED_AT = 'FechaActualiza';

    const ESTADO_REGISTRADO = 1;
    const ESTADO_PROCESANDO = 2;
    const ESTADO_COMPLETADO = 3;
    const ESTADO_FALLIDO = 4;

    protected $fillable = [
        'IdAtencion',
        'Uuid',
        'ReqData',
        'ResData',
        'Estado',
        'ResCodigo',
        'FechaEnvio',
        'FechaRegistro',
        'FechaActualiza',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'Uuid' => 'string',
        'ReqData' => 'array',
        'ResData' => 'array',
        'Estado' => 'integer',
        'ResCodigo' => 'string',
        'FechaEnvio' => 'datetime:Y-m-d H:i:s',
        'FechaRegistro' => 'datetime:Y-m-d H:i:s',
        'FechaActualiza' => 'datetime:Y-m-d H:i:s',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdRegistro', 'IdAtencion');
    }

    public static function send($IdSyncAtencion)
    {
        // Iniciar una transacción
        DB::beginTransaction();

        $lockedModel = self::where('IdSyncAtencion', $IdSyncAtencion)
                                ->lockForUpdate()
                                ->first();

        try {
            // Actualizar el estado a 'Processing'
            $lockedModel->Status = self::ESTADO_PROCESANDO;
            $lockedModel->SentAt = now();
            $lockedModel->save();

            sleep(30);

            // Realizar la solicitud HTTP
            $response = Http::withHeaders([
                'Accept' => 'application/json',
            ])->post('http://pkcenter.test/api/repo/atenciones/registrar', $lockedModel->Payload);

            if ($response->successful()) {
                $externalId = $response->json()['data']['uuid'] ?? null;
                if ($externalId) {
                    $lockedModel->Uuid = $externalId;
                    $lockedModel->Status = self::ESTADO_COMPLETADO;
                    $lockedModel->ResponseMessage = 'Datos enviados correctamente.';
                } else {
                    $lockedModel->Status = self::ESTADO_FALLIDO;
                    $lockedModel->ResponseMessage = 'No se pudo obtener el UUID.';
                }
            } else if ($response->status() == 422) {
                $responseError = $response->json();
                $lockedModel->Status = self::ESTADO_FALLIDO;
                $lockedModel->ResponseMessage = 'Error de validación de datos.';
                $lockedModel->ResponseErrors = json_encode($responseError['errors']);
            } else {
                $lockedModel->Status = self::ESTADO_FALLIDO;
                $lockedModel->ResponseMessage = 'Error HTTP: ' . $response->status();
            }

            $lockedModel->ResponseCode = $response->status();

            // Guardar la respuesta recibida
            $lockedModel->ReceivedAt = now();
            $lockedModel->save();

            // Confirmar la transacción
            DB::commit();

        } catch (\Exception $e) {
            // En caso de error, hacer rollback de la transacción
            DB::rollBack();

            // Manejar la excepción
            $lockedModel->Status = self::ESTADO_FALLIDO;
            $lockedModel->ResponseCode = 'EXCEPTION';
            $lockedModel->ResponseMessage = $e->getMessage();
            $lockedModel->ReceivedAt = now();
            $lockedModel->save();

            throw $e;
        } finally {
            dd([
                'IdAtencion' => $lockedModel->IdAtencion,
                'Status' => $lockedModel->Status,
                'SentAt' => $lockedModel->SentAt->format('Y-m-d H:i:s'),
                'ReceivedAt' => $lockedModel->ReceivedAt->format('Y-m-d H:i:s'),
                'ResponseCode' => $lockedModel->ResponseCode,
                'ResponseMessage' => $lockedModel->ResponseMessage,
                'ResponseErrors' => $lockedModel->ResponseErrors,
                'CreatedAt' => $lockedModel->CreatedAt->format('Y-m-d H:i:s'),
            ]);
        }
    }
}
