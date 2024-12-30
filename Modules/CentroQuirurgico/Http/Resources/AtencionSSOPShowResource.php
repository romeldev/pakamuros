<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use App\Http\Resources\CBasicSeguroSisResource;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\CentroQuirurgico\Models\RQConfigLab;
use Modules\Laboratorio\Models\v1\Examen;

class AtencionSSOPShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        // dd($this->Paciente->DocIdentidad->Descripcion);
        return [
            // ATENCION
            'IdAtencion'                => $this->IdAtencion,
            'IdCuenta'                  => $this->IdCuenta,
            'IdPaciente'                => $this->IdPaciente,
            'IdServicioIngreso'         => $this->IdServicioIngreso,
            'IdEspecialidadIngreso'     => $this->ServicioIngreso->Especialidad->IdEspecialidad,
            'IdEspecialidadActual'      => $this->EstanciaActual->IdServicio,
            'CuentaInfo'                => $this->InfoText,
            'CuentaColor'               => $this->Cuenta->Estado->Color,
            'IdSiaSis'                  => $this->DatosAdicionales->IdSiaSis,
            'IdTipoFinanciamiento'      => $this->IdTipoFinanciamiento,
            //PACIENTE
            'NroHistoriaClinica'        => $this->Paciente->NroHistoriaClinica,
            'ApellidosNombres'          => $this->Paciente->ApellidosNombres,
            'TipoDocumento'             => $this->Paciente->DocIdentidad->Descripcion,
            'NroDocumento'              => $this->Paciente->NroDocumento,
            'DireccionDomicilio'        => $this->Paciente->DireccionDomicilio,
            'IdTipoEdad'                => $this->Paciente->IdTipoEdad,
            'Edad'                      => $this->Paciente->Edad,
            'EdadText'                  => $this->Paciente->EdadText,
            //SIS
            'TipoSIS'                   => optional($this->DatosAdicionales->SeguroSis)->descTipoSeguro,
            'SIS'                       => optional($this->DatosAdicionales->SeguroSis)->SisText,
            'IdSiaSis'                  => optional($this->DatosAdicionales->SeguroSis)->idNumReg,
            //Lab
            'Hemoglobina'               => $this->Paciente->ultimoResultadoLab('85018'),
            'GrupoSanguineo'            => $this->Paciente->ultimoResultadoLab('86900'),
            'FactorRH'                  => $this->Paciente->ultimoResultadoLab('86901'),
            // 'SeguroSis'                 => new CBasicSeguroSisResource($this->DatosAdicionales->SeguroSis),

        ];
    }

    private function laboratorio()
    {

        $values = array();
        $configsLab = collect([
            ['Parametro' => 'Hemoglobina', 'Codigo' => []],
            ['Parametro' => 'GrupoSanguineo', 'Codigo' => []],
            ['Parametro' => 'FactorRH', 'Codigo' => []],
        ]);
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
