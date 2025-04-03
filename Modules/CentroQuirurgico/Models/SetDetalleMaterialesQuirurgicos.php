<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Evolucion;
use Modules\CentroQuirurgico\Http\Requests\NotaQuirurgicoRequest;
use Modules\CentroQuirurgico\Http\Resources\NotaQuirurgicoResource;
use Modules\Common\Models\Empleado as ModelsEmpleado;

class SetDetalleMaterialesQuirurgicos extends ModelBase
{

    protected $table = 'cqx_SetDetalleMateriales';

    protected $primaryKey = 'IdSetDetalleMateriales';

    public $timestamps = false;

    protected $fillable = [
        'IdSetMateriales',
        'IdInstrumento',
        'Cantidad',
    ];

    protected $casts = [
        'IdSetMateriales' => 'integer',
        'IdInstrumento' => 'integer',
       
    ];
    public function detalle()
    {
        return $this->belongsTo(SetMaterialesQuirurgicos::class, 'IdSetMateriales','IdSetMateriales');
    }
    public function instrumentos()
    {
        return $this->belongsTo(InstrumentosQuirurgicos::class, 'IdInstrumento','IdInstrumento');
    }



}
