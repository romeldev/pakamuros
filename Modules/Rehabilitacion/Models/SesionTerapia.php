<?php

namespace Modules\Rehabilitacion\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Empleado;

class SesionTerapia extends ModelBase {

    protected $table = 'reh_sessiones_terapias';

    protected $primaryKey = 'IdSesion';

    public $timestamps = false;

    const ESTADO_CANCELADO = 0;
    const ESTADO_REGISTRADO = 1;
    const ESTADO_EJECUTADO = 2;

    protected $fillable = [
        'IdOrdenTerapia',
        'IdTerapia',
        'IdEmpleado',
        'Fecha',
        'Estado',
        'Comentario',


        'SignosVitales',
        'IdEmpleadoSV',
    ];

    protected $casts = [
        'IdOrdenTerapia' => 'integer',
        'IdTerapia' => 'integer',
        'IdEmpleado' => 'integer',
        'Estado' => 'integer',
        'Fecha' => 'datetime',

        'IdEmpleadoSV' => 'integer',
        'SignosVitales' => 'array',
    ];

    public function estados()
    {
        return collect([
            (object) ['value' => self::ESTADO_CANCELADO, 'text' => 'Cancelado', 'color' => 'red' ],
            (object) ['value' => self::ESTADO_REGISTRADO, 'text' => 'Registrado', 'color' => 'info' ],
            (object) ['value' => self::ESTADO_EJECUTADO, 'text' => 'Ejecutado', 'color' => 'success' ],
        ]);
    }

    public function getEstadoItemAttribute()
    {
        return $this->estados()->firstWhere('value', $this->Estado);
    }

    public function ordenTerapia()
    {
        return $this->belongsTo(OrdenTerapia::class, 'IdOrdenTerapia', 'IdOrdenTerapia');
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'IdEmpleado', 'IdEmpleado')->withDefault();
    }
    public function empleadoSV()
    {
        return $this->belongsTo(Empleado::class, 'IdEmpleadoSV', 'IdEmpleado')->withDefault();
    }

    public function terapia()
    {
        return $this->belongsTo(Terapia::class, 'IdTerapia', 'IdTerapia');
    }


    public function getSignosVitalesFormatAttribute()
    {
        if(!$this->SignosVitales) return null;

        $presionArray = explode('/', $this->SignosVitales['Presion']);
        return [
            'PresionSistolica' => $presionArray[0]?? null,
            'PresionDiastolica' => $presionArray[1]?? null,
            'Presion' => $this->SignosVitales['Presion'],
            'Temp' => $this->SignosVitales['Temp'],
            'Peso' => $this->SignosVitales['Peso'],
            'Talla' => $this->SignosVitales['Talla'],
            'Pulso' => $this->SignosVitales['Pulso'],
            'Sato2' => $this->SignosVitales['Sato2'],
            'Fc' => $this->SignosVitales['Fc'],
            'Fr' => $this->SignosVitales['Fr'],
        ];
    }

    public function saveData($request) {

        if(!$this->IdEmpleado) {
            $this->IdEmpleado = auth()->id();
        }
        $this->Estado = self::ESTADO_EJECUTADO;
        // $this->Fecha = $request->Fecha;
        $this->Comentario = $request->Comentario;
        $this->save();
        // dd('session', $this->toArray());
        return $this;
    }


    public function saveSV($request) {
        if(!$this->IdSesion) {
            $this->Fecha = now();
        }

        $this->IdOrdenTerapia = $request->IdOrdenTerapia;
        $this->IdEmpleadoSV = auth()->id();
        $this->Estado = $request->Cancelado? self::ESTADO_CANCELADO : self::ESTADO_EJECUTADO;

        if($request->Cancelado){
            $this->SignosVitales = null;
        }else {
            $this->SignosVitales = [
                'Presion' => $request->PresionSistolica.'/'.$request->PresionDiastolica,
                'Temp' => $request->Temp,
                'Peso' => $request->Peso,
                'Talla' => $request->Talla,
                'Pulso' => $request->Pulso,
                'Sato2' => $request->Sato2,
                'Fc' => $request->Fc,
                'Fr' => $request->Fr,
            ];
        }

        $this->save();
        // dd('session', $this->toArray());
        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
    }
}

