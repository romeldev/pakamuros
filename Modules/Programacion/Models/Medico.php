<?php

namespace Modules\Programacion\Models;
use App\Models\ModelSIGH;
use Modules\Common\Models\Empleado;
use Modules\Common\Models\MedicoEspecialidad;

class Medico extends ModelSIGH
{
    protected $table = 'Medicos';
    protected $primaryKey = 'IdMedico';

    protected $fillable = [
        'Colegiatura',
        'IdEmpleado',
        'LoteHIS',
        'idColegioHIS',
        'rne',
        'egresado',
    ];

    protected $casts = [
        'IdEmpleado' => 'integer',
        'egresado' => 'boolean',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdMedico,
                'text'  => $item->DatoMedico,     
                'MedicoEspecialidad'=>$item->MedicoEspecialidad,           
            ];
        });
    }
    public function scopeActivosDisplaySelect($builder)
    {
        return $builder->with('Empleado')
                ->whereHas('Empleado', function ($query) {
                    $query->where('esActivo', true);
                })
                ->get()->transform(function ($item) {
            return [
                'value' => $item->IdMedico,
                'text'  => $item->DatoMedico,     
                'MedicoEspecialidad'=>$item->MedicoEspecialidad,           
            ];
        });
    }

    public function scopeDisplaySelectHis($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdMedico,
                'text'  => $item->DatoMedico,     
                'Empleado'=>[
                    'IdEmpleado' => $item->Empleado->IdEmpleado,
                    'Empleado' => $item->Empleado->ApellidosNombres,
                    'IdSexo' => $item->Empleado->IdTipoSexo,
                    'NumeroDocumento' => $item->Empleado->NroDocumento,
                    'IdTipoDocumento' => $item->Empleado->idTipoDocumento,
                    'IdPais' => $item->Empleado->pais,
                    'IdTipoEmpleado' => $item->Empleado->IdTipoEmpleado,
                    'IdCondicion' => $item->Empleado->IdCondicionTrabajo,
                    'FechaNacimiento' => $item->Empleado->FechaNacimiento,
                ],           
            ];
        });
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'IdEmpleado', 'IdEmpleado')->withDefault();
    }

    public function MedicoEspecialidad()
    {     
        return $this->hasMany(MedicoEspecialidad::class, 'IdMedico' , 'IdMedico');
    }

    public function getDatoMedicoAttribute()
    {
        return $this->Empleado->ApellidosNombres;
    }   
}
