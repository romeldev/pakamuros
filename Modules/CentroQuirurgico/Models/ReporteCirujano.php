<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\VEmpleado;
use Modules\Firma\Traits\Documentable;

class ReporteCirujano extends ModelBase
{
    //use Documentable;

    protected $table = 'cqx_reportes_cirujano';

    public $primaryKey = 'IdReporteCirujano';

    public $timestamps = false;

    public $reportView = 'centroquirurgico::reports.reporte-cirujano';

    protected $fillable = [
        'IdProgramacion',
        'HallazgosQuirurgicos',
        'ProcedimientoQuirurgico',
        'IdTipoRecuentoGasa',
        'RecuentoGasasObservacion',
        'TieneMuestraQuirurgica',
        'Observaciones',
        'FechaApertura',
        'Estado',
        'InicioCirugia',
        'FinCirugia',
       // 'IdReporteAnestesiologo'
    ];

    protected $casts = [
        'IdProgramacion' => 'integer',
       // 'IdReporteAnestesiologo' => 'integer',
        'IdTipoRecuentoGasa' => 'integer',
        'TieneMuestraQuirurgica' => 'integer',
        'Estado' => 'integer',
        'FechaApertura' => 'datetime',
        'InicioCirugia' => 'datetime',
        'FinCirugia' => 'datetime',

    ];

    public function programacion()
    {
        return $this->belongsTo(Programacion::class, 'IdProgramacion', 'IdProgramacion');
    }

    public function recuentoGasa()
    {
        return $this->belongsTo(TipoRecuentoGasa::class, 'IdTipoRecuentoGasa', 'IdTipoRecuentoGasa')->withDefault();
    }

    public function anestesiaAplicada()
    {
        return $this->belongsTo(TipoAnestesia::class, 'IdTipoAnestesiaAplicada', 'IdTipoAnestesia')->withDefault();
    }

    public function reporteCirujanoDiagnosticos()
    {
        return $this->hasMany(ReporteCirujanoDiagnostico::class, 'IdReporteCirujano', 'IdReporteCirujano');
    }

    public function reporteCirujanoProcedimientos()
    {
        return $this->hasMany(ReporteCirujanoProcedimiento::class, 'IdReporteCirujano', 'IdReporteCirujano');
    }

    public function reporteCirujanoDrenajes()
    {
        return $this->hasMany(ReporteCirujanoDrenaje::class, 'IdReporteCirujano', 'IdReporteCirujano');
    }

    public function diagnosticos()
    {
        return $this->belongsToMany(CatalogoDiagnostico::class, ReporteCirujanoDiagnostico::class, 'IdReporteCirujano', 'IdDiagnostico', 'IdReporteCirujano', 'IdDiagnostico');
    }
    public function cirujanoDiagnosticos()
    {
        return $this->hasMany(ReporteCirujanoDiagnostico::class, 'IdReporteCirujano', 'IdReporteCirujano');
    }


    public function procedimientos()
    {
        return $this->belongsToMany(CatalogoServicio::class, ReporteCirujanoProcedimiento::class, 'IdReporteCirujano', 'IdProducto', 'IdReporteCirujano', 'IdProducto');
    }
    public function cirujanoProcedimientos()
    {
        return $this->hasMany(ReporteCirujanoProcedimiento::class, 'IdReporteCirujano', 'IdReporteCirujano');
    }


    public function drenajes()
    {
        return $this->belongsToMany(TipoDrenaje::class, ReporteCirujanoDrenaje::class, 'IdReporteCirujano', 'IdTipoDrenaje', 'IdReporteCirujano', 'IdTipoDrenaje');
    }


    // public function cirujanos()
    // {
    //     return $this->profesionales()->where('Tipo', CirujanoProfesional::TIPO_CIRUJANO);
    // }
    public function cirujanos()
    {
        return $this->profesionales()
            ->where('Tipo', CirujanoProfesional::TIPO_CIRUJANO)
            ->withPivot('Rol', 'IdCirujanoProfesional'); // Esto te permitirá acceder al campo 'Rol' en el pivote
    }
    public function enfermeras()
    {
        return $this->profesionales()
            ->where('Tipo', EnfermeraProfesional::TIPO_ENFERMERA)
            ->withPivot('Rol', 'IdCirujanoProfesional'); // Esto te permitirá acceder al campo 'Rol' en el pivote
    }
    public function tecnicos()
    {
        return $this->profesionales()
            ->where('Tipo', TecnicoProfesional::TIPO_TECNICO)
            ->withPivot('Rol'); // Esto te permitirá acceder al campo 'Rol' en el pivote
    }
    public function anestesiologosReporte()
    {
        return $this->profesionales()
            ->where('Tipo', AnestesiologoProfesional::TIPO_ANESTESIOLOGO)
            ->withPivot('Rol'); // Esto te permitirá acceder al campo 'Rol' en el pivote
    }

