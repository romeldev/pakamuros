<?php

namespace Modules\Emergencia\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Common\Http\Resources\CamaPacienteResource;

class PacienteActualResource extends JsonResource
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
            'IdCama' => $this->IdCama,
            'Codigo' => $this->Codigo,
            'Financiamiento' => $this->atencion->fuenteFinanciamiento->Descripcion,
            'IdServicioPropietario' => $this->IdServicioPropietario,
            'IdServicioActual' => $this->IdServicioUbicacionActual,
            'IdTipo' => $this->IdTipo,
            'IdEstado' => $this->IdEstadoCama,
            'IdPaciente' => $this->IdPaciente,
            'TipoCama' => $this->tipoCama->Descripcion ?? null,
            //nuevos campos 
            'EsAislado' => $this->EsAislado,

            'Estado' => $this->EstadoCama->Descripcion,
            'Paciente' => new CamaPacienteResource($this->Paciente),
            'TiempoEstancia' => $this->calcularTiempoEstanciaDeAtencion(optional($this->atencion)),
            'TiempoEstanciaTotal' => $this->calcularTiempoEstanciaTotal(),

            'ServicioPropietario' => $this->ServicioPropietario->Nombre,
            'ServicioActual' => $this->servicioActual->Nombre,

            'IdEstancia' => $this->IdEstancia,
            'IdAtencion' => $this->IdAtencion,
            'IdCuenta' => $this->Atencion->IdCuenta,
            
        ];
    }

protected function calcularTiempoEstanciaDeAtencion()
{
    // Asegurarnos que existe la estancia y la fecha de ocupación
    if (!$this->estancia || !$this->estancia->FechaHoraOcupacion) {
        return null;
    }

    $start = Carbon::parse($this->estancia->FechaHoraOcupacion);

    // Si tiene fecha de desocupación, usamos esa; si no, ahora
    $end = ($this->estancia->FechaDesocupacion && $this->estancia->HoraDesocupacion)
        ? Carbon::parse($this->estancia->FechaDesocupacion->format('d-m-Y') . ' ' . $this->estancia->HoraDesocupacion)
        : Carbon::now();

    $totalMinutes = $start->diffInMinutes($end);
    $days = intdiv($totalMinutes, 1440);
    $hours = intdiv($totalMinutes % 1440, 60);
    $minutes = $totalMinutes % 60;

    $humanParts = [];
    if ($days > 0) $humanParts[] = "{$days}d";
    if ($hours > 0) $humanParts[] = "{$hours}h";
    if ($minutes > 0 || empty($humanParts)) $humanParts[] = "{$minutes}m";

    return [
        'Dias' => $days,
        'Horas' => $hours,
        'Minutos' => $minutes,
        'TotalHoras' => round($totalMinutes / 60, 2),
        'HoraReal' => implode(' ', $humanParts),
    ];
}

    protected function calcularTiempoEstanciaTotal()
    {
        // Usar atención origen si existe, sino la actual
        $atencionBase = $this->atencionOrigen && $this->atencionOrigen->FechaHoraIngreso
            ? $this->atencionOrigen
            : $this->atencion;

        if (!$atencionBase || !$atencionBase->FechaHoraIngreso) {
            return null;
        }

        $start = Carbon::parse($atencionBase->FechaHoraIngreso);
        $end = $atencionBase->FechaHoraEgreso ? Carbon::parse($atencionBase->FechaHoraEgreso) : Carbon::now();

        $totalMinutes = $start->diffInMinutes($end);
        $days = intdiv($totalMinutes, 1440);
        $hours = intdiv($totalMinutes % 1440, 60);
        $minutes = $totalMinutes % 60;

        $humanParts = [];
        if ($days > 0) $humanParts[] = "{$days}d";
        if ($hours > 0) $humanParts[] = "{$hours}h";
        if ($minutes > 0 || empty($humanParts)) $humanParts[] = "{$minutes}m";

        return [
            'Dias' => $days,
            'Horas' => $hours,
            'Minutos' => $minutes,
            'TotalHoras' => round($totalMinutes / 60, 2),
            'HoraReal' => implode(' ', $humanParts),
        ];
    }
}
