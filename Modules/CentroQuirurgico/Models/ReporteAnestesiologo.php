<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Common\VEmpleado;
use Modules\Firma\Traits\Documentable;
use Modules\CentroQuirurgico\Models\RecetaGeneral;


class ReporteAnestesiologo extends ModelBase
{
    //use Documentable;

    protected $table = 'cqx_reportes_anestesiologo';

    public $primaryKey = 'IdReporteAnestesiologo';

    public $timestamps = false;

    public $reportView = 'centroquirurgico::reports.reporte-anestesiologo';

    protected $fillable = [
        'IdProgramacion',
        'InicioAnestesia',
        'FinAnestesia',
        'InicioCirugia',
        'FinCirugia',
        'UltimoAnestEnSala',
        'IdUltimoAnestesiologo',
        'IdTipoAnestesiaAplicada',
        'OtraAnestesiaAplicada',
        'Induccion',
        'Mantenimiento',
        'RecuperacionPostAnestesica',
        'CondicionAbandonarSop',
        'Indicaciones',
        'IdDestinoPaciente',
        //'NotaAnestesioloho',
        'IdServicioDestino',
        'OtroDestinoPaciente',
        'Grafica',
        'Balance',
        'TratamientoSOP',
        'ComplicacionesSOP',
        'FechaApertura',
        'Estado'
    ];

    protected $casts = [
        'IdProgramacion' => 'integer',
        'InicioAnestesia' => 'datetime',
        'FinAnestesia' => 'datetime',
        'InicioCirugia' => 'datetime',
        'FinCirugia' => 'datetime',
        'FechaApertura' => 'datetime',
        'UltimoAnestEnSala' => 'boolean',
        'IdUltimoAnestesiologo' => 'integer',
        'IdTipoAnestesiaAplicada' => 'integer',
        'IdDestinoPaciente' => 'integer',
        'IdServicioDestino' => 'integer',
        'Estado' => 'integer',

    ];

    public function programacion()
    {
        return $this->belongsTo(Programacion::class, 'IdProgramacion', 'IdProgramacion');
    }
    public function receta()
    {
        return $this->belongsTo(RecetaGeneral::class, 'IdProgramacion', 'IdProgramacion');
    }
    public function tipoAnestesia()
    {
        return $this->belongsTo(TipoAnestesia::class, 'IdTipoAnestesiaAplicada', 'IdTipoAnestesia');
    }

    public function destinoPaciente()
    {
        return $this->belongsTo(DestinoPaciente::class, 'IdDestinoPaciente', 'IdDestinoPaciente')->withDefault();
    }

    public function servicioDestino()
    {
        return $this->belongsTo(Servicio::class, 'IdServicioDestino', 'IdServicio')->withDefault();
    }
    public function anestesiologoDiagnosticos()
    {
        return $this->hasMany(AnestesiologoDiagnostico::class, 'IdReporteAnestesiologo', 'IdReporteAnestesiologo');
    }
 

    public function diagnosticos()
    {
        return $this->belongsToMany(CatalogoDiagnostico::class, AnestesiologoDiagnostico::class, 'IdReporteAnestesiologo', 'IdDiagnostico', 'IdReporteAnestesiologo', 'IdDiagnostico');
    }
    public function procedimientos()
    {
        return $this->belongsToMany(CatalogoServicio::class, AnestesiologoProcedimiento::class, 'IdReporteAnestesiologo', 'IdProducto', 'IdReporteAnestesiologo', 'IdProducto');
    }
    public function anestesiologoProcedimientos()
    {
        return $this->hasMany(AnestesiologoProcedimiento::class, 'IdReporteAnestesiologo', 'IdReporteAnestesiologo');
    }
    public function profesionales()
    {
        return $this->belongsToMany(VEmpleado::class, AnestesiologoProfesional::class, 'IdReporteAnestesiologo', 'IdEmpleado', 'IdReporteAnestesiologo', 'IdEmpleado');
    }


    public function cirujanos()
    {
        return $this->profesionales()->where('Tipo', AnestesiologoProfesional::TIPO_CIRUJANO);
    }

    // public function anestesiologos()
    // {
    //     return $this->profesionales()->where('Tipo', AnestesiologoProfesional::TIPO_ANESTESIOLOGO);
    // }
    public function anestesiologos()
    {
        return $this->profesionales()
            ->where('Tipo', AnestesiologoProfesional::TIPO_ANESTESIOLOGO)
            ->withPivot('Rol'); // Esto te permitirá acceder al campo 'Rol' en el pivote
    }
    public function enfermeras()
    {
        return $this->profesionales()->where('Tipo', AnestesiologoProfesional::TIPO_ENFERMERA);
    }
    public function tecnicos()
    {
        return $this->profesionales()->where('Tipo', AnestesiologoProfesional::TIPO_TECNICO);
    }
    public function circulante()
    {
        return $this->profesionales()->where('Rol', AnestesiologoProfesional::ROL_CIRCULANTE);
    }
    public function instumentista()
    {
        return $this->profesionales()->where('Rol', AnestesiologoProfesional::ROL_INSTRUMENTISTA);
    }
    public function principal()
    {
        return $this->profesionales()->where('Rol', AnestesiologoProfesional::ROL_PRINCIPAL);
    }
    public function asistente()
    {
        return $this->profesionales()->where('Rol', AnestesiologoProfesional::ROL_ASISTENTE);
    }
    public function AnestesiologoProfesionales()
    {
        return $this->hasMany(AnestesiologoProfesional::class, 'IdReporteAnestesiologo', 'IdReporteAnestesiologo');
    }
    public function notasQuirurgicas()
    {
        return $this->hasMany(NotaQuirurgico::class, 'IdReporteAnestesiologo', 'IdReporteAnestesiologo');
    }




