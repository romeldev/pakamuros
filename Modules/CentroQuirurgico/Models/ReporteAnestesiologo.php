<?php
namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Servicio;
use Modules\Firma\Traits\Documentable;

class ReporteAnestesiologo extends ModelBase
{
    //use Documentable;
    
    protected $table = 'cqx_reportes_anestesiologo';

    public $primaryKey = 'IdReporteAnestesiologo';
    
    public $timestamps = false;

    public $reportView = 'centroquirurgico::reports.reporte-anestesiologo';

    protected $fillable = [
        'IdProgramacion',
        'InicioAnestesia', //1
        'FinAnestesia',//2
        'InicioCirugia', //3
        'FinCirugia', //4
        'UltimoAnestEnSala', //5
        'IdUltimoAnestesiologo', //6
        'IdTipoAnestesiaAplicada', //7
        'OtraAnestesiaAplicada', //8
        'Induccion', //13
        'Mantenimiento', //14
        'RecuperacionPostAnestesica', //15
        'CondicionAbandonarSop', //16
        'Indicaciones', //17
        'IdDestinoPaciente', //18
         //'NotaAnestesioloho',
        'IdServicioDestino',
        'OtroDestinoPaciente',
        'Grafica',
        'Balance', //9
    ];

    protected $casts = [
        'IdProgramacion' => 'integer',
        'InicioAnestesia' => 'datetime',
        'FinAnestesia' => 'datetime',
        'InicioCirugia' => 'datetime',
        'FinCirugia' => 'datetime',
        'UltimoAnestEnSala' => 'boolean',
        'IdUltimoAnestesiologo' => 'integer',
        'IdTipoAnestesiaAplicada' => 'integer',
        'IdDestinoPaciente' => 'integer',
        'IdServicioDestino' => 'integer',
    ];

    public function programacion()
    {
        return $this->belongsTo(Programacion::class, 'IdProgramacion', 'IdProgramacion');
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



    public function saveData($request)
    {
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
        $this->save();

        $this->saveDiagnosticos($request->Diagnosticos);
        $this->saveProcedimientos($request->Procedimientos);
        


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



    public function calcReport($IdProgramacion)
    {
        
        $programacion = Programacion::find($IdProgramacion);


        $diagnosticos = collect([]);

        foreach($programacion->programacionDiagnosticos as $item) {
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

        foreach($programacion->programacionProcedimientos as $item) {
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
