<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Common\Evolucion;
use Illuminate\Support\Facades\Validator;
use Modules\Enfermeria\Models\SignoVital;
use Awobaz\Compoships\Database\Eloquent\Relations\BelongsTo;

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
        'IdNota',
        'Estado',
      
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
    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente')->withDefault();
    }

    // public function usuario()
    // {
    //     return $this->belongsTo(Empleado::class, 'IdUsuario', 'IdEmpleado')->withDefault();
    // }
    public function responsable()
    {
        return $this->belongsTo(Empleado::class, 'IdResponsable', 'IdEmpleado')->withDefault();
    }

    public function evolucion()
    {
        return $this->hasOne(SignoVital::class, 'IdSignoVital', 'IdSignoVital');
    }

    public function notasPlanes()
    {
        return $this->hasMany(NotaPlan::class, 'IdNota', 'IdNota');
    }
    public function notasEvaluacion()
    {
        return $this->hasMany(NotaEvaluacion::class, 'IdNota', 'IdNota');
    }
    public function notasIntervencion()
    {
        return $this->hasMany(NotaIntervencion::class, 'IdNota', 'IdNota');
    }
    public function notasDiagnosticos()
    {
        return $this->hasMany(NotaDiagnostico::class, 'IdNota', 'IdNota');
    }
  

    public function saveData($request) {
        // // Validar la solicitud
        // $validator = Validator::make($request->all(), [
        //     // Agrega aquí las reglas de validación necesarias
        // ]);

        // // Si la validación falla, devolver los errores
        // if ($validator->fails()) {
        //     return response()->json($validator->errors(), 422);
        // }

        // Obtener los datos de IdServicio y Secuencia de AtencionesEstanciaHospitalaria
    //  $atencion = Estancia::where('IdAtencion', $request->IdAtencion)->first();
        // Obtener el último registro de Estancia para el IdAtencion dado
        $atencion = Estancia::where('IdAtencion', $request->IdAtencion)
        ->orderBy('Secuencia', 'desc') // Suponiendo que tienes un campo created_at para ordenar cronológicamente
        ->first();

            if (!$atencion) {
            return response()->json(['message' => 'No se encontró el registro de estancia para la atención proporcionada'], 404);
    }
        $idServicio = $atencion->IdServicio;
        $secuencia = $atencion->Secuencia;
    //   Obtener el último registro de enf_signos_vitales para el IdAtencion dado
        $signoVital = SignoVital::where('IdAtencion', $request->IdAtencion)
        ->orderBy('IdSignoVital', 'desc') // Suponiendo que tienes un campo created_at para ordenar cronológicamente
        ->first();

        if (!$signoVital) {
            return response()->json(['message' => 'No se encontró el registro de signos vitales para la atención proporcionada'], 404);
        }
        $idSignoVital = $signoVital->IdSignoVital;
 
            
        // Crear una nueva instancia de EnfNotas y asignar los valores
        $nota = new NotaEnfermeria();
        $nota->IdAtencion = $request->IdAtencion;
        $nota->IdServicio = $idServicio;
        $nota->SecEstancia = $secuencia; 
        $nota->IdSignoVital = $idSignoVital; 
        $nota->IdResponsable = auth()->id(); 
        // $this->IdResponsable = auth()->id();
        $nota->FechaApertura = $request->FechaApertura;
        $nota->FechaCierre = $request->FechaCierre;
    // $nota->IdSignoVital = $request->IdSignoVital;
        $nota->DatosSubjetivos = $request->DatosSubjetivos;
        $nota->DatosObjetivos = $request->DatosObjetivos;
        $nota->Observacion = $request->Observacion;
    //  $this->IdSignoVital = $request->IdSignoVital;
        $nota->Estado = 0;
        // Asignar otros campos de la nota aquí

        // Guardar la nueva nota en la base de datos
        $nota->save();

        // Devolver la respuesta
        return $nota;

      



        
 
     }


    public function deleteData()
    {
        return $this->delete();
    }
}
