<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class Medicamento extends ModelSISPRO
{
    protected $table = 'm_medicamentos';

    protected $primaryKey =  'IdMedicamento';

    protected $fillable = [
        'Codigo',
        'Nombre',
        'Presentacion',
        'Concentracion',
        'FormaFarmaceutica',
        'Activo',

        'Petitorio',
        'Unidad',
        'FechaBaja',
        'FechaActualiza',
        'Actualizado',
    ];

    protected $casts = [
        'Activo' => 'boolean',
        'FechaBaja' => 'datetime',
        'FechaActualiza' => 'datetime',
        'Actualizado' => 'boolean',
    ];

    public function getDescripcionAttribute()
    {
        $value = $this->Nombre;

        if(trim($this->Concentracion)!=='') $value .= " {$this->Concentracion}";

        if(trim($this->Presentacion)!=='') $value .= " {$this->Presentacion}";

        if(trim($this->FormaFarmaceutica)!=='') $value .= " {$this->FormaFarmaceutica}";
        
        return $value;
    }

    public function getConcentracionPresentacionAttribute()
    {
        $value = null;

        $concentracion = trim($this->Concentracion);
        $presentacion = trim($this->Presentacion); 

        if($concentracion!==''){
            $value .= $concentracion;
            if($presentacion!=='') $value .= " x {$presentacion}";
        }

        return $value;
    }
}
