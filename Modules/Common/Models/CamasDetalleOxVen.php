<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;

class CamasDetalleOxVen extends ModelSIGH
{
    protected $table = 'SIGH.dbo.CamasDetalleOxVen'; // Asegúrate de que el nombre de la tabla sea correcto

    protected $connection = 'sigh';
    public $timestamps = true;
    protected $primaryKey = 'IdCamasDetalleOxVen';

    protected $fillable = [
        'IdCamasConOxigeno',
        'IdCamasConVentilador',
        'IdEstanciaHospitalaria',
        'IdCama',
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
    ];

    public function saveData($data)
    {
        $this->IdCamasConOxigeno = $data['IdCamasConOxigeno'] ?? null;
        $this->IdCamasConVentilador = $data['IdCamasConVentilador'] ?? null;
        $this->IdEstanciaHospitalaria = $data['IdEstanciaHospitalaria'] ?? $data['IdEstancia'] ?? null;
        $this->IdCama = $data['IdCama'];
        $this->IdAtencion = $data['IdAtencion'] ?? $data['IdAtencion'] ?? null;
        $this->FechaRegistro = now();
        $this->IdUsuario = auth()->id();
        
        $this->save();

        return $this;
    }
}
