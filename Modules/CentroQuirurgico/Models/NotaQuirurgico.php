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
        'IdReporteAnestesiologo',
        'IdResponsable',
        'FechaApertura',
        'FechaCierre',
        'DatosSubjetivos',
        'DatosObjetivos',
        'CierreFinal',
        'Apreciacion',
        'PlanPreanestesica',

    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdReporteAnestesiologo' => 'integer',
        'IdResponsable' => 'integer',
        'FechaApertura' => 'datetime',
        'FechaCierre' => 'datetime',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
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
    // public function reporteAnestesiologo()
    // {
    //     return $this->belongsTo(ReporteAnestesiologo::class, 'IdReporteAnestesiologo', 'IdReporteAnestesiologo');
    // }
    public function reporteAnestesiologo()
    {
        return $this->hasOne(ReporteAnestesiologo::class, 'IdReporteAnestesiologo');
    }





    // public function saveData($request)
    // {
        
    //     if (!$this->IdNota) {
    //         $this->IdAtencion = $request->IdAtencion;

    //         // Obtener el IdReporteAnestesiologo si no viene en la petición
    //         if (!$request->IdReporteAnestesiologo) {
    //             $reporteAnestesiologico = ReporteAnestesiologo::whereHas('programacion', function ($query) use ($request) {
    //                 $query->where('IdAtencion', $request->IdAtencion);
    //             })->first();
    //             if ($reporteAnestesiologico) {
    //                 $this->IdReporteAnestesiologo = $reporteAnestesiologico->IdReporteAnestesiologo;
    //             } else {
    //                 return response()->json(['error' => 'No se encontró un Reporte Anestesiológico para esta atención'], 404);
    //             }
    //         } else {
    //             $this->IdReporteAnestesiologo = $request->IdReporteAnestesiologo;
    //         }

    //         $this->IdResponsable = auth()->id();
    //         $this->FechaApertura = now();
    //         $this->FechaCierre = now();
    //     }
    //     $this->DatosSubjetivos = $request->DatosSubjetivos;
    //     $this->DatosObjetivos = $request->DatosObjetivos;
    //     $this->Apreciacion = $request->Apreciacion;
    //     $this->PlanPreanestesica = $request->PlanPreanestesica;
    //     $this->save();
    //     return $this;
    // }
    public function saveData($request)
{
    if (!$this->IdNota) {
        $this->IdAtencion = $request->IdAtencion;

        /*

        // Verificar si el IdReporteAnestesiologo está presente en la petición
        if (!$request->IdReporteAnestesiologo) {
            // Intentamos encontrar un Reporte Anestesiológico basado en la atención
            $reporteAnestesiologico = ReporteAnestesiologo::whereHas('programacion', function ($query) use ($request) {
                $query->where('IdAtencion', $request->IdAtencion);
            })->first();

            if (!$reporteAnestesiologico) {
                // Si no se encuentra, se crea uno nuevo
                $reporteAnestesiologico = ReporteAnestesiologo::create([
                    'IdAtencion' => $request->IdAtencion,  // Aquí se asume que la tabla tiene esta relación
                    // Añadir otros campos requeridos para crear el ReporteAnestesiologo
                ]);
            }

            // Asignamos el IdReporteAnestesiologo, ya sea creado o encontrado
            $this->IdReporteAnestesiologo = $reporteAnestesiologico->IdReporteAnestesiologo;
        } else {
            $this->IdReporteAnestesiologo = $request->IdReporteAnestesiologo;
        }

        */


        
        $this->IdReporteAnestesiologo = isset($request->IdReporteAnestesiologo) ?  $request->IdReporteAnestesiologo : null;

        // Asignamos otros campos
        $this->IdResponsable = auth()->id();
        $this->FechaApertura = now();
        $this->FechaCierre = now();
    }

    // Asignamos los otros valores de la nota quirúrgica
    $this->DatosSubjetivos = $request->DatosSubjetivos;
    $this->DatosObjetivos = $request->DatosObjetivos;
    $this->Apreciacion = $request->Apreciacion;
    $this->PlanPreanestesica = $request->PlanPreanestesica;

    // Guardamos la nota quirúrgica
    $this->save();

    // Devolvemos el modelo creado o actualizado
    return $this;
}



    public function deleteData()
    {
        return $this->delete();
    }
}
