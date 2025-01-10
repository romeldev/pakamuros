<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelBase;

class PacienteVinculo extends ModelBase {

    protected $table = 'PacienteVinculos';

    protected $primaryKey = 'IdPacienteVinculo';
    public $timestamps = false;

    protected $fillable = [
        'IdPaciente',
        'IdVinculoRol',
        'IdParentesco',
        'IdTipoDoc',
        'NroDocumento',
        'ApellidoPaterno',
        'ApellidoMaterno',
        'Nombres',
        'Telefono',
        'Email',
        'IdDistrito',
        'Direccion',
        'Activo',
    ];

    protected $casts = [
        'IdPaciente' => 'integer',
        'IdVinculoRol' => 'integer',
        'IdParentesco' => 'integer',
        'IdTipoDoc' => 'integer',
        'IdDistrito' => 'integer',
        'Activo' => 'boolean',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdVinculoRol,
                'text'  => $item->Descripcion
            ];
        });
    }

    public function getApellidosNombresAttribute()
    {
        return trim(implode(" ", [$this->ApellidoPaterno, $this->ApellidoMaterno,  $this->Nombres]));
    }

    public function rol()
    {
        return $this->belongsTo(PacienteVinculoRol::class, 'IdVinculoRol', 'IdVinculoRol');
    }

    public function parentesco()
    {
        return $this->belongsTo(PacienteParentesco::class, 'IdParentesco', 'IdParentesco');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente');
    }

    public function saveData($request)
    {
        $this->IdPaciente = $request->IdPaciente;
        $this->IdVinculoRol = $request->IdVinculoRol;
        $this->IdParentesco = $request->IdParentesco;
        $this->IdTipoDoc = $request->IdTipoDoc;
        $this->NroDocumento = $request->NroDocumento;
        $this->ApellidoPaterno = $request->ApellidoPaterno;
        $this->ApellidoMaterno = $request->ApellidoMaterno;
        $this->Nombres = $request->Nombres;
        $this->Telefono = $request->Telefono;
        $this->Email = $request->Email;
        $this->IdDistrito = $request->IdDistrito;
        $this->Direccion = $request->Direccion;
        $this->Activo = $request->Activo;
        $this->save();
        return $this;
    }

}
