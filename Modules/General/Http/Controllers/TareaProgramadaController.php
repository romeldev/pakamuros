<?php

namespace Modules\General\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\General\Http\Requests\TareaProgramadaRequest;
use Modules\General\Http\Resources\TareaProgramadaResource;
use Modules\General\Http\Resources\TareaProgramadaShowResource;
use Modules\General\Models\TareaProgramada;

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
        return collect(array_diff(scandir(app_path('Console/Commands')), $this->exclude))->map(function ($fileCommand) {
            $name = explode('.', $fileCommand)[0];

            return [
                'name' => $name,
                'Class' => "{$this->path}{$name}"
            ];
        });
    }
}
