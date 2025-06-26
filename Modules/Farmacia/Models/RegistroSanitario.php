<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use Illuminate\Support\Facades\Http;
use Modules\Common\Models\Parametro;

class RegistroSanitario extends ModelSIGH
{
    protected $table        = 'FarmRegistrosSanitarios';
    public $timestamps = true;
    const SIN_REGISTRO = 'SINREG';

    protected $fillable = [
        'Producto',
        'Rubro',
        'Clasificacion',
        'Composicion',
        'CondicionVenta',
        'ExpFormula',
        'FormaFarmaceutica',
        'Liberacion',
        'Presentacion',
        'ViasAdministracion',
        'Titular',
        'CatTitular',
        'Fabricante',
        'Procedencia',
        'PaisFabricacion',
        'Representante',
        'Estado',
        'Situacion',
        'RegistroSanitario',
        'RegistroSanitarioAnterior',
        'FechaAutorizacion',
        'FechaVencimiento',
    ];

    protected $casts = [
        // 'FechaAutorizacion' => 'date',
        'FechaVencimiento' => 'date',
    ];

    public function getVencidoAttribute(): bool
    {
        return $this->FechaVencimiento ? $this->FechaVencimiento->isPast() : false;
    }


    /**
     * Busca un registro sanitario en la BD por su código.
     * Si no existe, realiza la petición a la API, mapea los datos y crea el registro.
     *
     * @param string $registro Código de registro sanitario.
     * @return RegistroSanitario|null
     * @throws \Exception
     */
    public static function findOrFetch(string $registro)
    {
        // Primero se busca en la BD por el campo "RegistroSanitario"
        $registroSanitario = self::where('RegistroSanitario', $registro)->first();
        if ($registroSanitario) {
            return $registroSanitario;
        }

        try {
            // Definir la URL de la API; se asume que la URL base está en la configuración
            // $urlBase = Parametro::findKey('FARMACIA.ApiScrapingDigemid');
            // $url = $urlBase . '/scraper/digemid/find/' . $registro;
            // $res = Http::get($url);
            // $json = $res->json();
            // if ($res->status() !== 200) {
            //     throw new \Exception($json['message'], 1);
            // };

            $resp = digemid_scrap($registro);
            if (!$resp) {
                throw new \Exception('Error al realizar la petición a la API de Digemid', 1);
            }
            if (!$resp->success) {
                throw new \Exception($resp->error, 1);
            }
            $json = json_decode($resp->output, true);
            // Verificar que la respuesta sea un array con al menos un elemento
            if (is_array($json) && count($json) > 0) {
                // Tomar el primer registro de la respuesta
                $temp = $json[0];
                $payload = $temp['payload'] ?? [];

                // Mapear los campos del payload a los atributos de la tabla
                $attributes = [
                    'Producto'                => $payload['Producto'] ?? null,
                    'Rubro'                   => $payload['Rubro'] ?? null,
                    'Clasificacion'           => $payload['Clasificación'] ?? null,
                    'Composicion'             => $payload['Composición'] ?? null,
                    'CondicionVenta'          => $payload['Condición de Venta'] ?? null,
                    'ExpFormula'              => $payload['Exp. de la Fórmula C.C.'] ?? null,
                    'FormaFarmaceutica'       => $payload['Forma Farmacéutica'] ?? null,
                    'Liberacion'              => $payload['Liberación'] ?? null,
                    'Presentacion'            => $payload['Presentación'] ?? null,
                    'ViasAdministracion'      => $payload['Vías de Administración'] ?? null,
                    'Titular'                 => $payload['Titular'] ?? null,
                    'CatTitular'              => $payload['Cat. Titular'] ?? null,
                    'Fabricante'              => $payload['Fabricante'] ?? null,
                    'Procedencia'             => $payload['Procedencia'] ?? null,
                    'PaisFabricacion'         => $payload['Pais Fabricación'] ?? null,
                    'Representante'           => $payload['Representante'] ?? null,
                    'Estado'                  => $payload['Estado'] ?? $payload['Situación'] ?? null,
                    'Situacion'               => $payload['Situación'] ?? null,
                    'RegistroSanitario'       => $payload['R.S'] ?? $registro,
                    'RegistroSanitarioAnterior' => $payload['R.S Anterior'] ?? null,
                    'FechaAutorizacion'       => isset($payload['Fecha Autorizacion'])
                        ? date('Y-m-d', strtotime($payload['Fecha Autorizacion']))
                        : null,
                    // Usamos 'Fecha Venc' del payload, o en su defecto, el campo expires_at de la respuesta principal
                    'FechaVencimiento'        => isset($payload['Fecha Venc'])
                        ? date('Y-m-d', strtotime($payload['Fecha Venc']))
                        : ($temp['expires_at'] ?? null),
                ];

                // Crear el registro en la base de datos
                $registroSanitario = self::create($attributes);
                return $registroSanitario;
            } else {
                // Si no se encontró ningún dato en la respuesta de la API
                return null;
            }
        } catch (\Exception $e) {
            // Aquí puedes optar por registrar el error o relanzar la excepción
            throw $e;
        }
    }
}
