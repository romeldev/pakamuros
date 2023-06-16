<?php

namespace Modules\Emergencia\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Maestra\DestinoAtencion;
use Carbon\Carbon;

class HistoriaEmergencia extends ModelBase {

    protected $table = 'em_historias_emergencia';

    protected $primaryKey = 'IdHistoria';

    public $timestamps = false;

    protected $fillable = [
        'IdMedico',
        'IdAtencion',
        'Anamnesis',
        'Antecedentes',
        'Rams',
        'Transfusiones',
        'SignosVitales',
        'ExamenFisico',
        'DiagnosticosIngreso',
        'ExamenesAuxiliares',
        'Tratamiento',
        'Interconsultas',
        'ProcMedQuir',
        'DiagnosticosEgreso',
        'IdDestinoAtencion',
        'FechaAlta',
    ];

    protected $casts = [
        'IdHistoria' => 'integer',
        'IdMedico' => 'integer',
        'IdDestinoAtencion' => 'integer',
        'Anamnesis' => 'array',
        'SignosVitales' => 'array',
        'ExamenFisico' => 'array',
        'DiagnosticosIngreso' => 'array',
        'ExamenesAuxiliares' => 'array',
        'Interconsultas' => 'array',
        'ProcMedQuir' => 'array',
        'DiagnosticosEgreso' => 'array',
        'Tratamiento' => 'array',
        'FechaAlta' => 'datetime',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }

    public function medico()
    {
        return $this->belongsTo(Medico::class, 'IdMedico', 'IdMedico')->withDefault();
    }

    public function destinoAtencion()
    {
        return $this->belongsTo(DestinoAtencion::class, 'IdDestinoAtencion', 'IdDestinoAtencion')->withDefault();
    }

    public function saveData($request)
    {
        $this->IdMedico = $request->IdMedico;
        $this->Anamnesis = $request->Anamnesis;
        $this->Antecedentes = $request->Antecedentes;
        $this->Rams = $request->Rams;
        $this->Transfusiones = $request->Transfusiones;
        $this->SignosVitales = $request->SignosVitales;
        $this->ExamenFisico = $request->ExamenFisico;
        $this->DiagnosticosIngreso = $request->DiagnosticosIngreso;
        $this->ExamenesAuxiliares = $request->ExamenesAuxiliares;
        $this->Tratamiento = $request->Tratamiento;
        $this->Interconsultas = $request->Interconsultas;
        $this->ProcMedQuir = $request->ProcMedQuir;
        $this->DiagnosticosEgreso = $request->DiagnosticosEgreso;
        $this->IdDestinoAtencion = $request->IdDestinoAtencion;
        $this->FechaAlta = $request->FechaAlta;
        $this->save();
        // dd('historia', $this->toArray());
        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
    }

    public function llenarConPrimeraEvolucion()
    {
        $evolucion = $this->Atencion->EvolucionCero;

        $sv = $evolucion->SignoVital;

        $tratamiento = explode("\n", trim($evolucion->Prescripcion));

        $medicamentos = $evolucion->recetasDetallesFarm->load('Item')->where('Item.TipoProducto', 0);

        foreach($medicamentos as $medicamento)
        {
            $dosis = $medicamento->DosisUnitaria;
            $um = $medicamento->UnidadMedida;
            $denominacion = $medicamento->Item->Denominacion;
            $cantidad = str_pad($medicamento->CantidadPedida, 2, '0', STR_PAD_LEFT);
            $frecuencia = $medicamento->observaciones;
            $duracion = $medicamento->DuracionTratamiento;

            $descripcion = "{$cantidad} {$denominacion} en dosis de {$dosis} {$um}";

            $descripcion .= " cada {$frecuencia}";

            if($duracion) $descripcion .= " por {$duracion}";

            $tratamiento[] = $descripcion;
            // [cantidad] [denominacion] en dosis de [dosis][um] cada [frecuencia] por [duracion]
        }
        // dd($tratamiento);

        $this->IdHistoria = null;
        $this->IdMedico = null;
        $this->IdAtencion = null;
        $this->Anamnesis = [
            'Motivo' => $evolucion->Motivo,
            'TiempoEnfermedad' => $evolucion->TiempoEnfermedad,
            'Relato' => $evolucion->Relato,
        ];
        $this->Antecedentes = $evolucion->Antecedentes;
        $this->Rams = null;
        $this->Transfusiones = null;
        $this->SignosVitales = [
            'Presion' => $sv->Presion,
            'Temp' => $sv->Temp,
            'Talla' => $sv->Talla,
            'Peso' => $sv->Peso,
            'Pulso' => $sv->Pulso,
            'Sato2' => $sv->Sato2,
            'Fc' => $sv->Fc,
            'Fr' => $sv->Fr,
        ];
        $this->ExamenFisico = [
            'EFGeneral' => $evolucion->EFGeneral,
            'EFRespiratorio' => $evolucion->EFRespiratorio,
            'EFCardiovascular' => $evolucion->EFCardiovascular,
            'EFAbdomen' => $evolucion->EFAbdomen,
            'EFNeurologico' => $evolucion->EFNeurologico,
            'EFGenitourinario' => $evolucion->EFGenitourinario,
            'EFLocomotor' => $evolucion->EFLocomotor,
            'Otros' => $evolucion->Otros,
        ];
        $this->DiagnosticosIngreso = $evolucion->EvolucionDiagnosticos->map(function($dx){
            return [
                'IdDiagnostico' => $dx->IdDiagnostico,
                'Descripcion' => $dx->Diagnostico->Descripcion,
                'Codigo' => $dx->Diagnostico->Codigo,
                'SubClasificacionCodigo' => $dx->SubClasificacionDx->Codigo,
            ];
        });
        $this->ExamenesAuxiliares = $evolucion->RecetasDetallesServ->map(function($detalle){
            return [
                'Fecha' => $detalle->RecetaServ->FechaReceta,
                'Area' => $detalle->RecetaServ->PuntoCarga->Descripcion,
                'IdItem' => $detalle->idItem,
                'Descripcion' => $detalle->Item->Nombre,
                'Codigo' => $detalle->Item->Codigo,
                'Cantidad' => $detalle->CantidadPedida,
            ];
        });
        $this->Tratamiento = $tratamiento;
        $this->Interconsultas = $evolucion->Interconsultas->map(function($interconsulta) {
            return [
                'Fecha' => $interconsulta->FechaSolicitud,
                'IdEspecialidad' => $interconsulta->IdEspecialidadSolicitada,
                'Especialidad' => $interconsulta->EspecialidadSolicitada->Nombre,
                'Motivo' => $interconsulta->MotivoInterconsulta->Descripcion,
            ];
        });
        $this->ProcMedQuir = [];
        $this->DiagnosticosEgreso = [];
        $this->IdDestinoAtencion = null;
        $this->FechaAlta = null;
        return $this;
    }


}
