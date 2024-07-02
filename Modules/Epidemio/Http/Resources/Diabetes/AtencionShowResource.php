<?php

namespace Modules\Epidemio\Http\Resources\Diabetes;

use App\SIGH\Models\Common\AtencionDiagnostico;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Arr;
use Modules\Epidemio\Models\Diabetes\ConfigComorbilidad;
use Modules\Epidemio\Models\Diabetes\ConfigLab;

class AtencionShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'IdAtencion' => $this->IdAtencion,
            'IdPaciente' => $this->IdPaciente,
            'IdCuenta' => $this->IdCuenta,
            'Paciente' => new PacienteShowResource($this->EpiPaciente),
            'Triaje' => new TriajeCeResource($this->atencionCe),
            //calculados
            'TiempoEnfermedad' => $this->tiempoEnfermedad(),
            'CEPorDiabetes12Meses' => $this->EpiPaciente->cePorDiabetes12Meses->count(),
            'HospPorDiabetes12Meses' => $this->EpiPaciente->hospPorDiabetes12Meses->count(),
            'Laboratorio' => $this->laboratorio(),
            'Comorbilidades' => $this->comorbilidades(),
        ];
    }

    public function tiempoEnfermedad()
    {
        $atencion = $this->EpiPaciente->cuentaDetectoDiabetes;
        if (!$atencion) return [null, null];
        $fecha = $atencion->FechaIngreso;
        $hoy = Carbon::now();
        $interval = $fecha->diff($hoy);
        return [$interval->y, $interval->m];
    }

    public function laboratorio(): array
    {
        $values = [];
        $configsLab = ConfigLab::all();
        $codigos = $configsLab->pluck('Codigo');
        $recetasLab = $this->RecetasServ->where('IdPuntoCarga', 2);
        $recetasLab->load(['OrdenLab.Examenes' => function ($query) use ($codigos) {
            $query->whereHas('Plantilla', function ($query) use ($codigos) {
                $query->whereIn('codigo', $codigos->toArray());
            })->with(['Pruebas', 'Plantilla']);
        }]);

        foreach ($recetasLab as $value) {
            $ordenLab = $value->OrdenLab;
            if (!$ordenLab)  continue;
            foreach ($ordenLab->Examenes as $examen) {
                $config = $configsLab->where('Codigo', $examen->Plantilla->codigo)->first();
                if (!$config)  continue;
                foreach ($examen->Pruebas as $prueba) {
                    $values[$config->Parametro] = $prueba->Resultado;
                    continue;
                }
            }
        }
        return $values;
    }

    public function comorbilidades(): array
    {
        $values = array();
        $configs = ConfigComorbilidad::all();
        $codigos = $configs->pluck('Codigo')->toArray();
        $codigos = array_reduce($codigos, 'array_merge', array());
        $diagnosticos = AtencionDiagnostico::query()
            ->with(['diagnostico'])
            ->whereHas('atencion', function ($query) {
                $query->where('IdPaciente', $this->IdPaciente);
            })
            ->whereHas('diagnostico', function ($query) use ($codigos) {
                $query->whereIn('CodigoCIE10', $codigos);
            })
            ->whereHas('subClasificacionDx', function ($query) use ($codigos) {
                $query->where('Codigo', 'D');
            })
            ->limit(50)
            ->get();
        foreach ($configs as $config) {
            $values[$config->Parametro] = false;
            $temps = $diagnosticos->filter(function ($item) use ($config) {
                return  in_array(trim($item->diagnostico->CodigoCIE10), $config->Codigo);
            });
            if ($temps->count() == 0) continue;
            $values[$config->Parametro] = true;
        }
        return $values;
    }
}
