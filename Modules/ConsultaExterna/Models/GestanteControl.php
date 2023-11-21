<?php

namespace Modules\ConsultaExterna\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;

class GestanteControl extends ModelBase
{
    protected $table = 'gestante_controles';

    protected $primaryKey = 'IdControl';

    public $timestamps = false;

    protected $fillable = [
        'Numero',
        'IdPeriodo',
        'IdAtencion',
        'FechaHoraControl',
        'EgSem',
        'EgDia',
        'PesoMadre',
        'Temperatura',
        'PresionArterial',
        'PulsoMaterno',
        'AlturaUterina',
        'Situacion',
        'Prestacion',
        'Posicion',
        'Fcf',
        'MovFetal',
        'ProteinuriaCualitativa',
        'Edema',
        'RefrejoOsteotendinoso',
        'ExamenPezon',
        'IndicFierroAcFolico',
        'ConsumoFe',
        'IndicCalcio',
        'IndicAcFolico',
        'OrientConsej',
        'Psicoprofilaxis',
        'EgEcoControl',
        'PerfilBiofisico',
        'FechaCita',
        'VisitaDomiciliaria',
        'PlanParto',
        'Acompaniante',
        'Observaciones',
    ];

    protected $casts = [
        'IdPeriodo' => 'integer',
        'IdAtencion' => 'integer',
        'Numero' => 'integer',
        'EgSem' => 'integer',
        'EgDia' => 'integer',
        'FechaHoraControl' => 'datetime',
        'FechaCita' => 'datetime',
        'IdEstablecimiento' => 'integer',
        'EdadGestacional' => 'integer',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion');
    }

    public function periodo()
    {
        return $this->belongsTo(GestantePeriodo::class, 'IdPeriodo');
    }

    public function saveData($request)
    {
        if(!$this->IdAtencion){
            $this->IdAtencion = $request->IdAtencion;
        }

        $this->Numero = $request->Numero;
        $this->IdPeriodo = $request->IdPeriodo;
        $this->FechaHoraControl = $request->FechaHoraControl;
        $this->EgSem = $request->EgSem;
        $this->EgDia = $request->EgDia;
        $this->PesoMadre = $request->PesoMadre;
        $this->Temperatura = $request->Temperatura;
        $this->PresionArterial = $request->PresionArterial;
        $this->PulsoMaterno = $request->PulsoMaterno;
        $this->AlturaUterina = $request->AlturaUterina;
        $this->Situacion = $request->Situacion;
        $this->Prestacion = $request->Prestacion;
        $this->Posicion = $request->Posicion;
        $this->Fcf = $request->Fcf;
        $this->MovFetal = $request->MovFetal;
        $this->ProteinuriaCualitativa = $request->ProteinuriaCualitativa;
        $this->Edema = $request->Edema;
        $this->RefrejoOsteotendinoso = $request->RefrejoOsteotendinoso;
        $this->ExamenPezon = $request->ExamenPezon;
        $this->IndicFierroAcFolico = $request->IndicFierroAcFolico;
        $this->ConsumoFe = $request->ConsumoFe;
        $this->IndicCalcio = $request->IndicCalcio;
        $this->IndicAcFolico = $request->IndicAcFolico;
        $this->OrientConsej = $request->OrientConsej;
        $this->Psicoprofilaxis = $request->Psicoprofilaxis;
        $this->EgEcoControl = $request->EgEcoControl;
        $this->PerfilBiofisico = $request->PerfilBiofisico;
        $this->FechaCita = $request->FechaCita;
        $this->VisitaDomiciliaria = $request->VisitaDomiciliaria;
        $this->PlanParto = $request->PlanParto;
        $this->Acompaniante = $request->Acompaniante;
        $this->Observaciones = $request->Observaciones;
        $this->save();
        // dd('GestanteControl', $this->toArray());
        return $this;
    }
}
