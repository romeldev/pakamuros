<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;

class CamasDetalleHistorico extends ModelSIGH
{
    protected $table = 'SIGH.dbo.CamasDetalleHistorico'; // Asegúrate de que el nombre de la tabla sea correcto

    protected $connection = 'sigh';
    public $timestamps = true;
    protected $primaryKey = 'IdCamasDetalleHistorico';

    protected $fillable = [
        'IdCamasConOxigeno',
        'IdCamasConVentilador',
        'IdEstanciaHospitalaria',
        'IdCama',
        'ConOxigeno',
        'ConVentilador',
        'EquipoMulti',
        'MonitorFetal',
        'BombaInfusion',
        'IdAtencion',
        'FechaRegistro',
        'IdUsuario',
    ];

    protected $casts = [
        'IdEstanciaHospitalaria' => 'integer',
        'IdCamasConOxigeno' => 'integer',
        'IdCamasConVentilador' => 'integer',
        'IdAtencion' => 'integer',
        'FechaRegistro' => 'datetime',
        'IdCama' => 'integer',
        'ConOxigeno' => 'boolean',
        'ConVentilador' => 'boolean',
        'EquipoMulti' => 'boolean',
        'MonitorFetal' => 'boolean',
        'BombaInfusion' => 'boolean',
    ];

    public function saveData($data)
    {
        $this->IdCamasConOxigeno = $data['IdCamasConOxigeno'] ?? null;
        $this->IdCamasConVentilador = $data['IdCamasConVentilador'] ?? null;
        $this->IdEstanciaHospitalaria = $data['IdEstanciaHospitalaria'] ?? $data['IdEstancia'] ?? null;
        $this->IdCama = $data['IdCama'];
        $this->ConOxigeno = $data['ConOxigeno'] ?? null;
        $this->ConVentilador = $data['ConVentilador'] ?? null;
        $this->EquipoMulti = $data['EquipoMulti'] ?? null;
        $this->MonitorFetal = $data['MonitorFetal'] ?? null;
        $this->BombaInfusion = $data['BombaInfusion'] ?? null;
        $this->IdAtencion = $data['IdAtencion'] ?? $data['IdAtencion'] ?? null;
        $this->FechaRegistro = now();
        $this->IdUsuario = auth()->id();
        
        $this->save();

        return $this;
    }
}
