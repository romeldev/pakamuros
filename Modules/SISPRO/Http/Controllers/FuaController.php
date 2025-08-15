<?php

namespace Modules\SISPRO\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Maestra\FuenteFinanciamiento;
use Carbon\Carbon;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Modules\SISPRO\Http\Requests\BuscarFuaPendienteEnvioRequest;
use Modules\SISPRO\Http\Requests\FuaRequest;
use Modules\SISPRO\Http\Resources\BuscarAtencionResource;
use Modules\SISPRO\Http\Resources\PaqueteFuaResource;
use Modules\SISPRO\Http\Resources\FuaResource;
use Modules\SISPRO\Http\Resources\FuaShowResource;
use Modules\SISPRO\Models\CatalogoManual;
use Modules\SISPRO\Models\Fua;
use Modules\SISPRO\Models\Maestra\EstadoFua;
use Modules\SISPRO\Models\Maestra\TipoAtencion;

class FuaController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            // 'IdTipoServicio' => 'required|integer',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);


        $manual = $request->FormatoManual==1;

        $data = Fua::query()
        ->with([
            'Digitador',
            'Servicio',
            'Estado',
            'Atenciones',
            'FuaResponsable.Empleado',
            'Auditor',
        ])
        ->when($request->Estado, function($query, $value){
            $query->whereIn('IdEstado', $value);
        })
        ->when($request->EstadoEnvio, function($query, $value){
            $query->where('EstadoEnvio', $value);
        })
        ->whereIn('IdTipoAtencion', [TipoAtencion::AMBULATORIA, TipoAtencion::REFERENCIA, TipoAtencion::EMERGENCIA,TipoAtencion::SIN_TIPO]) // TODO: solo consulta externa de momento

        ->where('Manual', $manual)
        // ->when($request->FormatoManual=='1', function($query, $value){
        //     $query->where('Manual', $value);
        // })
        ->when($request->FechaInicio, function($query){
            $query->whereDate('FechaAtencion', '>=', request()->FechaInicio);
        })
        ->when($request->FechaFin, function($query){
            $query->whereDate('FechaAtencion', '<=', request()->FechaFin);
        })
        ->when($request->BuscarPor=='IdFua' && $request->BuscarTexto, function($query){
            $query->where('IdFua', request()->BuscarTexto);
        })
        ->when($request->BuscarPor=='NroCuenta' && $request->BuscarTexto, function($query){
            $query->whereHas('Atenciones', function($query){
                $query->where('IdCuentaAtencion', request()->BuscarTexto);
            });
        })
        ->when($request->BuscarPor=='NroDocumento' && $request->BuscarTexto, function($query){
            $query->where('NumeroDocumento', request()->BuscarTexto);
        })
        ->when($request->BuscarPor=='Correlativo' && $request->BuscarTexto, function($query){
            $query->where('Correlativo', request()->BuscarTexto);
        })
        ->when($request->BuscarPor=='Asegurado' && $request->BuscarTexto, function($query){
            $ApellidosNombres = str_replace(" ", "", request()->BuscarTexto);
            return $query->whereRaw("CONCAT(ApellidoPaterno, ApellidoMaterno, PrimerNombre) like '%$ApellidosNombres%'");
        })
        ->when($request->BuscarPor=='NroHistoria' && $request->BuscarTexto, function($query){
            $query->whereHas('Atenciones.Paciente', function($query){
                $query->where('NroHistoriaClinica', request()->BuscarTexto);
            });
        })
        ->when($request->IdServicio, function($query){
            $query->whereHas('Servicio', function($query){
                $query->where('IdServicio', request()->IdServicio);
            });

        })
        ->when($request->IdDigitador, function($query){
                $query->where('IdDigitador', request()->IdDigitador);
        })
        ->orderBy('FechaAtencion', 'desc')
        ->paginate($request->itemsPerPage?? 10)
        ;

        return FuaResource::collection($data);
    }

    public function store(FuaRequest $request)
    {
        DB::connection('sispro')->beginTransaction();
        try {
            $fua = (new Fua())->saveData($request);
            // return new FuaResource($fua);
            $a = Auditoria::Agregar( auth()->id(), Auditoria::AGREGAR, $fua->IdFua, $fua->getTable(), deviceName(), '' );
            DB::connection('sispro')->commit();
            return new FuaResource($fua);
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    // public function update(FuaRequest $request, Fua $fua)
    public function update(FuaRequest $request, Fua $fua)
    {
        DB::connection('sispro')->beginTransaction();
        try {
            $fua->saveData($request);
            $a = Auditoria::Agregar( auth()->id(), Auditoria::MODIFICAR, $fua->IdFua, $fua->getTable(), deviceName(), '' );
            // return new FuaResource($fua);
            DB::connection('sispro')->commit();
            return new FuaResource($fua);
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(Fua $fua )
    {
        $fua->load([
            'FuaMedicamentos.Producto',
            'FuaInsumos.Producto',
            'FuaProcedimientos.Producto',
            'FuaDiagnosticos.Diagnostico',
            'FuaSmis.Preventivo',
            'FuaObservaciones.Usuario',
            'OrdenProcedimiento',
        ]);

        // dd($fua->FuaProcedimientos->toArray());
        return new FuaShowResource($fua);
    }

    public function destroy(Fua $fua)
    {
        // return response()->json(['data' => true]);
        DB::connection('sispro')->beginTransaction();
        try {
            $deleted = $fua->deleteData();
            // return response()->json(['data' => $deleted]);
            $a = Auditoria::Agregar( auth()->id(), Auditoria::ELIMINAR, $fua->IdFua, $fua->getTable(), deviceName(), '' );
            DB::connection('sispro')->commit();
            return response()->json(['data' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function report(Fua $fua)
    {
        $path = $fua->generateExcel();

        $path = $fua->fileExcel();
        // Obtener el nombre del archivo
        $filename = basename($path);

        // Obtener el tipo MIME del archivo
        $mimetype = mime_content_type($path);

         // Devolver el archivo como respuesta HTTP al navegador
        return response()->file($path, [
            'Content-Type' => $mimetype,
            'Content-Disposition' => 'inline; filename="' . $filename . '"'
        ]);
    }

    public function pdf(Fua $fua)
    {
        $esManual = $fua->Manual?? false;

        $catalogoManual = new CatalogoManual();

        $fua->load('FuaSmis.Preventivo');
        $fua->load('FuaServiciosAdicionales');

        $view = view('sispro::fua.index', compact('fua', 'esManual', 'catalogoManual'))->render();

        if(request()->format=='html'){
            return $view;
        }

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '5mm');
        $pdf->setOption('margin-left', '5mm');
        $pdf->setOption('margin-right', '5mm');
        $pdf->setOption('margin-bottom', '0');
        // $pdf->setOption('margin-bottom', '30mm');
        // $pdf->setOption('footer-html', view('sispro::fua.footer')->render());
        $pdf->loadHTML($view);
        return $pdf->inline("FUA-{$fua->NroFua}.pdf");
    }

    public function buscarAtenciones(Request $request)
    {
        $validator = Validator::make($request->all(), [
            // 'IdTipoServicio' => 'required|integer',
        ]);

        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $data = Atencion::with([
            'ServicioIngreso',
            'Paciente',
            'Fua',
        ])
        ->where('IdFuenteFinanciamiento', FuenteFinanciamiento::SIS)
        ->when($request->IdCuenta, function($q) use($request) {
            return $q->where('IdCuentaAtencion', $request->IdCuenta);
        })
        ->when($request->IdServicio, function($q) use($request) {
            return $q->where('IdServicioIngreso', $request->IdServicio);
        })
        ->when($request->FechaAtencion, function($q) use($request) {
            return $q->whereDate('FechaIngreso', $request->FechaAtencion);
        })
        ->whereNotNull('FechaEgreso')
        ->orderBy('FechaIngreso', 'desc')
        ->orderBy('HoraIngreso', 'desc')
        ->paginate($request->itemsPerPage?? 10)
        ;

        return BuscarAtencionResource::collection($data);
    }

    public function buildData(Request $request)
    {

        //dd($request->IdAtenciones[0]);
        $fua = new Fua([
            'IdAtencion' => $request->IdAtenciones[0],
            'IdResponsableFinal' => $request->IdResponsableFinal,
        ]);
        $fua->build();



        return new FuaShowResource($fua);
    }

    public function listadoPendientesEnvio(BuscarFuaPendienteEnvioRequest $request)
    {
        $desde = Carbon::create($request->FechaInicio)->format('Y-m-d H:i:s');
        $hasta = Carbon::create($request->FechaFin)->format('Y-m-d H:i:s');

        $data = Fua::with(['Estado'])
        ->whereRaw("FechaAtencion >= {ts'$desde'}")
        ->whereRaw("FechaAtencion <= {ts'$hasta'}")
        ->where('IdEstado', EstadoFua::CERRADO)
        ->get()
        ;
        return PaqueteFuaResource::collection($data);
    }

    public function sync(Request $request, Fua $fua)
    {
        // Estados permitidos: 1 (Activo), 5 (Pendiente), 6 (Revisión)
        $estadosPermitidos = [1, 5, 6];
        
        // Verificar si el FUA está en un estado permitido
        if (!in_array($fua->IdEstado, $estadosPermitidos)) {
            $estadoDesc = $fua->estado->Descripcion ?? 'Desconocido';
            return response()->json([
                'error' => "El FUA está en estado: '$estadoDesc'. NO se permite sincronizar."
            ], 422);
        }

        DB::connection('sispro')->beginTransaction();
        try {
            if($request->Context=='diagnosticos') {
                $data = $fua->syncDiagnosticos();
            }
            elseif($request->Context=='farmacia') {
                $data = $fua->syncMedicamentosInsumos();
            }
            elseif($request->Context=='procedimientos') {
                $data = $fua->syncProcedimientos();
            }
            else {
                throw new \Exception("Contexto no válido");
            }
            
            DB::connection('sispro')->commit();
            return response()->json(['success' => $data]);
        } catch (\Exception $e) {
            DB::connection('sispro')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