    public function anestesiologos()
    {
        return $this->profesionales()->where('Tipo', CirujanoProfesional::TIPO_ANESTESIOLOGO);
    }
    // public function enfermeras()
    // {
    //     return $this->profesionales()->where('Tipo', CirujanoProfesional::TIPO_ENFERMERA);
    // }
    // public function tecnicos()
    // {
    //     return $this->profesionales()->where('Tipo', CirujanoProfesional::TIPO_TECNICO);
    // }
    public function circulante()
    {
        return $this->profesionales()->where('Rol', CirujanoProfesional::ROL_CIRCULANTE);
    }
    public function instumentista()
    {
        return $this->profesionales()->where('Rol', CirujanoProfesional::ROL_INSTRUMENTISTA);
    }
    public function principal()
    {
        return $this->profesionales()->where('Rol', CirujanoProfesional::ROL_PRINCIPAL);
    }
    public function asistente()
    {
        return $this->profesionales()->where('Rol', CirujanoProfesional::ROL_ASISTENTE);
    }
    public function CirujanoProfesionales()
    {
        return $this->hasMany(CirujanoProfesional::class, 'IdReporteCirujano', 'IdReporteCirujano');
    }
    public function profesionales()
    {
        return $this->belongsToMany(VEmpleado::class, CirujanoProfesional::class, 'IdReporteCirujano', 'IdEmpleado', 'IdReporteCirujano', 'IdEmpleado');
    }

    // public function reporteAnestesiologo()
    // {
    //     return $this->hasOne(ReporteAnestesiologo::class, 'IdReporteAnestesiologo', 'IdReporteAnestesiologo');
    // }



    public function saveData($request)
    {
        $this->IdProgramacion = $request->IdProgramacion;
       // $this->IdReporteAnestesiologo = $request->IdReporteAnestesiologo;
        $this->HallazgosQuirurgicos = $request->HallazgosQuirurgicos;
        $this->ProcedimientoQuirurgico = $request->ProcedimientoQuirurgico;
        $this->IdTipoRecuentoGasa = $request->IdTipoRecuentoGasa;
        $this->RecuentoGasasObservacion = $request->RecuentoGasasObservacion;
        $this->TieneMuestraQuirurgica = $request->TieneMuestraQuirurgica;
        $this->Observaciones = $request->Observaciones;
      //  $this->InicioCirugia = $request->InicioCirugia;
      //  $this->FinCirugia = $request->FinCirugia;
        $this->FechaApertura = now();
        $this->Estado = 0;
        $this->save();
        // Guardar reporte anestesiología


        $this->saveDiagnosticos($request->Diagnosticos);
        $this->saveProcedimientos($request->Procedimientos);
        $this->saveDrenajes($request->Drenajes);
        $this->saveCirujanosAnestesiologosEnfermerasTecnicos($request->Cirujanos, $request->Anestesiologos, $request->Enfermeras, $request->Tecnicos, $request->Circulante, $request->Instumentista, $request->Principal, $request->Asistente);

        return $this;
    }

    public function saveDiagnosticos($data)
    {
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
        // dd($detalles);
        $this->Procedimientos()->sync($detalles);
    }

    public function saveDrenajes($data)
    {
        $detalles = collect($data)->mapWithKeys(function ($row) {
            return [
                $row['IdTipoDrenaje'] => [
                    'Cantidad' => $row['Cantidad'],
                    'Observacion' => $row['Observacion'],
                ]
            ];
        })->toArray();

        $this->Drenajes()->sync($detalles);
    }
    public function saveCirujanosAnestesiologosEnfermerasTecnicos($dataCirujanos, $dataAnestesiologos, $dataEnfermeras, $dataTecnicos)
    {
        // Initialize an empty array to hold all professionals
        $data = [];

        // Define professional types in an associative array to avoid redundancy
        $professionalTypes = [
            CirujanoProfesional::TIPO_CIRUJANO => $dataCirujanos,
            CirujanoProfesional::TIPO_ANESTESIOLOGO => $dataAnestesiologos,
            CirujanoProfesional::TIPO_ENFERMERA => $dataEnfermeras,
            CirujanoProfesional::TIPO_TECNICO => $dataTecnicos,
        ];

        // Loop through each professional type and append to the $data array
        foreach ($professionalTypes as $type => $dataSet) {
            // Ensure that $dataSet is an array and not null or invalid
            if (is_array($dataSet) && !empty($dataSet)) {
                foreach ($dataSet as $row) {
                    // Check if the 'IdEmpleado' key exists in the row
                    if (isset($row['IdEmpleado'])) {
                        $data[$row['IdEmpleado']] = [
                            'Tipo' => $type,
                            'Rol' => $row['Rol'],
                        ];
                    }
                }
            }
        }

        // Sync the professionals with the given data
        $this->Profesionales()->sync($data);
    }
    // public function saveProfesionales($data, $tipo)
    // {
    //     $detalles = collect($data)->mapWithKeys(function ($row) use($tipo) {
    //         return [
    //             $row['IdEmpleado'] => [
    //                 'Tipo' => $tipo,
    //             ]
    //         ];
    //     })->toArray();

    //     $this->Profesionales()->sync($detalles);
    // }
    public function saveProfesionales($data, $tipo)
    {
        // Convertir el array de profesionales a un array de clave => valor
        $detalles = collect($data)->mapWithKeys(function ($row) use ($tipo) {
            // Asegurarse de que se pase el 'Rol' correctamente
            return [
                $row['IdEmpleado'] => [
                    'Tipo' => $tipo,
                    'Rol' => $row['Rol'] // Asegúrate de incluir el Rol
                ]
            ];
        })->toArray();

        // Sincronizar los profesionales con los datos proporcionados
        $this->Profesionales()->sync($detalles);
    }
}
