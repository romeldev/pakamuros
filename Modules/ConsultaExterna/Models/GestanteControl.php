<?php

namespace Modules\ConsultaExterna\Models;

use App\Models\ModelBase;

class GestanteControl extends ModelBase
{
    protected $table = 'gestante_controles';

    protected $primaryKey = 'IdControl';

    public $timestamps = false;

    protected $fillable = [
        'IdPeriodo',
        'IdAtencion',
        'FechaHoraControl',
        'EdadGestacional',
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
        'FechaHoraControl' => 'datetime',
        'FechaCita' => 'datetime',
        'IdEstablecimiento' => 'integer',
        'EdadGestacional' => 'integer',
    ];

    public function periodo()
    {
        return $this->belongsTo(GestantePeriodo::class, 'IdPeriodo');
    }

    public function saveData($request)
    {
        if(!$this->IdAtencion){
            $this->IdAtencion = $request->IdAtencion;
        }

        $this->IdPeriodo = $request->IdPeriodo;
        $this->FechaHoraControl = $request->FechaHoraControl;
        $this->EdadGestacional = $request->EdadGestacional;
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
