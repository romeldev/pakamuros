<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Laboratorio\Models\v1\Orden;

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
        $data = collect([
            ['codigo' => ['85018'], 'text' => 'Hemoglobina'],
            ['codigo' => ['85014'], 'text' => 'Hematocrito'],
            ['codigo' => ['85590'], 'text' => 'Plaquetas'],
            ['codigo' => ['86900'], 'text' => 'GrupoSanguineo'],
            ['codigo' => ['86901'], 'text' => 'FactorRH'],
            ['codigo' => ['85610'], 'text' => 'TiempoProtrombina'],
            ['codigo' => ['85730'], 'text' => 'TiempoTromboplastina'],
            ['codigo' => [], 'text' => 'INR'],
            ['codigo' => ['82947'], 'text' => 'Glucosa'],
            ['codigo' => ['84520'], 'text' => 'Urea'],
            ['codigo' => ['82565'], 'text' => 'Creatinina'],
            ['codigo' => ['84300'], 'text' => 'Sodio'],
            ['codigo' => ['84133'], 'text' => 'Potasio'],
            ['codigo' => [], 'text' => 'Cloro'],
            ['codigo' => ['86703', '87389'], 'text' => 'VIH'],
            ['codigo' => ['86706', '87340'], 'text' => 'HepatitisB'],
            ['codigo' => ['86593'], 'text' => 'Sifilis'],
            ['codigo' => [], 'text' => 'Otros'],
        ]);
        $codigos = $data->pluck('codigo')->flatten();
        $condition = function ($query) use ($codigos) {
            $query->whereHas('Plantilla', function ($query) use ($codigos) {
                $query->whereIn('codigo', $codigos);
            });
        };
        $ordenes = Orden::where('id_atencion', $this->IdAtencion)
            ->whereHas('Examenes', $condition)
            ->with(['Examenes' => $condition])
            ->get();

        $values = [];
        foreach ($ordenes as $orden) {
            foreach ($orden->Examenes as $examen) {
                $config = $data->filter(function ($item) use ($examen) {
                    return in_array($examen->Plantilla->codigo, $item['codigo']);
                })->first();
                if (!$config)  continue;
                foreach ($examen->Pruebas as $prueba) {
                    $values[$config['text']] = $prueba->Resultado;
                    continue;
                }
            }
        }
        return $values;
    }
}
