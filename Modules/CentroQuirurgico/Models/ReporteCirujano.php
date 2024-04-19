<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;
use Modules\CentroQuirurgico\Traits\Reportable;

class ReporteCirujano extends ModelBase
{
    use Reportable;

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
    ];

    protected $casts = [
        'IdProgramacion' => 'integer',
        'IdTipoRecuentoGasa' => 'integer',
        'TieneMuestraQuirurgica' => 'integer',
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

    public function procedimientos()
    {
        return $this->belongsToMany(CatalogoServicio::class, ReporteCirujanoProcedimiento::class, 'IdReporteCirujano', 'IdProducto', 'IdReporteCirujano', 'IdProducto');
    }

    public function drenajes()
    {
        return $this->belongsToMany(TipoDrenaje::class, ReporteCirujanoDrenaje::class, 'IdReporteCirujano', 'IdTipoDrenaje', 'IdReporteCirujano', 'IdTipoDrenaje');
    }

    public function saveData($request)
    {
        $this->IdProgramacion = $request->IdProgramacion;
        $this->HallazgosQuirurgicos = $request->HallazgosQuirurgicos;
        $this->ProcedimientoQuirurgico = $request->ProcedimientoQuirurgico;
        $this->IdTipoRecuentoGasa = $request->IdTipoRecuentoGasa;
        $this->RecuentoGasasObservacion = $request->RecuentoGasasObservacion;
        $this->TieneMuestraQuirurgica = $request->TieneMuestraQuirurgica;
        $this->Observaciones = $request->Observaciones;
        $this->save();
        
        $this->saveDiagnosticos($request->Diagnosticos);
        $this->saveProcedimientos($request->Procedimientos);
        $this->saveDrenajes($request->Drenajes);

        // $this->load([
        //     'ReporteCirujanoDiagnosticos.Diagnostico',
        //     'ReporteCirujanoProcedimientos.Procedimiento',
        //     'ReporteCirujanoDrenajes.Drenaje',
        // ]);
        // dd('reporteCirujano', $this->toArray());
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
        $detalles = collect($data)->mapWithKeys(function ($row){
            return [
                $row['IdTipoDrenaje'] => [
                    'Cantidad' => $row['Cantidad'],
                    'Observacion' => $row['Observacion'],
                ]
            ];
        })->toArray();

        $this->Drenajes()->sync($detalles);
    }
}
