<?php

namespace Modules\Center\Services;

use App\SIGH\Models\Common\Atencion;
use Modules\Center\Http\Resources\Json\TramaResource;

// TODO: deprecated, this class generate json trama from Atencion model
class TramaBuilder
{
    /**
     * Construye la trama a partir del ID de atención y el formato especificado.
     *
     * @param int $IdAtencion El ID de la atención, debe ser un número entero.
     * @param string $format El formato de salida. Puede ser uno de los siguientes:
     *                       'array', 'json', 'text'. Default: 'array'.
     * @return mixed La trama construida en el formato especificado.
     */
    public static function generate($IdAtencion, $format='array')
    {
        $atencion = Atencion::find($IdAtencion);
        $resource = new TramaResource($atencion);

        if($format==='text'){
            return $resource->toJson();
        }else if($format==='array') {
            return json_decode($resource->toJson(), true);
        }else if($format==='json') {
            return json_decode($resource->toJson(), false);
        }else {
            throw new \InvalidArgumentException('Formato no soportado.');
        }
    }
}