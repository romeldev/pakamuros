<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Evolucion;
use Modules\CentroQuirurgico\Http\Requests\NotaQuirurgicoRequest;
use Modules\CentroQuirurgico\Http\Resources\NotaQuirurgicoResource;
use Modules\Common\Models\Empleado as ModelsEmpleado;

class SubitemsChecklist extends ModelBase
{

    protected $table = 'cqx_subitems_checklist';

    protected $primaryKey = 'IdSubitems';

    public $timestamps = false;

    protected $fillable = [
        'Nombre',
        'Estado',
        'IdItem',
    ];

    protected $casts = [
        'IdItem'   => 'integer',

       
    ];
    public function items() // Relación de uno a muchos
    {
        return $this->hasMany(ItemChecklist::class, 'IdItem', 'IdItem');
    }
    



}
