<?php

namespace App\SIGH\Models\ConsultaExterna;

use App\Models\ModelSIGH;
use App\SIGH\Models\Maestra\TipoServicio;
use App\SIGH\Models\Maestra\TipoTurno;
use Modules\Common\Models\TipoHorario;

class Turno extends ModelSIGH {

    protected $table = 'Turnos';

    protected $primaryKey = 'IdTurno';

    protected $fillable = [
        'Codigo',
        'Descripcion',
        'HoraInicio',
        'HoraFin',
        'IdTipoServicio',
        'IdEspecialidad',
        'IdTipoTurnoRef',
        'IdTipoHorario',
        'InicioBreak',
        'FinBreak',
        'Estado'
    ];

    protected $casts = [
        'IdTipoServicio' => 'integer',
        'IdEspecialidad' => 'integer',
        'IdTipoTurnoRef' => 'integer',
        'IdTipoHorario' => 'integer',
        /*'HoraInicio'=> 'datetime',
        'HoraFin'=> 'datetime',*/
        'InicioBreak'=> 'datetime',
        'FinBreak'=> 'datetime',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTurno,
                'text'  => $item->Descripcion,
            ];
        });
    } 

    public function TipoServicio(){
        return $this->belongsTo(TipoServicio::class,'IdTipoServicio');
    }

    public function TipoTurno(){
        return $this->belongsTo(TipoTurno::class,'IdTurno');
    }

    public function TipoHorario(){
        return $this->belongsTo(TipoHorario::class,'IdTipoHorario');
    }

    public function saveData($request){        
        $this->Codigo=$request->Codigo;
        $this->Descripcion=$request->Descripcion;
        $this->HoraInicio=$request->HoraInicio;
        $this->HoraFin=$request->HoraFin;
        $this->InicioBreak=$request->InicioBreak;
        $this->FinBreak=$request->FinBreak;        
        $this->Estado=$request->Estado;
        $this->IdTipoServicio=$request->IdTipoServicio;
        $this->IdTipoTurnoRef=$request->IdTipoTurnoRef;
        $this->IdTipoHorario=$request->IdTipoHorario;                
        $this->save();   
        return $this;
    } 
    public function deleteData(){
        return $this->delete();
    } 
    // public static function displaySelect()
    // {
    //     // Obtener solo los turnos con estado = 1
    //     return self::where('Estado', 1)->pluck('Descripcion', 'IdTurno');
    // }
    public function programacionMedica()
    {
        return $this->hasMany(ProgramacionMedica::class, 'IdPeriodoProgramacion');
    }

}
