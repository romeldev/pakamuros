<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\VEmpleado;
use Modules\Common\Models\CatalogoEspecialidad;
use Modules\Common\Models\Empleado as ModelsEmpleado;


class Programacion extends ModelBase
{
    protected $table = 'SISJAEN.dbo.cqx_programaciones';

    public $primaryKey = 'IdProgramacion';

    public $timestamps = false;

    protected $fillable = [
        'IdProgramacion',
        'IdAtencion',
        'IdSolicitudSop',
        'FechaProg',
        'FechaRegistro',
        'IdEspecialidad',
        'IdTipoAnestesia',
        'IdSala',
        'TiempoHoras',
        'Observaciones',
        'Orden',
        'RecibidoSolicitudSOP',
        'IdResponsable'
    ];

    protected $casts = [
        'IdProgramacion' => 'integer',
        'IdAtencion' => 'integer',
        'IdSolicitudSop' => 'integer',
        'FechaProg' => 'date',
        'FechaRegistro' => 'datetime',
        'IdEspecialidad' => 'integer',
        'IdTipoAnestesia' => 'integer',
        'IdSala' => 'integer',
        'Orden' => 'integer',
        'RecibidoSolicitudSOP' => 'integer',
        'IdResponsable' => 'integer',
    ];

    // public function getTiempoTextAttribute()
    // {
    //     $parts = explode(':', $this->TiempoHoras);

    //     $horas = (int) $parts[0]?? '00';

    //     $minutos = (int) $parts[1]?? '00';

    //     $value = "";

    //     if($horas > 0) {
    //         $value .= $horas . "H";
    //     }

    //     if($minutos > 0) {
    //         $value .= $minutos . "M";
    //     }

    //     return $value;
    // }
    public function getTiempoTextAttribute()
    {
        $parts = explode(':', $this->TiempoHoras ?? '00:00'); // Asegura valor base

        $horas = isset($parts[0]) ? (int) $parts[0] : 0;
        $minutos = isset($parts[1]) ? (int) $parts[1] : 0;

        $value = "";

        if ($horas > 0) {
            $value .= $horas . "H";
        }

        if ($minutos > 0) {
            $value .= $minutos . "M";
        }

        return $value;
    }


