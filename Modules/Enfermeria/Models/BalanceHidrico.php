<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Servicio;
use Modules\Enfermeria\Http\Resources\BhDetalleParametroResource;

class BalanceHidrico extends ModelBase {

    use \Awobaz\Compoships\Compoships;

    protected $table = 'EnfBalanceHidrico';

    protected $primaryKey = 'IdBalanceHidrico';

    public $timestamps = false;
    

    protected $fillable = [
        'IdAtencion',
        'Peso',
        'Sc',
        'IdEstanciaHospitalaria',
        'IdUsuarioApertura',
        'IdUsuarioCierre',
        'FechaApertura',
        'FechaCierre',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'Peso' => 'integer',
        'Sc' => 'integer',
        'IdEstanciaHospitalaria' => 'integer',
        'IdUsuarioApertura' => 'integer',
        'IdUsuarioCierre' => 'integer',
        'FechaApertura' => 'datetime',
        'FechaCierre' => 'datetime',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function ultimaEstancia()
    {
        return $this->hasOne(Estancia::class, 'IdAtencion', 'IdAtencion')->latest('Secuencia');
    }

    public function estancia()
    {
        return $this->belongsTo(Estancia::class, 'IdEstanciaHospitalaria', 'IdEstanciaHospitalaria');
    }

    public function usuarioApertura()
    {
        return $this->belongsTo(Empleado::class, 'IdUsuarioApertura', 'IdEmpleado')->withDefault();
    }

    public function usuarioCierre()
    {
        return $this->belongsTo(Empleado::class, 'IdUsuarioCierre', 'IdEmpleado')->withDefault();
    }

    public function detalle()
    {
        return $this->hasMany(BhDetalle::class, 'IdBalanceHidrico','IdBalanceHidrico');
    }

    public function getIngresosAttribute()
    {
        $data =  BhDetalle::where('IdBalanceHidrico', $this->IdBalanceHidrico)
                        ->selectRaw('IdBalanceHidrico, IdParametro, Descripcion, Turno, SUM(Valor) as Total')
                        /*->whereHas('parametro', function ($q) {
                            $q->where('Tipo', BalanceHidricoParametro::INGRESO);
                        })*/
                        ->groupBy('IdBalanceHidrico', 'IdParametro', 'Descripcion', 'Turno')
                        ->get();
        return $data;
    }

    public function parametro($idParametro, $turno)
    {   
        //dd($this->Ingresos);
        return $this->Ingresos->where('IdParametro', $idParametro)
                              ->where('Turno', $turno)->first();
    }

    public function getEgresosAttribute()
    {
        $data =  BhDetalle::where('IdBalanceHidrico', $this->IdBalanceHidrico)
                        ->selectRaw('IdBalanceHidrico, IdParametro, Descripcion, Turno, SUM(Valor) as Total')
                        ->whereHas('parametro', function ($q) {
                            $q->where('Tipo', BalanceHidricoParametro::EGRESO);
                        })
                        ->groupBy('IdBalanceHidrico', 'IdParametro', 'Descripcion', 'Turno')
                        ->get();
        return BhDetalleParametroResource::collection($data);
    }

    public function saveData($request)
    {
        $this->IdAtencion = $request->IdAtencion;
        $this->Peso = $request->Peso;
        $this->Sc = $request->Sc;
        $this->IdEstanciaHospitalaria = $this->UltimaEstancia->IdEstanciaHospitalaria;
        $this->IdUsuarioApertura = userId();
        $this->FechaApertura = now();
        $this->save();
        return $this;
    }

}

