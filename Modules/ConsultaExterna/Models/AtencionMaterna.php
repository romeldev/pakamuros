<?php

namespace Modules\ConsultaExterna\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;

class AtencionMaterna extends ModelBase
{
    protected $table = 'atenciones_maternas';

    protected $primaryKey = 'IdAtencionMaterna';

    public $timestamps = false;

    protected $fillable = [
        'IdAtencion',
        'TieneEcografia',
        'EcoCantSemanas',
        'EcoCantDias',
        'FechaEcografica',
        'Fum',
        'Fpp',
        'FppCalculo',
        'EmbarazoGemelar',
        'EmbarazoGemelarCant',
        'PesoPreGestacional',
        'NroPartos',
        'NroPartosPretermino',
        'NroAbortos',
        'NroHijosVivos',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'TieneEcografia' => 'boolean',
        'EcoCantSemanas' => 'integer',
        'EcoCantDias' => 'integer',
        'FechaEcografica' => 'boolean',
        'Fum' => 'date',
        'Fpp' => 'date',
        'EmbarazoGemelar' => 'boolean',
        'EmbarazoGemelarCant' => 'integer',
        'NroPartos' => 'integer',
        'NroPartosPretermino' => 'integer',
        'NroAbortos' => 'integer',
        'NroHijosVivos' => 'integer',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function saveData($request)
    {
        $this->IdAtencion = $request->IdAtencion;
        $this->TieneEcografia = $request->TieneEcografia;
        $this->EcoCantSemanas = $request->EcoCantSemanas;
        $this->EcoCantDias = $request->EcoCantDias;
        $this->FechaEcografica = $request->FechaEcografica;
        $this->Fum = $request->Fum;
        $this->Fpp = $request->Fpp;
        $this->FppCalculo = $request->FppCalculo;
        $this->EmbarazoGemelar = $request->EmbarazoGemelar;
        $this->EmbarazoGemelarCant = $request->EmbarazoGemelarCant;
        $this->PesoPreGestacional = $request->PesoPreGestacional;
        $this->NroPartos = $request->NroPartos;
        $this->NroPartosPretermino = $request->NroPartosPretermino;
        $this->NroAbortos = $request->NroAbortos;
        $this->NroHijosVivos = $request->NroHijosVivos;
        $this->save();

        dd('AtencionMaterna', $this->toArray());

        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
    }
}
