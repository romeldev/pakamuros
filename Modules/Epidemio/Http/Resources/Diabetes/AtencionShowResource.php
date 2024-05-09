<?php

namespace Modules\Epidemio\Http\Resources\Diabetes;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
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
        // $ordenes = \Modules\Laboratorio\Models\v1\Orden::whereHas('Examenes', function ($query) {
        //     $query->whereHas('Plantilla', function ($query) {
        //         $query->whereIn('codigo', ['82947', '83036', '82043', '84180', '83721', '82465', '84478', '83718', '82565']);
        //     });
        // })
        // ->whereNotNull('IdReceta')
        // ->take(10)
        // ->orderBy('FechaCreacion', 'desc')
        // ->get();
        // dd($ordenes->toArray());
        $recetasLab = $this->RecetasServ->where('IdPuntoCarga', 2);
        // $recetasLab->load('OrdenLab.Examenes.Pruebas');
        $recetasLab->load(['OrdenLab.Examenes' => function ($query) use ($codigos) {
            $query->whereHas('Plantilla', function ($query) use ($codigos) {
                $query->whereIn('codigo', $codigos->toArray());
            })->with(['Pruebas', 'Plantilla']);
        }]);
        // dd($recetasLab->toArray());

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
}
