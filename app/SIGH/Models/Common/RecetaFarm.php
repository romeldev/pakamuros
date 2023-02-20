<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\PuntoCarga;
use App\SIGH\Models\Maestra\RecetaEstado;

class RecetaFarm extends ModelSIGH {

    protected $table = 'RecetaCabecera';

    protected $primaryKey = 'idReceta';

    const ESTADO_ANULADO = 0;
    const ESTADO_REGISTRO = 1;
    const ESTADO_DESPACHO = 2;
    const ESTADO_BOLETA = 3;

    protected $fillable = [
        'IdPuntoCarga',
        'FechaReceta',
        'idCuentaAtencion',
        'idServicioReceta',
        'idEstado',
        'DocumentoDespacho',
        'idComprobantePago',
        'idMedicoReceta',
        'fechaVigencia',


        'IdEvolucion',
        'SecuenciaEstancia',
        'IdAtencion', // no necesario

        // (new)
        'Color',
    ];

    protected $casts = [
        'idCuentaAtencion' => 'integer',
        'idServicioReceta' => 'integer',
        'idEstado' => 'integer',
        'IdPuntoCarga' => 'integer',
        'idServicioReceta' => 'integer',
        'idEstado' => 'integer',
        'idMedicoReceta' => 'integer',
        'FechaReceta' => 'datetime',
        'fechaVigencia' => 'datetime',
        'IdVisitaMedica' => 'integer',

        'IdEvolucion' => 'integer',
        'SecuenciaEstancia' => 'integer',
        'IdAtencion' => 'integer',
    ];

    protected static function booted()
    {
        static::addGlobalScope('RecetasProc', function ($query) {
            $query->where('IdPuntoCarga', 5);
        });
    }

    public static function puntos(): array
    {
        return [
            'rayos' => 21,
            'ecografiaO' => 23,
            'ecografiaG' => 20,
            'tomografia' => 22,
            'anatomia' => 3,
            'patologia' => 2,
            'banco' => 11,
        ];
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'idCuentaAtencion', 'IdCuentaAtencion')->withDefault();
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'idServicioReceta', 'IdServicio')->withDefault();
    }

    public function medico()
    {
        return $this->belongsTo(Medico::class, 'idMedicoReceta', 'IdMedico')->withDefault();
    }

    public function estado()
    {
        return $this->belongsTo(RecetaEstado::class, 'idEstado', 'idEstado')->withDefault();
    }

    public function puntoCarga()
    {
        return $this->belongsTo(PuntoCarga::class, 'IdPuntoCarga', 'IdPuntoCarga')->withDefault();
    }

    public function detalles()
    {
        return $this->hasMany(RecetaDetalleFarm::class, 'idReceta', 'idReceta');
    }

    public function evolucion()
    {
        return $this->belongsTo(Evolucion::class, 'IdEvolucion', 'IdEvolucion');
    }

    public function saveData($request)
    {
        if(!$this->idReceta){
            $diasVigencia = parametro(356)?? 0;
            $this->FechaReceta = now();
            $this->fechaVigencia = $this->FechaReceta->copy()->addDays($diasVigencia)->format('Y-m-d');
            $this->idEstado = Receta::ESTADO_REGISTRO; // Registrado
            $this->IdPuntoCarga = $request->IdPuntoCarga;
            $this->idCuentaAtencion = $request->IdCuenta;
            $this->idServicioReceta = $request->IdServicio;
            $this->idMedicoReceta = $request->IdMedico;
            $this->IdVisitaMedica = $request->IdVisitaMedica;
            $this->IdAtencion = $request->IdAtencion;
            $this->SecuenciaEstancia = $request->SecuenciaEstancia;
            $this->IdEvolucion = $request->IdEvolucion;
            $this->save();
        }else{
            $this->detalles()->delete();
        }

        $this->saveDetalles($request->Detalles);
        // dd('RecetaFarm', $this->toArray());
        return $this;
    }

    public function saveDetalles($detalles)
    {
        $detalles = collect($detalles);
        $detalles = $detalles->map(function($row){
            $body = [
                'idItem' => $row['IdItem'],
                'CantidadPedida' => $row['Cantidad'],
                'Precio' => $row['Precio'],
                'Total' => $row['Precio'] * $row['Cantidad'],
                'SaldoEnRegistroReceta' => $row['Hay'],
                'SaldoEnDespachoReceta' => null,
                'CantidadDespachada' => null,
                'idDosisRecetada' => $row['IdDosis'],
                'idEstadoDetalle' => RecetaDetalle::ESTADO_RECETADO,
                'MotivoAnulacionMedico' => null,
                'observaciones' => $row['Frecuencia'],
                'IdViaAdministracion' => $row['IdVia'],
                'idDiagnostico' => $row['IdDiagnostico'],
            ];
            return new RecetaDetalleFarm($body);
        });
        return $this->detalles()->saveMany($detalles);
    }

    public function removeData()
    {
        $this->detalles()->delete();
        return $this->delete();
    }
}
