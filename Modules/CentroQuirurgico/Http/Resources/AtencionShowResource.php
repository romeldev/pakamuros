<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\SIGH\Models\Maestra\TipoServicio;
use Modules\CentroQuirurgico\Models\RQConfigLab;
use Modules\Emergencia\Http\Resources\EstanciaResource;

use Modules\Laboratorio\Models\v1\Examen;

class AtencionShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $emerHosp = $this->EmerHosp ? ($this->IdTipoServicio == TipoServicio::EMERGENCIA ? $this->EmerHosp->AtencionH : $this->EmerHosp->AtencionE) : null;
        return [
            // ATENCION
            'IdAtencion'                => $this->IdAtencion,
            'IdCuenta'                  => $this->IdCuenta,
            'IdPaciente'                => $this->IdPaciente,
            'IdEspecialidadIngreso'     => $this->ServicioIngreso->Especialidad->IdEspecialidad,
            'IdEspecialidadActual'      => $this->EstanciaActual->IdServicio,
            'CuentaInfo'                => $this->InfoText,
            'CuentaColor'               => $this->Cuenta->Estado->Color,
            'Antecedentes'              => $this->antecedentes(),
            'EF'                        => $this->examenFisico(),
            'Laboratorio'               => $this->laboratorio(),
            'EmerHosp' => $emerHosp ? [
                'Atencion' => $emerHosp->only(['IdAtencion','IdPaciente','FechaHoraIngreso','FechaHoraEgreso']),
                'Estancias' => EstanciaResource::collection($emerHosp->Estancias->sortByDesc('Secuencia')),
                //'Evoluciones' => EvolucionInfoResource::collection($emerHosp->Evoluciones)->sortByDesc('IdEvolucion')->values()->toArray(),
            ] : null
        ];
    }

    private function antecedentes()
    {
        return [
            'Quirurgicos' => $this->Paciente->DatosAdicionales->antecedQuirurgico,
            'Patologicos' => $this->Paciente->DatosAdicionales->antecedPatologico,
            'Obstetricos' => $this->Paciente->DatosAdicionales->antecedObstetrico,
            'Alergicos' => $this->Paciente->DatosAdicionales->antecedAlergico,
            'Familiares' => $this->Paciente->DatosAdicionales->antecedFamiliar,
            'Otros' => $this->Paciente->DatosAdicionales->antecedentes,
        ];
    }

    private function examenFisico()
    {
        $examenFisico = $this->AtencionCe->CitaExamenClinicoJson;
        return [
            'General' => $examenFisico->General ?? null,
            'Cardiovascular' => $examenFisico->Cardiovascular ?? null,
            'Neurologico' => $examenFisico->Neurologico ?? null,
            'Locomotor' => $examenFisico->Locomotor ?? null,
            'Respiratorio' => $examenFisico->Respiratorio ?? null,
            'Abdomen' => $examenFisico->Abdomen ?? null,
            'Genitourinario' => $examenFisico->Genitourinario ?? null,
            'Otros' => $examenFisico->Otros ?? null,
        ];
    }

    private function laboratorio()
    {

        $values = array();
        $configsLab = RQConfigLab::all();
        $codigos = $configsLab->pluck('Codigo')->toArray();
        $codigos = array_reduce($codigos, 'array_merge', array());
        $closure = function ($query) use ($codigos) {
            $query->whereHas('Plantilla', function ($query) use ($codigos) {
                $query->whereIn('CodigoInterno', $codigos);
            });
        };
        $examenes = Examen::query()
            ->whereHas('Orden', function ($query) {
                $query->where('IdPaciente', $this->IdPaciente);
            })
            ->whereHas('Pruebas', $closure)
            ->with(['Pruebas' => $closure])
            ->orderBy('FechaCreacion', 'desc')
            ->get();
        $pruebas = $examenes->pluck('Pruebas')->flatten();
        foreach ($configsLab as $config) {
            $values[$config->Parametro] = ['Resultado' => null, 'FechaCreacion' => null];
            $temps = $pruebas->filter(function ($item) use ($config) {
                return  in_array(trim($item->Plantilla->CodigoInterno), $config->Codigo);
            });
            if ($temps->count() == 0) continue;
            $values[$config->Parametro] = [
                'Resultado' => $temps->first()->Resultado,
                'FechaCreacion' => $temps->first()->FechaCreacion->format('d-m-Y H:i'),
            ];
        }
        return $values;
    }
}
