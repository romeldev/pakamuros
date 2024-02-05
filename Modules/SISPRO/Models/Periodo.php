<?php

namespace Modules\SISPRO\Models;

use App\Models\ModelSISPRO;
use App\SIGH\Models\Common\Empleado;

class Periodo extends ModelSISPRO {

    protected $table = 'periodos';

    protected $primaryKey =  'IdPeriodo';

    public $timestamps = false;

    protected $fillable = [
        'Anio',
        'Mes',
        'FechaRegistro',
        'FechaApertura',
        'FechaCierre',
        'IdUsuarioApertura',
        'IdUsuarioCierre',
        'IdUsuarioRegistro',
        'Correlativo',
    ];

    protected $casts = [
        'FechaRegistro' => 'datetime',
        'FechaApertura' => 'datetime',
        'FechaCierre' => 'datetime',
        'IdUsuarioApertura' => 'integer',
        'IdUsuarioCierre' => 'integer',
        'IdUsuarioRegistro' => 'integer',
    ];

    public function nextCorrelativo()
    {
        $numero = intval($this->Correlativo);
        $numero = $numero + 1;
        $numero = str_pad($numero, 5, '0', STR_PAD_LEFT);
        $this->Correlativo = $numero;
        $this->save();
        return $this->Correlativo;
    }

    public function paquetes()
    {
        return $this->hasMany(Paquete::class, 'IdPeriodo', 'IdPeriodo');
    }

    public function getIsOpenAttribute()
    {
        return $this->FechaCierre == null;
    }

    public function getDescripcionAttribute()
    {
        return $this->Anio . ' - ' . $this->Mes;
    }

    public static function current()
    {
        return static::query()
            ->whereNull('FechaCierre')
            ->first();
    }

    public function usuarioApertura()
    {
        return $this->belongsTo(Empleado::class, 'IdUsuarioApertura', 'IdEmpleado')->withDefault();
    }

    public function usuarioCierre()
    {
        return $this->belongsTo(Empleado::class, 'IdUsuarioCierre', 'IdEmpleado')->withDefault();
    }

    public function getPeriodoAttribute()
    {
        return $this->Anio.'-'.$this->Mes;
    }

    public function getDescripcionMesAttribute()
    {
        // obtener el nombre del mes en español basado en el numero ejemplo 01 = Enero
        $meses = array(
            '01' => 'Enero',
            '02' => 'Febrero',
            '03' => 'Marzo',
            '04' => 'Abril',
            '05' => 'Mayo',
            '06' => 'Junio',
            '07' => 'Julio',
            '08' => 'Agosto',
            '09' => 'Septiembre',
            '10' => 'Octubre',
            '11' => 'Noviembre',
            '12' => 'Diciembre',
        );
        return $meses[$this->Mes];
    }

    public static function codigoRenaes()
    {
        $codigo = parametro(280); //'COD RENAES'
        $codigo = str_pad($codigo, 8, '0', STR_PAD_LEFT);
        return $codigo;
    }

    public function generaNombrePaquete()
    {
        $this->Correlativo = $this->Correlativo?? '00001';
        $nombre = implode('', [
            self::codigoRenaes(),
            $this->Anio,
            $this->Mes,
            $this->Correlativo
        ]);

        $this->Correlativo = str_pad( intval($this->Correlativo)+1, 5, '0', STR_PAD_LEFT);
        $this->save();

        return $nombre;
    }

    public function saveData($request)
    {
        if($this->IdPeriodo==null) {
            $this->IdUsuarioRegistro = auth()->id();
            $this->FechaRegistro = now();
        }

        $this->Anio = explode('-', $request->Periodo)[0];
        $this->Mes = explode('-', $request->Periodo)[1];
        $this->Correlativo = $request->Correlativo;
        $this->save();
        // dd('periodo', $this->toArray());
        return $this;
    }

    public function deleteData()
    {
        $this->delete();
        return true;
    }

    public function abrir()
    {
        $this->FechaApertura = now();
        $this->IdUsuarioApertura = auth()->id();
        $this->save();
    }

    public function cerrar()
    {
        $this->FechaCierre = now();
        $this->IdUsuarioCierre = auth()->id();
        $this->save();
    }

    public function reapertura()
    {
        $this->FechaApertura = now();
        $this->IdUsuarioApertura = auth()->id();
        $this->FechaCierre = null;
        $this->IdUsuarioCierre = null;
        $this->save();
    }
}
