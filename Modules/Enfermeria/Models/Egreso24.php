<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Estancia;
use Illuminate\Contracts\Support\Responsable;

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
        return $this->belongsTo(Responsable::class, 'IdResponsable', 'IdEmpleado')->withDefault();
    }

    public function estancia()
    {
        return $this->belongsTo(Estancia::class, 'IdEstancia', 'IdEstanciaHospitalaria')->withDefault();
    }

    public function detalles()
    {
        return $this->hasMany(Egreso24Detalle::class, 'IdEgreso', 'IdEgreso');
    }

    public function parametros()
    {
        return $this->belongsToMany(BalanceHidricoParametro::class, Egreso24Detalle::tableName(), 'IdEgreso', 'Codigo', 'IdEgreso', 'Codigo')
            ->withPivot('Valor', 'Descripcion')
            ;
    }
 
    public function saveData($request)
    {
        $estancia = Estancia::find($request->IdEstancia);
        $this->IdResponsable = auth()->id();
        $this->IdAtencion = $request->IdAtencion;
        $this->IdEstancia = $estancia->IdEstancia;
        $this->SecEstancia = $estancia->IdSecuencia;
        $this->FechaRegistro = $request->FechaRegistro;
        $this->save();
        $this->saveDetalles($request);
        return $this;
    }

    public function saveDetalles($request)
    {
        $bhParametros = BalanceHidricoParametro::where('Tipo', BalanceHidricoParametro::EGRESO)->get();

        $pDiuresis = $bhParametros->where('Codigo', 'DIUR')->first();
        $pDeposicion = $bhParametros->where('Codigo', 'DEP')->first();
        $pVomito = $bhParametros->where('Codigo', 'VOM')->first();
        $pAspiracion = $bhParametros->where('Codigo', 'ASP')->first();
        $pDrenaje = $bhParametros->where('Codigo', 'DRE01')->first();
        $pOtros1 = $bhParametros->where('Codigo', 'OE01')->first();
        $pOtros2 = $bhParametros->where('Codigo', 'OE02')->first();

        $detalles = [
            [ 'Codigo' => $pDiuresis->Codigo, 'Descripcion' => $pDiuresis->Nombre, 'Valor' => $request->Diuresis ],
            [ 'Codigo' => $pDeposicion->Codigo, 'Descripcion' => $pDeposicion->Nombre, 'Valor' => $request->Deposicion ],
            [ 'Codigo' => $pVomito->Codigo, 'Descripcion' => $pVomito->Nombre, 'Valor' => $request->Vomito ],
            [ 'Codigo' => $pAspiracion->Codigo, 'Descripcion' => $pAspiracion->Nombre, 'Valor' => $request->Aspiracion ],
            [ 'Codigo' => $pDrenaje->Codigo, 'Descripcion' => $pDrenaje->Nombre, 'Valor' => $request->Drenaje ],
            [ 'Codigo' => $pOtros1->Codigo, 'Descripcion' => $pOtros1->Nombre, 'Valor' => $request->Otros1 ],
            [ 'Codigo' => $pOtros2->Codigo, 'Descripcion' => $pOtros2->Nombre, 'Valor' => $request->Otros2 ],
        ];

        $detalles = collect($detalles)->mapWithKeys(function($detalle) {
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
