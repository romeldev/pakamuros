<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Evolucion;
use Modules\CentroQuirurgico\Http\Requests\NotaQuirurgicoRequest;
use Modules\CentroQuirurgico\Http\Resources\NotaQuirurgicoResource;
use Modules\Common\Models\Empleado as ModelsEmpleado;

class SetMaterialesQuirurgicos extends ModelBase
{

    protected $table = 'cqx_SetMateriales';

    protected $primaryKey = 'IdSetMateriales';

    public $timestamps = false;

    protected $fillable = [
        'Nombre',
        'Conteniddo',
        'TotalPiezas',
    ];

    protected $casts = [
       
    ];
    public function detalles() // Relación de uno a muchos
    {
        return $this->hasMany(SetDetalleMaterialesQuirurgicos::class, 'IdSetMateriales', 'IdSetMateriales');
    }



}
