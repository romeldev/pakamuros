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
        'Precentacion',
        'Concentracion',
        'FormaFarmaceutica',
        'Activo',
    ];

    protected $casts = [
        'Activo' => 'boolean',
    ];

    public function getDescripcionAttribute()
    {
        $value = $this->Nombre;

        if(trim($this->Concentracion)!=='') $value .= " {$this->Concentracion}";

        if(trim($this->Presentacion)!=='') $value .= " {$this->Presentacion}";

        if(trim($this->FormaFarmaceutica)!=='') $value .= " {$this->FormaFarmaceutica}";
        
        return $value;
    }
}
