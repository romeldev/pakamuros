<?php

namespace Modules\ConsultaExterna\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Common\Servicio;

class TerapiaPlan extends ModelBase {

    protected $table = 'SISJAEN.dbo.ce_terapias_planes';

    protected $primaryKey = 'IdPlan';

    public $timestamps = false;

    const ESTADO_REGISTRADO = 1;
    const ESTADO_ENCURSO = 2;
    const ESTADO_FINALIZADO = 3;

    protected $fillable = [
        'IdAtencion',
        'IdServicio',
        'IdMedico',
        'Fecha',
        'Estado',
        'Indicaciones',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdServicio' => 'integer',
        'IdMedico' => 'integer',
        'IdAtencion' => 'integer',
        'Estado' => 'integer',
        'Fecha' => 'datetime',
    ];

    public function ordenes()
    {
        return $this->hasMany(TerapiaOrden::class, 'IdPlan', 'IdPlan');
    }

    public function atencionTerapiaDiagnosticos()
    {
        return $this->hasMany(AtencionTerapiaDiagnostico::class, 'IdAtencionTerapia', 'IdAtencionTerapia');
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'IdServicio', 'IdServicio');
    }

    public function medico()
    {
        return $this->belongsTo(Medico::class, 'IdMedico', 'IdMedico');
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }

    public function terapias()
    {
        return $this->belongsToMany(Terapia::class, 'ce_terapias_ordenes', 'IdPlan', 'IdTerapia')
        ->withPivot(['IdOrden', 'Cantidad']);
    }

    public function saveData($request)
    {
        if(!$this->IdAtencionTerapia) {
            $this->IdAtencion = $request->IdAtencion;
            $this->IdServicio = $request->IdServicio;
            $this->IdMedico = $request->IdMedico;
            $this->Fecha = $request->Fecha;
            $this->Estado = self::ESTADO_REGISTRADO;
            $this->save();
        }
        $this->Indicaciones = $request->Indicaciones;
        $this->save();
        $this->saveTerapias($request->Terapias);
        return $this;
    }

    public function saveTerapias($data)
    {
        $data = collect($data);

        $data = $data->mapWithKeys(function($item){
            return [
                $item['IdTerapia'] => [
                    'Cantidad' => $item['Cantidad']
                ]
            ];
        })->toArray();

        $this->terapias()->sync($data);
    }

    public function deleteData()
    {
        $this->terapias()->delete();
        return $this->delete();
    }
}

