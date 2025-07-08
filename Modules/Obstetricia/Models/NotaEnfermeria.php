<?php

namespace Modules\Obstetricia\Models;

use App\Models\Facturacion\Empleado as FacturacionEmpleado;
use Carbon\Carbon;
use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
// use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Common\Evolucion;
use Illuminate\Support\Facades\Validator;
use Modules\Obstetricia\Models\SignoVital;
use App\SIGH\Models\Common\AtencionEmerHosp;
use Awobaz\Compoships\Database\Eloquent\Relations\BelongsTo;
use Modules\Common\Models\Empleado;
use Modules\Hospitalizacion\Entities\Empleado as EntitiesEmpleado;

class NotaEnfermeria extends ModelBase
{

    protected $table = 'ObsNotas';

    protected $primaryKey = 'IdNota';

    public $timestamps = false;

    protected $fillable = [
        'IdAtencion',
        'IdServicio',
        'SecEstancia',
        'IdResponsable',
        'FechaApertura',
        'FechaCierre',
        'Observacion',
        'IdSignoVital',
        'IdNota',
        'Estado',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdServicio' => 'integer',
        'FechaCierre' => 'datetime',
        'FechaApertura' => 'datetime',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }
    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'IdServicio', 'IdServicio');
    }
    public function ultimaEstancia()
    {
        return $this->hasOne(Estancia::class, 'IdAtencion', 'IdAtencion')->latest('Secuencia');
    }

    public function estancias()
    {
        return $this->hasMany(Estancia::class, 'IdAtencion', 'IdAtencion');
    }
    public function estancia()
    {
        return $this->belongsTo(Estancia::class, 'IdEstanciaHospitalaria');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente')->withDefault();
    }

    // public function responsable()
    // {
    //     return $this->belongsTo(Empleado::class, 'IdResponsable', 'IdEmpleado')->withDefault();
    // }
    public function responsable()
    {
        return $this->belongsTo(Empleado::class, 'IdResponsable', 'IdEmpleado')->withDefault();
    }


    public function evolucion()
    {
        return $this->hasOne(SignoVital::class, 'IdSignoVital', 'IdSignoVital');
    }


    public function anamnesis()
    {
        return $this->hasOne(Anamnesis::class, 'IdNota', 'IdNota');
    }
    public function objetivos()
    {
        return $this->hasOne(Objetivos::class, 'IdNota', 'IdNota');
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
        public function empleados()
    {
        return $this->hasOne(EntitiesEmpleado::class, 'IdEmpleado', 'IdResponsable');
    }




    public function saveData($request)
    {

        $atencion = Estancia::where('IdAtencion', $request->IdAtencion)
            ->orderBy('Secuencia', 'desc')
            ->first();

        if (!$atencion) {
            throw new \Exception("No se encontró el registro de estancia para la atención proporcionada", 1);
        }
        $idServicio = $atencion->IdServicio;
        $secuencia = $atencion->Secuencia;
        //   Obtener el último registro de enf_signos_vitales para el IdAtencion dado
        $signoVital = SignoVital::where('IdAtencion', $request->IdAtencion)
            ->orderBy('IdSignoVital', 'desc')
            ->first();
        // if (!$signoVital) {
        //     throw new \Exception("No se encontró el registro de signos vitales para la atención proporcionada", 1);
        // }
        $idSignoVital = isset($signoVital) ? $signoVital->IdSignoVital : null;

        date_default_timezone_set('America/Lima');
        $fechahoraapertura =  $request->FechaApertura . ' ' . $request->HoraApertura;

        // Crear una nueva instancia de EnfNotas y asignar los valores
        $nota = new NotaEnfermeria();
        $nota->IdAtencion = $request->IdAtencion;
        $nota->IdServicio = $idServicio;
        // $nota->IdServicio = $request->IdServicio;
        $nota->SecEstancia = $secuencia;
        $nota->IdSignoVital = $idSignoVital;
        $nota->IdResponsable = auth()->id();
        // $nota->FechaApertura = $fechahoraapertura;
        // $nota->FechaApertura = $fechahoraapertura ? Carbon::create($fechahoraapertura)->format('d/m/Y H:i:s') : null;
        $nota->FechaApertura = $fechahoraapertura ? Carbon::create($fechahoraapertura) : null;
        // $nota->DatosSubjetivos = $request->DatosSubjetivos;
        // $nota->DatosObjetivos = $request->DatosObjetivos;
        $nota->Observacion = $request->Observacion;
        $nota->IdMedico = $request->IdMedico;
        $nota->Estado = 0;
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
