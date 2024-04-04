<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\CentroQuirurgico\Http\Requests\ReporteCirujanoRequest;
use Modules\CentroQuirurgico\Http\Resources\ReporteCirujanoResource;
use Modules\CentroQuirurgico\Models\ReporteCirujano;
use Modules\Firma\Models\Documento;

class ReporteCirujanoController extends Controller
{
    public function index(Request $request)
    {
        $data = ReporteCirujano::query()
            ->with([
                'Atencion.Paciente',
                'Sala',
                'Especialidad',
                'TipoAnestesia',
                'Diagnosticos',
                'Procedimientos',
                'Cirujanos',
                'Anestesiologos',
            ])
            ->orderBy('IdSala')
            ->orderBy('IdReporteCirujano')
            ->paginate($request->itemsPerPage?? 10);

        return ReporteCirujanoResource::collection($data);
    }

    public function store(ReporteCirujanoRequest $request)
    {
        DB::beginTransaction();
        try {
            $reporteCirujano = (new ReporteCirujano())->saveData($request);
            $reporteCirujano->load([
                'ReporteCirujanoDiagnosticos.Diagnostico',
                'ReporteCirujanoProcedimientos.Procedimiento',
                'ReporteCirujanoDrenajes.Drenaje',
            ]);
            // return new ReporteCirujanoResource($reporteCirujano);
            DB::commit();
            return new ReporteCirujanoResource($reporteCirujano);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(ReporteCirujanoRequest $request, ReporteCirujano $reporteCirujano)
    {
        DB::beginTransaction();
        try {
            $reporteCirujano->saveData($request);
            // return new ReporteCirujanoResource($reporteCirujano);
            DB::commit();
            return new ReporteCirujanoResource($reporteCirujano);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(ReporteCirujano $reporteCirujano)
    {
        return new ReporteCirujanoResource($reporteCirujano);
    }

    public function destroy(ReporteCirujano $ReporteCirujano)
    {
        DB::beginTransaction();
        try {
            $deleted = $reporteCirujano->deleteData();
            // return response()->json(['deleted' => $deleted]);
            DB::commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function report(Request $request, ReporteCirujano $reporteCirujano)
    {
        $config = [
            'output' => request()->format?? 'inline',
            'title' => 'ReporteCirujano-'. time(),
            'options' => [
                'margin-top' => '30mm',
            ]
        ];

        return $reporteCirujano->makeDocumento($config);
    }

    public function generate(ReporteCirujano $reporteCirujano)
    {
        DB::connection('doc')->beginTransaction();
        try {
            $doc = $reporteCirujano->saveDocumento(['Titulo' => 'Reporte Cirujano']);
            $data = [
                'IdDocumento' => $doc->IdDocumento,
                'TieneFirmas' => $doc->TieneFirmas,
            ];
            // return response()->json(['data' => $data]);
            DB::connection('doc')->commit();
            return response()->json(['data' => $data]);
        } catch (\Exception $e) {
            DB::connection('doc')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function documento(ReporteCirujano $reporteCirujano)
    {
        $doc = $reporteCirujano->documento;
        $contentB64 = $doc->Original?? $doc->Firmado;
        $contents = base64_decode($contentB64);
        return response($contents)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="reporte-cirujano.pdf"');
    }
}
