<?php

namespace Modules\Epidemio\Models\Diabetes;

use App\Models\ModelBase;

class Captacion extends ModelBase
{
    protected $table        = "DiabetesCaptacion";
    protected $primaryKey   = "IdCaptacion";
    public $timestamps      = false;

    protected $fillable     = [
        'IdSeguimiento',
        'FechaCaptacion',
        'IdTipoCaso',
        'TiempoEnfAnios',
        'TiempoEnfMeses',
        'IdTipoDiabetes',
        'OtroTipoDiabetes',
        'Peso',
        'Talla',
        'IMC',
        'PerimetroCintura',
        'Presion',
        'NroConsultas',
        'NroHospi',
    ];

    protected $casts = [
        'IdSeguimiento' => 'integer',
        'FechaCaptacion' => 'date',
        'IdTipoCaso' => 'integer',
        'TiempoEnfAnios' => 'integer',
        'TiempoEnfMeses' => 'integer',
        'IdTipoDiabetes' => 'integer',
        'OtroTipoDiabetes' => 'string',
        'Peso' => 'float',
        'Talla' => 'float',
        'IMC' => 'float',
        'PerimetroCintura' => 'float',
        'Presion' => 'string',
        'NroConsultas' => 'integer',
        'NroHospi' => 'integer',
    ];

    public function seguimiento()
    {
        return $this->belongsTo(Seguimiento::class, 'IdSeguimiento', 'IdSeguimiento');
    }

    public function getPresionSistolicaAttribute()
    {
        return explode('/', $this->Presion)[0] ?? null;
    }

    public function getPresionDiastolicaAttribute()
    {
        return explode('/', $this->Presion)[1] ?? null;
    }

    public function getTallaMetrosAttribute()
    {
        return $this->Talla / 100;
    }

    public function saveData($request): Captacion
    {
        $this->FechaCaptacion   = $request->FechaCaptacion;
        $this->IdTipoCaso       = $request->IdTipoCaso;
        $this->TiempoEnfAnios   = $request->TiempoEnfAnios;
        $this->TiempoEnfMeses   = $request->TiempoEnfMeses;
        $this->IdTipoDiabetes   = $request->IdTipoDiabetes;
        $this->OtroTipoDiabetes = $request->OtroTipoDiabetes;
        $this->Peso             = $request->Peso;
        $this->Talla            = $request->Talla;
        $this->IMC              = $request->Peso / pow(($request->Talla * 0.01), 2);
        $this->PerimetroCintura = $request->PerimetroCintura;
        $this->Presion          = $request->Presion;
        $this->NroConsultas     = $request->NroConsultas;
        $this->NroHospi         = $request->NroHospi;
        $this->save();
        $this->seguimiento->alterado();
        return $this;
    }
}
