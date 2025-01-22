<?php

namespace Modules\Epidemio\Models\Diabetes;

use App\Models\ModelBase;

class Laboratorio extends ModelBase
{
    protected $table        = "DiabetesLab";
    protected $primaryKey   = "IdLab";
    public $timestamps      = false;

    protected $fillable     = [
        'IdSeguimiento',
        'Glicemia',
        'GlicemiaPostPrandial',
        'TTG',
        'HemoGlicolisada',
        'Microalbuminuria',
        'Proteinuria',
        'ColesterolLDL',
        'ColesterolTotal',
        'Trigliceridos',
        'CreatininaSerica',
        'IdEstadoCaso',
    ];

    protected $casts = [
        'IdSeguimiento' => 'integer',
        'IdEstadoCaso' => 'integer',
    ];

    public function estado()
    {
        return $this->belongsTo(EstadoCaso::class, 'IdEstadoCaso', 'IdEstadoCaso')->withDefault();
    }

    public function seguimiento()
    {
        return $this->belongsTo(Seguimiento::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }

    public function saveData($request): Laboratorio
    {
        $this->Glicemia             = $request->Glicemia;
        $this->GlicemiaPostPrandial = $request->GlicemiaPostPrandial;
        $this->TTG                  = $request->TTG;
        $this->HemoGlicolisada      = $request->HemoGlicolisada;
        $this->Microalbuminuria     = $request->Microalbuminuria;
        $this->Proteinuria          = $request->Proteinuria;
        $this->ColesterolLDL        = $request->ColesterolLDL;
        $this->ColesterolHDL        = $request->ColesterolHDL;
        $this->ColesterolTotal      = $request->ColesterolTotal;
        $this->Trigliceridos        = $request->Trigliceridos;
        $this->CreatininaSerica     = $request->CreatininaSerica;
        $this->IdEstadoCaso         = $request->IdEstadoCaso;
        $this->save();
        $this->seguimiento->alterado();
        return $this;
    }
}
