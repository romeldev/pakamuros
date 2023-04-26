<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;

class Evolucion extends ModelBase {

    use \Awobaz\Compoships\Compoships;

    protected $table = 'enf_evoluciones';

    protected $primaryKey = 'IdEvolucion';

    public $timestamps = false;

    protected $fillable = [
        'IdAtencion',
        'IdEmpleado',
        'IdServicio',
        'SecuenciaEstancia',
        'Fecha',
        'Subjetivo',
        'Objetivo',
        'Evaluacion',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdEmpleado' => 'integer',
        'IdServicio' => 'integer',
        'SecuenciaEstancia' => 'integer',
        'Fecha' => 'datetime',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'IdEmpleado', 'IdEmpleado');
    }

    public function evolucionDiagnosticos()
    {
        return $this->hasMany(EvolucionDiagnostico::class, 'IdEvolucion', 'IdEvolucion');
    }

    public function evolucionResultados()
    {
        return $this->hasMany(EvolucionResultado::class, 'IdEvolucion', 'IdEvolucion');
    }

    public function evolucionIntervenciones()
    {
        return $this->hasMany(EvolucionIntervencion::class, 'IdEvolucion', 'IdEvolucion');
    }

    public function estancia()
    {
        return $this->belongsTo(Estancia::class, 'IdAtencion', 'IdAtencion',
            [ 'IdAtencion', 'Secuencia' ],
            [ 'IdAtencion', 'SecuenciaEstancia' ],
        );
    }

    public function diagnosticos()
    {
        return $this->belongsToMany(NandaDiagnostico::class, 'enf_evoluciones_diagnosticos', 'IdEvolucion', 'IdDiagnostico')
            // ->using(EvolucionDiagnostico::class)
            // ->withPivot(['IdEvolucionDiagnostico', 'Tipo']);
            // ->withPivot(['IdEvolucionDiagnostico', 'Tipo', 'Estado']);
            ;
    }

    public function resultados()
    {
        return $this->belongsToMany(NocResultado::class, 'enf_evoluciones_resultados', 'IdEvolucion', 'IdResultado');
    }

    public function intervenciones()
    {
        return $this->belongsToMany(NicIntervencion::class, 'enf_evoluciones_intervenciones', 'IdEvolucion', 'IdIntervencion');
    }

    public function saveData($request)
    {
        if(!$this->IdEvolucion){
            $this->IdAtencion = $request->IdAtencion;
            $this->Fecha = $request->Fecha;
            $this->IdEmpleado = $request->IdEmpleado;
            $this->SecuenciaEstancia = $request->SecuenciaEstancia;
        }

        $this->Subjetivo = $request->Subjetivo;
        $this->Objetivo = $request->Objetivo;
        $this->Evaluacion = $request->Evaluacion;
        $this->save();
        // dd('evolucion', $this->toArray());
        
        $this->diagnosticos()->sync(collect($request->Diagnosticos)->pluck('IdDiagnostico'));
        $this->resultados()->sync(collect($request->Resultados)->pluck('IdResultado'));
        $this->intervenciones()->sync(collect($request->Intervenciones)->pluck('IdIntervencion'));

        return $this;
    }

    public function saveDiagnosticos($data)
    {
        $atencionDiagnosticos = $data;

        //Obtener el arreglo de Ids de diagnósticos para utilizar en la función sync
        $idsDiagnosticos = collect($atencionDiagnosticos)->pluck('IdDiagnostico');


        //Obtener la relación many-to-many para el IdEvolucion correspondiente
        $diagnosticosEvolucion = $this->diagnosticos();

        $detalles = $idsDiagnosticos->mapWithKeys(function ($id) use ($atencionDiagnosticos) {
            $atencionDiagnostico = collect($atencionDiagnosticos)->firstWhere('IdDiagnostico', $id);
            return [
                $id => ['Tipo' => 'presuntivo']
            ];
        });

        $x = $diagnosticosEvolucion->sync($detalles->toArray());
        dd($x);


        //Sincronizar los diagnósticos de la relación con el array recibido
        $diagnosticosEvolucion->sync($idsDiagnosticos->mapWithKeys(function ($id) use ($atencionDiagnosticos) {
            $atencionDiagnostico = collect($atencionDiagnosticos)->firstWhere('IdDiagnostico', $id);
            return [
                $id => ['Tipo' => 'presuntivo']
            ];
        })->toArray());


        dd($diagnosticosEvolucion);

    }
}

