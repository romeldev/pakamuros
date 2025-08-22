<?php

namespace Modules\General\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\General\Http\Requests\TareaProgramadaRequest;
use Modules\General\Http\Resources\TareaProgramadaResource;
use Modules\General\Http\Resources\TareaProgramadaShowResource;
use Modules\General\Models\TareaProgramada;
use Nwidart\Modules\Facades\Module;

class TareaProgramadaController extends Controller
{
    private $exclude = ['.', '..', 'AppCommand.php'];
    private $path = "App\Console\Commands\\";

    public function index(Request $request){
        return TareaProgramadaResource::collection(TareaProgramada::paginate());
    }

    public function store(TareaProgramadaRequest $request)
    {
        try {
            $task = TareaProgramada::create([
                'Class' => $request->Class,
                'DiaEjecucion' => $request->DiaEjecucion,
                'TiempoEjecucion' => Carbon::parse($request->TiempoEjecucion)->format('H:i:s'),
                'IdEmpleado' => $request->IdEmpleado,
            ]);

            return response()->json(TareaProgramadaResource::make($task));
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(TareaProgramada $tareaProgramada)
    {
        return response()->json(TareaProgramadaShowResource::make($tareaProgramada));
    }

    public function update(TareaProgramadaRequest $request, TareaProgramada $tareaProgramada)
    {
        try {
            $tareaProgramada->update([
                'Class' => $request->Class,
                'DiaEjecucion' => $request->DiaEjecucion,
                'TiempoEjecucion' => Carbon::parse($request->TiempoEjecucion)->format('H:i:s'),
                'IdEmpleado' => $request->IdEmpleado,
            ]);

            return response()->json(TareaProgramadaResource::make($tareaProgramada));
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(TareaProgramada $tareaProgramada)
    {
        try {
            $tareaProgramada->delete();

            return response()->json('Ok');
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function listsCommand()
    {
        $root = scandir(app_path('Console/Commands'));
        $modules = Module::getByStatus(1);
        foreach ($modules as $key => $module) {
            $base_path = module_path($module->getName(), 'Console/Commands');
            if (!is_dir($base_path)) continue;
            $root = array_merge($root, scandir($base_path));
        }
        return collect(array_diff($root, $this->exclude))->map(function ($fileCommand) {
            $name = explode('.', $fileCommand)[0];
            return [
                'name' => $name,
                'Class' => "{$this->path}{$name}"
            ];
        });
    }
}
