<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class Insumo extends ModelSISPRO
{
    protected $table = 'm_insumos';

    protected $primaryKey =  'IdInsumo';

    protected $fillable = [
        'Codigo',
        'Nombre',
        'Presentacion',
        'Concentracion',
        'FormaFarmaceutica',
        'Activo',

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

    public function getCaracteristicasAttribute()
    {
        $value = null;

        $presentacion = trim($this->Presentacion);
        $concentracion = trim($this->Concentracion);
        // $forma = trim($this->FormaFarmaceutica);

        if($presentacion!=='') $value .= " P: {$presentacion}";
        if($concentracion!=='') $value .= " C: {$concentracion}";
        // if($forma!=='') $value .= " F: {$forma}";

        return $value;
    }

    public function getPrAttribute()
    {
        $value = trim($this->FormaFarmaceutica);
        return $value!==''? $value: null;
    }
}
