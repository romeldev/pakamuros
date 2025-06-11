<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Evolucion;
use Modules\CentroQuirurgico\Http\Requests\NotaQuirurgicoRequest;
use Modules\CentroQuirurgico\Http\Resources\NotaQuirurgicoResource;
use Modules\Common\Models\Empleado as ModelsEmpleado;

class NotaQuirurgico extends ModelBase
{

    protected $table = 'cqx_Notas';

    protected $primaryKey = 'IdNota';

    public $timestamps = false;

    protected $fillable = [
        'IdAtencion',
        // 'IdReporteAnestesiologo',
        'IdResponsable',
        'FechaApertura',
        'FechaCierre',
        'DatosSubjetivos',
        'DatosObjetivos',
        'CierreFinal',
        'Apreciacion',
        'PlanPreanestesica',
        'IdProgramacion'

    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        //  'IdReporteAnestesiologo' => 'integer',
        'IdResponsable' => 'integer',
        'IdProgramacion' => 'integer',
        'FechaApertura' => 'datetime',
        'FechaCierre' => 'datetime',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }
    public function programacion()
    {
        return $this->belongsTo(Programacion::class, 'IdProgramacion', 'IdProgramacion');
    }

    public function usuario()
    {
        return $this->belongsTo(Empleado::class, 'IdResponsable', 'IdEmpleado')->withDefault();
    }

    public function responsable()
    {
        return $this->belongsTo(ModelsEmpleado::class, 'IdResponsable', 'IdEmpleado')->withDefault();
    }
    public function estancia()
    {
        return $this->belongsTo(Estancia::class, 'IdEstanciaHospitalaria');
    }
    public function estancias()
    {
        return $this->hasMany(Estancia::class, 'IdAtencion', 'IdAtencion');
    }
    public function reporteAnestesiologo()
    {
        return $this->hasOne(ReporteAnestesiologo::class, 'IdReporteAnestesiologo');
    }

    // public function saveData($request)
    // {
    //   //  dd($request->all());
    //     $fechaApertura = $request->FechaApertura ." " .$request->HoraApertura;
    //     if (!$this->IdNota) {
    //         $this->IdAtencion = $request->IdAtencion;
    //         $this->IdReporteAnestesiologo = isset($request->IdReporteAnestesiologo) ?  $request->IdReporteAnestesiologo : null;
    //         // Asignamos otros campos
    //         $this->IdResponsable = auth()->id();
    //         $this->FechaApertura = $fechaApertura;
    //         $this->FechaCierre = now();
    //     }
    //     // Asignamos los otros valores de la nota quirúrgica
    //     $this->DatosSubjetivos = $request->DatosSubjetivos;
    //     $this->DatosObjetivos = $request->DatosObjetivos;
    //     $this->Apreciacion = $request->Apreciacion;
    //     $this->PlanPreanestesica = $request->PlanPreanestesica;
    //     // Guardamos la nota quirúrgica
    //     $this->save();
    //     // Devolvemos el modelo creado o actualizado
    //     return $this;
    // }
    public function saveData($request)
    {
        $fechaApertura = $request->FechaApertura . " " . $request->HoraApertura;
        if (!$this->IdNota) {
            $this->IdAtencion = $request->IdAtencion;
            $this->IdResponsable = auth()->id();
            $this->FechaApertura = $fechaApertura;
            $this->FechaCierre = now();
        }
        $this->IdProgramacion = $request->IdProgramacion;
        $this->DatosSubjetivos = $request->DatosSubjetivos;
        $this->DatosObjetivos = $request->DatosObjetivos;
        $this->Apreciacion = $request->Apreciacion;
        $this->PlanPreanestesica = $request->PlanPreanestesica;
        $this->save();
        return $this;
    }
    public function deleteData()
    {
        return $this->delete();
    }
}
