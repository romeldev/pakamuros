<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Evolucion;
use Modules\Common\Models\Empleado as ModelsEmpleado;

class SignoVital extends ModelBase {

    protected $table = 'cqx_signos_vitales';

    protected $primaryKey = 'IdSignoVital';

    public $timestamps = false;

    protected $fillable = [
        'IdAtencion',
        'Presion',
        'Temp',
        'Peso',
        'Talla',
        'Pulso',
        'Sato2',
        'Fc',
        'Fr',
        'Fecha',
        'IdUsuario',
        'FechaCreacion',
        'IdEstanciaHospitalaria',
        'Pab',
        'Ekg', //se agrego
        'IdTipoRespiracion', //se agrego
        'Pam', //se agrego
        'Sc',
        'Co2', //se agrego
        'Pvc', //se agrego
        'Biss', //se agrego
        'EnProceso'
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdUsuario' => 'integer',
        'Fecha' => 'datetime',
        'FechaCreacion' => 'datetime',
        'IdEstanciaHospitalaria' => 'integer',
        'IdTipoRespiracion' => 'integer',
        'EnProceso' =>'boolean'
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }

    public function usuario()
    {
        return $this->belongsTo(Empleado::class, 'IdUsuario', 'IdEmpleado')->withDefault();
    }

    public function responsable()
    {
        return $this->belongsTo(ModelsEmpleado::class, 'IdUsuario', 'IdEmpleado')->withDefault();
    }

    public function evolucion()
    {
        return $this->hasOne(Evolucion::class, 'IdSignoVital', 'IdSignoVital');
    }
    public function estancias()
    {
        return $this->hasMany(Estancia::class, 'IdAtencion', 'IdAtencion');
   
    }
    public function estancia()
    {
        return $this->belongsTo(Estancia::class, 'IdEstanciaHospitalaria');
    }

    public function ultimaEstancia()
    {
        return $this->hasOne(Estancia::class, 'IdAtencion', 'IdAtencion')->latest('Secuencia');
    }
    //se agrego
    public function tipoRespiracion()
    {
        return $this->belongsTo(TiposRespiracion::class, 'IdTipoRespiracion', 'id');
    }

    public function getPresionSistolicaAttribute()
    {
        $parts = explode('/', $this->Presion);
        return $parts[0]?? null;
    }

    public function getPresionDiastolicaAttribute()
    {
        $parts = explode('/', $this->Presion);
        return $parts[1]?? null;
    }
    protected function serializeDate(\DateTimeInterface $date)
{
    return $date->format('Y-m-d H:i:s');
}

    public function saveData($request)
    {
        if(!$this->IdSignoVital){
            $this->IdAtencion = $request->IdAtencion;
       //    $this->IdAtencion = 956807;
            $this->IdUsuario = auth()->id();
            $this->FechaCreacion = now();
            $this->IdEstanciaHospitalaria = $this->UltimaEstancia->IdEstanciaHospitalaria;
          // $this->IdEstanciaHospitalaria = 262136; // Asigna un valor específico

        }
        $this->Fecha = $request->Fecha;
        $this->Presion = $request->PresionSistolica.'/'.$request->PresionDiastolica;
        $this->Temp = $request->Temp;
       // $this->Tem = 36;
        $this->Peso = $request->Peso;
        $this->Talla = $request->Talla;
        $this->Pulso = $request->Pulso;
        $this->Sato2 = $request->Sato2;
        $this->Fc = $request->Fc;
        $this->Fr = $request->Fr;
        $this->Pab = $request->Pab;
        $this->Ekg = $request->Ekg;
        $this->IdTipoRespiracion = $request->IdTipoRespiracion;
        $this->Pam = $request->Pam;
        $this->Sc = $request->Sc;
        $this->Co2 = $request->Co2;
        $this->Pvc = $request->Pvc;
        $this->Biss = $request->Biss;

        $this->save();
        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
    }
}
