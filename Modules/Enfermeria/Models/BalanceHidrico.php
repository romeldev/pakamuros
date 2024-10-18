<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;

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
        'Peso' => 'numeric',
        //'Sc' => 'numeric',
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

    public static function calcularSc($peso){

        return (($peso * 4) + 7)/($peso + 90);
    }

    public function getParametroSumAttribute()
    {
        return  BhDetalle::where('IdBalanceHidrico', $this->IdBalanceHidrico)
                        ->selectRaw('IdBalanceHidrico, IdParametro, Descripcion, Turno, SUM(Valor) as Total')
                        ->groupBy('IdBalanceHidrico', 'IdParametro', 'Descripcion', 'Turno')
                        ->get();
    }

    public function saveData($request)
    {   

        $this->IdAtencion = $request->IdAtencion;
        $this->Peso = $request->Peso;
        if(!$this->IdBalanceHidrico){
            $this->IdUsuarioApertura = userId();
            $this->FechaApertura = now();
            $this->IdEstanciaHospitalaria = $this->UltimaEstancia->IdEstanciaHospitalaria;
            
            if($this->Atencion->Paciente->EsPediatrico) $this->Sc = self::calcularSc($this->Peso);
        }
        
        ;
        $this->save();
        return $this;
    }

}

