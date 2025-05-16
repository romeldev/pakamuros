<?php

namespace Modules\Refcon\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class BandejaReferidoEnviadoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $datos = $this['datos'];
        return [
            'codigo' => $this['codigo'],
            'mensaje' => $this['mensaje'],
            'datos' => isset($datos['total']) ? [
                'paginate' => [
                    'paginas' => $datos['paginas'],
                    'porPagina' => (int)$datos['porPagina'],
                    'total' => $datos['total'],
                ],
                'datos' => collect($datos['datos'])->map(function($item){
                    $data = $item['data'];
                    return [
                        //'RowNum' => $item['rownum'],
                        //'Data' => [
                            'CodigoEstado' => $data['codigoEstado'],
                            'Estado' => $data['estado'],
                            'IdReferencia' => $data['idReferencia'],
                            'Numero' => $data['numeroReferencia'],
                            'CodigoUpsOrigen' => $data['upsOrigen'],
                            'UpsOrigen' => $data['descUpsOrigen'],
                            'FechaObservacion' => Carbon::createFromFormat('Ymd', $data['fechaObservado'])->format('d/m/Y'),
                            'Observacion' => $data['detalleObservacion'],

                        //]
    
                    ];
                }),
            ] : $datos
        ];
    }
}
