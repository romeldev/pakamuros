<?php

namespace Modules\General\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\General\Http\Requests\TareaProgramadaRequest;
use Modules\General\Models\TareaProgramada;

class TareaProgramadaController extends Controller
{
    private $exclude = ['.', '..', 'TenantCommand.php'];
    private $path = "App\Console\Commands\\";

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

    public function store(TareaProgramadaRequest $request)
    {
        try {
            $task = TareaProgramada::create([
                'Class' => $request->Class,
                'TiempoEjecucion' => Carbon::parse($request->TiempoEjecucion)->format('H:i:s'),
            ]);

            return [
                'success' => true,
                'message' => 'Se registró la tarea con éxito.'
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
}
