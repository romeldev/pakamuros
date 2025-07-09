<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;
use Modules\Laboratorio\Models\v1\Orden;

class RespuestaChecklist extends ModelBase
{
    use \Awobaz\Compoships\Compoships;
    protected $table = 'cqx_respuesta_checklist';
    protected $primaryKey = 'IdRespuesta';
    public $timestamps = false;
    protected $fillable = [
        'Respuesta',
        'IdOrdenLaboratorio',
        'Observacion',
        'IdItem',
        'IdSolicitud'
    ];
    protected $casts = [
        'IdItem' => 'integer',
        'IdOrdenLaboratorio' => 'integer',
        'Respuesta' => 'array'

    ];
    public function item()
    {
        return $this->belongsTo(ItemChecklist::class, 'IdItem', 'IdItem')->withDefault();
    }
      public function respuestChecklist()
    {
        return $this->hasOne(SOPSolicitud::class, 'id', 'IdSolicitud')->withDefault();
    }
         public function orden()
    {
        return $this->hasOne(Orden::class, 'IdOrdenLaboratorio', 'IdOrdenLaboratorio')->withDefault();
    }

    public function saveData($data)
    {
        $this->Respuesta = $data['resultados'];

        // Solo asigna IdSolicitud si es nuevo
        if (!$this->exists) {
            $this->IdSolicitud = $data['IdSolicitudSop'];
        }
        $this->save();
        return $this;
    }
    


    // public function saveData($data)
    // {
    //     $IdSolicitud = $data['IdSolicitudSop'];
    //     $resultados = $data['resultados'];
    //     $registros = [];

    //     foreach ($resultados as $resultado) {
    //         $registros[] = [
    //             'IdSolicitud' => $IdSolicitud,
    //             'Respuesta'  => $resultado['Respuesta'],
    //             'Observacion' => $resultado['Observacion'] ?? '',
    //             'IdItem' => $resultado['IdItem'] ?? '',
    //         ];
    //     }

    //     return self::insert($registros);
    // }


}
