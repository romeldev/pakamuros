<?php

namespace Modules\Epidemio\Models\Diabetes;

use App\Models\ModelBase;

class Complicacion extends ModelBase
{
    protected $table        = "DiabetesComplicaciones";
    protected $primaryKey   = "IdComplicacion";
    public $timestamps      = false;

    protected $fillable     = [
        'IdSeguimiento',
        'Evaluado',
        'Neuropatia',
        'NoProliferativa',
        'Proliferativa',
        'SinAmputacion',
        'ConAmputacion',
        'Hipoglicemia',
        'Nefropatia',
        'EnfIsquemica',
        'EnfCerebroVascular',
        'EnfArterial',
    ];

    protected $casts = [
        'IdSeguimiento' => 'integer',
        'Evaluado' => 'integer',
        'Neuropatia' => 'integer',
        'NoProliferativa' => 'integer',
        'Proliferativa' => 'integer',
        'SinAmputacion' => 'integer',
        'ConAmputacion' => 'integer',
        'Hipoglicemia' => 'integer',
        'Nefropatia' => 'integer',
        'EnfIsquemica' => 'integer',
        'EnfCerebroVascular' => 'integer',
        'EnfArterial' => 'integer',
    ];

    public function seguimiento()
    {
        return $this->belongsTo(Seguimiento::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }

    public function saveData($request): Self
    {
        $this->Evaluado = $request->Evaluado;
        $this->Neuropatia = $request->Neuropatia;
        $this->NoProliferativa = $request->NoProliferativa;
        $this->Proliferativa = $request->Proliferativa;
        $this->SinAmputacion = $request->SinAmputacion;
        $this->ConAmputacion = $request->ConAmputacion;
        $this->Hipoglicemia = $request->Hipoglicemia;
        $this->Nefropatia = $request->Nefropatia;
        $this->EnfIsquemica = $request->EnfIsquemica;
        $this->EnfCerebroVascular = $request->EnfCerebroVascular;
        $this->EnfArterial = $request->EnfArterial;
        $this->save();
        $this->seguimiento->alterado();
        return $this;
    }
}
