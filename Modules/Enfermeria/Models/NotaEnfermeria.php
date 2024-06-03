<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Common\Evolucion;
use Modules\Enfermeria\Models\SignoVital;
use Illuminate\Support\Facades\Validator;

class NotaEnfermeria extends ModelBase {

    protected $table = 'EnfNotas';

    protected $primaryKey = 'IdNota';

    public $timestamps = false;

    protected $fillable = [
        'IdAtencion',
        'IdServicio',
        'SecEstancia',
        'IdResponsable',
        'FechaApertura',
        'FechaCierre',
        'DatosSubjetivos',
        'DatosObjetivos',
        'Observacion',
        'IdSignoVital',
      
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdServicio' => 'integer',
        // 'Fecha' => 'datetime',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }
    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'IdServicio', 'IdServicio');
    }
    public function estancia()
    {
        return $this->belongsTo(Estancia::class, 'IdAtencion', 'IdAtencion',
            [ 'IdAtencion', 'Secuencia' ],
            [ 'IdAtencion', 'SecuenciaEstancia' ],
        );
    }


    public function responsable()
    {
        return $this->belongsTo(Empleado::class, 'IdResponsable', 'IdEmpleado')->withDefault();
    }

    public function evolucion()
    {
        return $this->hasOne(SignoVital::class, 'IdSignoVital', 'IdSignoVital');
    }


    // public function saveData($request)
    // {
          
    //         $this->IdAtencion = $request->IdAtencion;
    //         $this->IdServicio = $request->IdServicio;
    //         $this->SecEstancia = $request->SecEstancia;
    //         $this->IdResponsable = auth()->id();
    //         $this->FechaApertura = now();
    //         $this->FechaCierre = now();
    //         $this->DatosSubjetivos = $request->DatosSubjetivos;
    //         $this->DatosObjetivos = $request->DatosObjetivos;
    //         $this->Observacion = $request->Observacion;
    //         $this->IdSignoVital = $request->IdSignoVital;

    //     $this->save();
    //     return $this;
    // }
      public function saveData($request) {
        
       // Validar la solicitud
    $validator = Validator::make($request->all(), [
        // Agrega aquí las reglas de validación necesarias
    ]);

    // Si la validación falla, devolver los errores
    if ($validator->fails()) {
        return response()->json($validator->errors(), 422);
    }

    // Obtener los datos de IdServicio y Secuencia de AtencionesEstanciaHospitalaria
    $atencion = Estancia::where('IdAtencion', $request->IdAtencion)->first();
    $idServicio = $atencion->IdServicio;
    $secuencia = $atencion->Secuencia;

    // Crear una nueva instancia de EnfNotas y asignar los valores
    $nota = new NotaEnfermeria();
    $nota->IdAtencion = $request->IdAtencion;
    $nota->IdServicio = $idServicio;
    $nota->SecEstancia = $secuencia; 
    $nota->IdResponsable = auth()->id(); 
    // $this->IdResponsable = auth()->id();
    $nota->FechaApertura = now();
    $this->FechaCierre = now();
    $this->DatosSubjetivos = $request->DatosSubjetivos;
    $this->DatosObjetivos = $request->DatosObjetivos;
    $this->Observacion = $request->Observacion;
    $this->IdSignoVital = $request->IdSignoVital;
    // Asignar otros campos de la nota aquí

    // Guardar la nueva nota en la base de datos
    $nota->save();

    // Devolver la respuesta
    return response()->json(['message' => 'Nota registrada con éxito'], 200);
    }


    public function deleteData()
    {
        return $this->delete();
    }
}
