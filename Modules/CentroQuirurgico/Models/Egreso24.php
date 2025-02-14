<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Estancia;
use Modules\Common\Models\Empleado;

class Egreso24 extends ModelBase {

    protected $table = 'EnfEgresos24';

    protected $primaryKey = 'IdEgreso';

    public $timestamps = false;

    protected $fillable = [
        'IdAtencion',
        'IdEstancia',
        'SecEstancia',
        'IdResponsable',
        'FechaRegistro',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdEstancia' => 'integer',
        'SecEstancia' => 'integer',
        'IdResponsable' => 'integer',
        'FechaRegistro' => 'datetime',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }

    public function responsable()
    {
        return $this->belongsTo(Empleado::class, 'IdResponsable', 'IdEmpleado')->withDefault();
    }

    public function estancia()
    {
        return $this->belongsTo(Estancia::class, 'IdEstancia', 'IdEstanciaHospitalaria')->withDefault();
    }

    public function detalles()
    {
        return $this->hasMany(Egreso24Detalle::class, 'IdEgreso', 'IdEgreso');
    }

    // public function parametros()
    // {
    //     return $this->belongsToMany(BalanceHidricoParametro::class, Egreso24Detalle::tableName(), 'IdEgreso', 'Codigo', 'IdEgreso', 'Codigo')
    //         ->withPivot('Valor', 'Descripcion')
    //         ;
    // }
 
    public function saveData($request)
    {
        $estancia = Estancia::find($request->IdEstancia);
        $this->IdResponsable = auth()->id();
        $this->IdAtencion = $request->IdAtencion;
        $this->IdEstancia = $estancia->IdEstancia;
        $this->SecEstancia = $estancia->IdSecuencia;
        $this->FechaRegistro = $request->FechaRegistro;
        $this->save();
        $this->saveDetalles($request->Detalles);
        return $this;
    }

    public function saveDetalles($data)
    {
        $detalles = collect($data)->filter(function($detalle) {
            return trim($detalle['Valor']) !== '';
        })
        ->mapWithKeys(function($detalle) {
            return [
                $detalle['Codigo'] => [
                    'Descripcion' => $detalle['Descripcion'],
                    'Valor' => $detalle['Valor'],
                ]
            ];
        });

        $this->parametros()->sync($detalles);
    }

    public function deleteData()
    {
        return $this->delete();
    }
}
