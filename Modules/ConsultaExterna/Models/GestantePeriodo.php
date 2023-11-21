<?php

namespace Modules\ConsultaExterna\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Paciente;

class GestantePeriodo extends ModelBase
{
    protected $table = 'gestante_periodos';

    protected $primaryKey = 'IdPeriodo';

    public $timestamps = false;

    protected $fillable = [
        'FechaApertura',
        'FechaCierre',
        'IdAtencionApertura',
        'IdAtencionCierre',
        'IdPaciente',

        //entrevista
        'Fur',
        'FechaEcografia',
        'CalculoEg',
        'EgSem',
        'EgDia',
        'CalculoFpp',
        'Fpp',
        'EsEmbarazoGemelar',
        'EmbarazoGemelarCant',
        'PesoPreGestacional',
        'NroPartos',
        'NroPartosPretermino',
        'NroAbortos',
        'NroHijosVivos',
    ];

    protected $casts = [
        'FechaApertura' => 'datetime',
        'FechaCierre' => 'datetime',
        'IdAtencionApertura' => 'integer',
        'IdAtencionCierre' => 'integer',
        'IdPaciente' => 'integer',

        //entrevista
        'Fur' => 'datetime',
        'FechaEcografia' => 'datetime',
        'EgSem' => 'integer',
        'EgDia' => 'integer',
        'Fpp' => 'datetime',
        'EsEmbarazoGemelar' => 'boolean',
        'EmbarazoGemelarCant' => 'integer',
        'NroPartos' => 'integer',
        'NroPartosPretermino' => 'integer',
        'NroAbortos' => 'integer',
        'NroHijosVivos' => 'integer',
    ];

    public function calEdadGestacional($fechaActual=null)
    {
        $fechaActual = $fechaActual ?? now();

        $fechaInicio = $this->CalculoEg==='eco'? $this->FechaEcografia : $this->FechaApertura;

        // dd($fechaInicio->format('d/m/Y'), $fechaActual->format('d/m/Y'));

        $egInicio = $this->EgSem * 7 + $this->EgDia;

        $fur = $fechaInicio->subDays($egInicio);

        $egActual = $fechaActual->diffInDays($fur);

        $semanas = (int) floor($egActual / 7);
        $dias = $egActual % 7;

        return compact('semanas', 'dias');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente');
    }

    public function controles()
    {
        return $this->hasMany(GestanteControl::class, 'IdPeriodo');
    }

    public function saveData($request)
    {
        $this->Fur = $request->Fur;
        $this->FechaEcografia = $request->FechaEcografia;
        $this->CalculoEg = $request->CalculoEg;
        $this->EgSem = $request->EgSem;
        $this->EgDia = $request->EgDia;
        $this->CalculoFpp = $request->CalculoFpp;
        $this->Fpp = $request->Fpp;
        $this->EsEmbarazoGemelar = $request->EsEmbarazoGemelar;
        $this->EmbarazoGemelarCant = $request->EmbarazoGemelarCant;
        $this->PesoPreGestacional = $request->PesoPreGestacional;
        $this->NroPartos = $request->NroPartos;
        $this->NroPartosPretermino = $request->NroPartosPretermino;
        $this->NroAbortos = $request->NroAbortos;
        $this->NroHijosVivos = $request->NroHijosVivos;
        $this->save();
        // dd('periodo', $this->toArray());
        return $this;
    }
}