    public function solicitudSop()
    {
        return $this->belongsTo(SOPSolicitud::class, 'IdSolicitudSop', 'id')->withDefault();
    }
    public function responsable()
    {
        return $this->belongsTo(ModelsEmpleado::class, 'IdResponsable', 'IdEmpleado')->withDefault();
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    // public function reporteCirujano()
    // {
    //     return $this->hasOne(ReporteCirujano::class, 'IdProgramacion', 'IdProgramacion')->withDefault();
    // }
    public function reporteCirujano()
    {
        return $this->hasMany(ReporteCirujano::class, 'IdProgramacion', 'IdProgramacion');
    }

    // public function reporteAnestesiologo()
    // {
    //     return $this->hasOne(ReporteAnestesiologo::class, 'IdProgramacion', 'IdProgramacion')->withDefault();
    // }
    public function reporteAnestesiologo()
    {
        return $this->hasMany(ReporteAnestesiologo::class, 'IdProgramacion', 'IdProgramacion');
    }
    public function reporteChequePreSop()
    {
        return $this->hasMany(ReporteChequeoPreSop::class, 'IdProgramacion', 'IdProgramacion');
    }
    public function reporteEnfermeria()
    {
        return $this->hasOne(ReporteChequeoPreSop::class, 'IdProgramacion', 'IdProgramacion')->withDefault();
    }

    public function sala()
    {
        return $this->belongsTo(Sala::class, 'IdSala', 'IdSala')->withDefault();
    }

    public function especialidad()
    {
        return $this->belongsTo(CatalogoEspecialidad::class, 'IdEspecialidad', 'IdEspecialidad')->withDefault();
    }

    public function tipoAnestesia()
    {
        return $this->belongsTo(TipoAnestesia::class, 'IdTipoAnestesia', 'IdTipoAnestesia')->withDefault();
    }

    public function programacionDiagnosticos()
    {
        return $this->hasMany(ProgramacionDiagnostico::class, 'IdProgramacion', 'IdProgramacion');
    }

    public function programacionProcedimientos()
    {
        return $this->hasMany(ProgramacionProcedimiento::class, 'IdProgramacion', 'IdProgramacion');
    }

    public function programacionProfesionales()
    {
        return $this->hasMany(ProgramacionProfesional::class, 'IdProgramacion', 'IdProgramacion');
    }

    public function diagnosticos()
    {
        return $this->belongsToMany(CatalogoDiagnostico::class, ProgramacionDiagnostico::class, 'IdProgramacion', 'IdDiagnostico', 'IdProgramacion', 'IdDiagnostico');
    }

    public function procedimientos()
    {
        return $this->belongsToMany(CatalogoServicio::class, ProgramacionProcedimiento::class, 'IdProgramacion', 'IdProducto', 'IdProgramacion', 'IdProducto');
    }

    public function profesionales()
    {
        return $this->belongsToMany(VEmpleado::class, ProgramacionProfesional::class, 'IdProgramacion', 'IdEmpleado', 'IdProgramacion', 'IdEmpleado');
    }

    public function cirujanos()
    {
        return $this->profesionales()->where('Tipo', ProgramacionProfesional::TIPO_CIRUJANO);
    }

    public function anestesiologos()
    {
        return $this->profesionales()->where('Tipo', ProgramacionProfesional::TIPO_ANESTESIOLOGO);
    }

    public function ReporteChequeoPreSop()
    {
        return $this->hasOne(ReporteChequeoPreSop::class, 'IdProgramacion', 'IdProgramacion')
            ->where('Tipo', 'chequeo-pre-sop')
            ->withDefault();
    }

    public function deleteData()
    {
        $this->programacionDiagnosticos()->delete();
        $this->programacionProcedimientos()->delete();
        $this->programacionProfesionales()->delete();
        $this->delete();
        return true;
    }

    public function saveData($request)
    {
        $this->IdAtencion = $request->Atencion['IdAtencion'];
        $this->IdSolicitudSop = $request->SolicitudSop['IdSolicitudSop'];
        $this->FechaProg = $request->FechaProg;
        $this->FechaRegistro = now();
        $this->IdEspecialidad = $request->IdEspecialidad;
        $this->IdTipoAnestesia = $request->IdTipoAnestesia;
        $this->IdSala = $request->IdSala;
        $this->Orden = $request->Orden;
        $this->TiempoHoras = $request->TiempoHoras;
        $this->Observaciones = $request->Observaciones;
        $this->RecibidoSolicitudSOP = 1;
        $this->IdResponsable = auth()->id();
        $this->save();

        $this->saveDiagnosticos($request->Diagnosticos);
        $this->saveProcedimientos($request->Procedimientos);
        $this->saveCirujanosAnestesiologos($request->Cirujanos, $request->Anestesiologos);

        // $this->load([
        //     'ProgramacionDiagnosticos.Diagnostico',
        //     'ProgramacionProcedimientos.Procedimiento',
        //     'programacionProfesionales.Profesional',
        // ]);
        return $this;
    }

    public function saveDiagnosticos($data)
    {
        // $detalles = collect($data)->mapWithKeys(function ($row) {
        //     return [
        //         $row['IdDiagnostico']
        //     ];
        // })->toArray();
        $detalles = collect($data)->pluck('IdDiagnostico')->toArray();

        $this->Diagnosticos()->sync($detalles);
    }

    public function saveProcedimientos($data)
    {
        $detalles = collect($data)->mapWithKeys(function ($row) {
            return [
                $row['IdProducto'] => [
                    'IdDiagnostico' => $row['IdDiagnostico'],
                    'Tipo' => $row['Tipo'],
                ]
            ];
        })->toArray();

        $this->Procedimientos()->sync($detalles);
    }

    public function saveCirujanosAnestesiologos($dataCirujanos, $dataAnestesiologos)
    {
        $data = [];

        foreach ($dataCirujanos as $row) {
            $data[$row['IdEmpleado']] = [
                'Tipo' => ProgramacionProfesional::TIPO_CIRUJANO,
            ];
        }

        foreach ($dataAnestesiologos as $row) {
            $data[$row['IdEmpleado']] = [
                'Tipo' => ProgramacionProfesional::TIPO_ANESTESIOLOGO,
            ];
        }

        $this->Profesionales()->sync($data);
    }

    public function saveProfesionales($data, $tipo)
    {
        $detalles = collect($data)->mapWithKeys(function ($row) use($tipo) {
            return [
                $row['IdEmpleado'] => [
                    'Tipo' => $tipo,
                ]
            ];
        })->toArray();

        $this->Profesionales()->sync($detalles);
    }
}
