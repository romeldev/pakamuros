<?php

namespace Modules\Epidemio\Http\Resources\Diabetes;

use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Common\RecetaFarm;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Epidemio\Models\Diabetes\ConfigComorbilidad;
use Modules\Epidemio\Models\Diabetes\ConfigComplicacion;
use Modules\Epidemio\Models\Diabetes\ConfigLab;
use Modules\Epidemio\Models\Diabetes\ConfigTratamiento;
use Modules\Laboratorio\Models\v1\Orden;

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
            'Triaje' => new TriajeCeResource($this->Atencion->AtencionCe),
            //calculados
            'TiempoEnfermedad' => $this->EpiPaciente->TiempoEnfermedad,
            'CEPorDiabetes12Meses' => $this->EpiPaciente->cePorDiabetes12Meses->count(),
            'HospPorDiabetes12Meses' => $this->EpiPaciente->hospPorDiabetes12Meses->count(),
            'Laboratorio' => $this->laboratorio(),
            'Comorbilidades' => $this->comorbilidades(),
            'Complicaciones' => $this->complicaciones(),
            'Tratamientos' => $this->tratamientos(),
            'DatosAdicionales' => [
                'IdMedicoTratante' => $this->Atencion->MedicoIngreso->IdMedico,
                'CmpMedicoTratante' => $this->Atencion->MedicoIngreso->Colegiatura,
            ]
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
        $ordenesLab = Orden::query()
            ->where('IdPaciente', $this->IdPaciente)
            ->whereHas('Examenes', function ($query) use ($codigos) {
                $query->whereHas('Plantilla', function ($query) use ($codigos) {
                    $query->whereIn('codigo', $codigos->toArray());
                });
            })
            ->with(['Examenes' => function ($query) use ($codigos) {
                $query->whereHas('Plantilla', function ($query) use ($codigos) {
                    $query->whereIn('codigo', $codigos->toArray());
                })->with(['Pruebas', 'Plantilla']);
            }])
            ->get();

        foreach ($ordenesLab as $value) {
            foreach ($value->Examenes as $examen) {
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
    // public function laboratorio(): array
    // {
    //     $values = [];
    //     $configsLab = ConfigLab::all();
    //     $codigos = $configsLab->pluck('Codigo');
    //     $recetasLab = $this->Atencion->RecetasServ->where('IdPuntoCarga', 2);
    //     $recetasLab->load(['OrdenLab.Examenes' => function ($query) use ($codigos) {
    //         $query->whereHas('Plantilla', function ($query) use ($codigos) {
    //             $query->whereIn('codigo', $codigos->toArray());
    //         })->with(['Pruebas', 'Plantilla']);
    //     }]);

    //     foreach ($recetasLab as $value) {
    //         $ordenLab = $value->OrdenLab;
    //         if (!$ordenLab)  continue;
    //         foreach ($ordenLab->Examenes as $examen) {
    //             $config = $configsLab->where('Codigo', $examen->Plantilla->codigo)->first();
    //             if (!$config)  continue;
    //             foreach ($examen->Pruebas as $prueba) {
    //                 $values[$config->Parametro] = $prueba->Resultado;
    //                 continue;
    //             }
    //         }
    //     }
    //     return $values;
    // }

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
            ->get();
        foreach ($configs as $config) {
            $values[$config->Parametro] = null;
            $temps = $diagnosticos->filter(function ($item) use ($config) {
                return  in_array(trim($item->diagnostico->CodigoCIE10), $config->Codigo);
            });
            if ($temps->count() == 0) continue;
            $values[$config->Parametro] = 1;
        }
        return $values;
    }

    public function complicaciones(): array
    {
        $values = array();
        $configs = ConfigComplicacion::all();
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
            ->get();
        foreach ($configs as $config) {
            $values[$config->Parametro] = null;
            $temps = $diagnosticos->filter(function ($item) use ($config) {
                return  in_array(trim($item->diagnostico->CodigoCIE10), $config->Codigo);
            });
            if ($temps->count() == 0) continue;
            $values[$config->Parametro] = 1;
        }
        return $values;
    }

    public function tratamientos(): array
    {
        $values = array();
        $configs = ConfigTratamiento::all();
        $codigos = $configs->pluck('Codigo')->toArray();
        $codigos = array_reduce($codigos, 'array_merge', array());
        $recetas = RecetaFarm::query()
            ->with(['detalles.item'])
            ->whereHas('atencion', function ($query) {
                $query->where('IdPaciente', $this->IdPaciente);
            })
            ->whereHas('detalles', function ($query) use ($codigos) {
                $query->whereHas('item', function ($query) use ($codigos) {
                    $query->whereIn('Codigo', $codigos);
                });
            })
            ->get();
        foreach ($configs as $config) {
            $values[$config->Parametro] = null;
            $temps = $recetas->filter(function ($item) use ($config) {
                $exits = $item->detalles->filter(function ($detalle) use ($config) {
                    return in_array(trim($detalle->item->Codigo), $config->Codigo);
                });
                return $exits->count() > 0;
            });
            if ($temps->count() == 0) continue;
            $values[$config->Parametro] = 1;
        }
        return $values;
    }
}