    public function saveData($request)
    {
        // $nota = NotaQuirurgico::where('IdAtencion', $request->IdAtencion)
        //    // ->whereNull('IdReporteAnestesiologo')
        //     ->first();

        // if (!$nota) {
        //     throw new \Exception('Debe registrar primero una Nota Quirúrgica antes de crear el Reporte Anestesiológico.');
        // }
        $this->IdProgramacion = $request->IdProgramacion;
        $this->InicioAnestesia = $request->InicioAnestesia;
        $this->FinAnestesia = $request->FinAnestesia;
        $this->InicioCirugia = $request->InicioCirugia;
        $this->FinCirugia = $request->FinCirugia;
        $this->UltimoAnestEnSala = $request->UltimoAnestEnSala;
        $this->IdUltimoAnestesiologo = $request->IdUltimoAnestesiologo;
        $this->IdTipoAnestesiaAplicada = $request->IdTipoAnestesiaAplicada;
        $this->OtraAnestesiaAplicada = $request->OtraAnestesiaAplicada;
        $this->Induccion = $request->Induccion;
        $this->Mantenimiento = $request->Mantenimiento;
        $this->RecuperacionPostAnestesica = $request->RecuperacionPostAnestesica;
        $this->CondicionAbandonarSop = $request->CondicionAbandonarSop;
        $this->Indicaciones = $request->Indicaciones;
        $this->IdDestinoPaciente = $request->IdDestinoPaciente;
        $this->IdServicioDestino = $request->IdServicioDestino;
        $this->OtroDestinoPaciente = $request->OtroDestinoPaciente;
        $this->Grafica = $request->Grafica;
        $this->Balance = $request->Balance;
        $this->TratamientoSOP = $request->TratamientoSOP;
        $this->ComplicacionesSOP = $request->ComplicacionesSOP;
        $this->FechaApertura = now();
        $this->Estado = 0;
        $this->save();

        $idreporteanastesiologo = $this->IdReporteAnestesiologo;
        NotaQuirurgico::whereNull('IdReporteAnestesiologo')
            ->update(['IdReporteAnestesiologo' => $idreporteanastesiologo]);
        $this->saveDiagnosticos($request->Diagnosticos);
        $this->saveProcedimientos($request->Procedimientos);
        $this->saveCirujanosAnestesiologosEnfermerasTecnicos($request->Cirujanos, $request->Anestesiologos, $request->Enfermeras, $request->Tecnicos, $request->Circulante, $request->Instumentista, $request->Principal, $request->Asistente);

        // dd('reporteAnestesiologo', $this->toArray());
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

        $this->Procedimientos()->sync($detalles);
    }
    public function saveCirujanosAnestesiologosEnfermerasTecnicos($dataCirujanos, $dataAnestesiologos, $dataEnfermeras, $dataTecnicos, $dataCirculante, $dataInstrumentista)
    {
        // Initialize an empty array to hold all professionals
        $data = [];

        // Define professional types in an associative array to avoid redundancy
        $professionalTypes = [
            AnestesiologoProfesional::TIPO_CIRUJANO => $dataCirujanos,
            AnestesiologoProfesional::TIPO_ANESTESIOLOGO => $dataAnestesiologos,
            AnestesiologoProfesional::TIPO_ENFERMERA => $dataEnfermeras,
            AnestesiologoProfesional::TIPO_TECNICO => $dataTecnicos,
            // AnestesiologoProfesional::ROL_CIRCULANTE => $dataCirculante,
            // AnestesiologoProfesional::ROL_INSTRUMENTISTA => $dataInstrumentista,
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
        $detalles = collect($data)->mapWithKeys(function ($row) use ($tipo) {
            return [
                $row['IdEmpleado'] => [
                    'Tipo' => $tipo,
                    'Rol' => $row['Rol']
                ]
            ];
        })->toArray();
        $this->Profesionales()->sync($detalles);
    }







    public function calcReport($IdProgramacion)
    {

        $programacion = Programacion::find($IdProgramacion);


        $diagnosticos = collect([]);

        foreach ($programacion->programacionDiagnosticos as $item) {
            $diagnosticos->push(new ReporteAcDiagnostico([
                'IdDiagnostico' => $item->IdDiagnostico,
                'Contexto' => 'pre-sop',
            ]));
            $diagnosticos->push(new ReporteAcDiagnostico([
                'IdDiagnostico' => $item->IdDiagnostico,
                'Contexto' => 'post-sop',
            ]));
        }

        $cirugias = collect([]);

        foreach ($programacion->programacionProcedimientos as $item) {
            $cirugias->push(new ReporteAcCirugia([
                'IdProducto' => $item->IdProducto,
                'IdDiagnostico' => $item->IdDiagnostico,
                'Tipo' => $item->Tipo,
                'Contexto' => 'propuesta',
            ]));
            $cirugias->push(new ReporteAcCirugia([
                'IdProducto' => $item->IdProducto,
                'IdDiagnostico' => $item->IdDiagnostico,
                'Tipo' => $item->Tipo,
                'Contexto' => 'realizada',
            ]));
        }

        $this->IdTipoAnestesiaAplicada = $programacion->IdTipoAnestesia;

        $this->setRelation('ReporteDiagnosticos', $diagnosticos);
        $this->setRelation('ReporteCirugias', $cirugias);
        return $this;
    }
}
