<?php

namespace Modules\Epidemio\Models\Diabetes;

use App\Models\ModelBase;

class Comorbilidad extends ModelBase
{
    protected $table        = "DiabetesComorbilidades";
    protected $primaryKey   = "IdComorbilidad";
    public $timestamps      = false;

    protected $fillable     = [
        'IdSeguimiento',
        'HipertensionArt',
        'Obesidad',
        'Dislipidemia',
        'Anemia',
        'HigadoGraso',
        'EnfTiroidea',
        'Tuberculosis',
        'Tabaquismo',
        'Cancer',
        'OtroCancer',
        'Otros',
        'OtraComorbilidad',
    ];

    protected $casts = [
        'IdSeguimiento' => 'integer',
        'HipertensionArt' => 'integer',
        'Obesidad' => 'integer',
        'Dislipidemia' => 'integer',
        'Anemia' => 'integer',
        'HigadoGraso' => 'integer',
        'EnfTiroidea' => 'integer',
        'Tuberculosis' => 'integer',
        'Tabaquismo' => 'integer',
        'Cancer' => 'integer',
    ];

    public function seguimiento()
    {
        return $this->belongsTo(Seguimiento::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }

    public function saveData($request): Self
    {
        $this->HipertensionArt = $request->HipertensionArt;
        $this->Obesidad = $request->Obesidad;
        $this->Dislipidemia = $request->Dislipidemia;
        $this->Anemia = $request->Anemia;
        $this->HigadoGraso = $request->HigadoGraso;
        $this->EnfTiroidea = $request->EnfTiroidea;
        $this->Tuberculosis = $request->Tuberculosis;
        $this->Tabaquismo = $request->Tabaquismo;
        $this->Cancer = $request->Cancer;
        $this->OtroCancer = $request->OtroCancer;
        $this->Otros = trim($request->OtraComorbilidad) > 0 ? 1 : 0;
        $this->OtraComorbilidad = $request->OtraComorbilidad;
        $this->save();
        $this->seguimiento->alterado();
        return $this;
    }
}
