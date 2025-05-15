<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;
use Modules\Refcon\Models\Maestro\Profesion;

class TipoEmpleado extends ModelSIGH {

    protected $table = 'TiposEmpleado';

    protected $primaryKey = 'IdTipoEmpleado';

    protected $fillable = [
        'Descripcion',
        'TipoEmpleadoSIS',
        'TipoEmpleadoHIS',
        'EsProgramado',
        'EsColegiatura',
        'Estado',
        'CodigoProfesionRefcon'
    ];

    protected $casts = [
        'EsProgramado' => 'boolean',
        'EsColegiatura' => 'boolean',
        'TipoEmpleadoHIS' => 'integer',
        'TipoEmpleadoSIS' => 'string',
        'Estado' => 'boolean',
    ];

    public function profesionHis()
    {
        return $this->belongsTo(HisProfesion::class, 'TipoEmpleadoHIS', 'IdProfesion');
    }

    public function profesionRefcon()
    {
        return $this->belongsTo(Profesion::class, 'CodigoProfesionRefcon', 'Codigo')->withDefault();
    }

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoEmpleado,
                'text'  => $item->Descripcion
            ];
        });
    }

    public function getIdTipoPersonalAttribute()
    {
        if($this->TipoEmpleadoSIS){
            return $this->TipoEmpleadoSIS? str_pad($this->TipoEmpleadoSIS, 2, '0', STR_PAD_LEFT): null;
        }else {
            return null;
        }
    }

    public function saveData($request)
    {
        $this->Descripcion = $request->Descripcion;
        $this->TipoEmpleadoSIS = $request->TipoEmpleadoSis;
        $this->TipoEmpleadoHIS = $request->TipoEmpleadoHis;
        $this->EsProgramado = $request->EsProgramado?? false;
        $this->EsColegiatura = $request->EsColegiatura?? false;
        $this->CodigoProfesionRefcon = $request->CodigoProfesionRefcon;
        $this->save();
        // dd('TipoEmpleado', $this->toArray());
        return $this;
    }

    public function deleteData(){
        return $this->delete();
    }
}
