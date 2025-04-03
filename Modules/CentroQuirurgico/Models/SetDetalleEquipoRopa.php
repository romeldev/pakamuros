<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Evolucion;
use Modules\CentroQuirurgico\Http\Requests\NotaQuirurgicoRequest;
use Modules\CentroQuirurgico\Http\Resources\NotaQuirurgicoResource;
use Modules\Common\Models\Empleado as ModelsEmpleado;

class SetDetalleEquipoRopa extends ModelBase
{

    protected $table = 'cqx_SetDetalleEquipoRopa';

    protected $primaryKey = 'IdSetDetalleEquipoRopa';

    public $timestamps = false;

    protected $fillable = [
        'IdSetEquipoRopa',
        'IdProcedencia',
        'IdInstrumento',
        'Cantidad',
        'Enviado',
    ];

    protected $casts = [
        'IdSetEquipoRopa' => 'integer',
        'IdProcedencia' => 'integer',
        'IdInstrumento' => 'integer',
       
    ];
    public function detalle()
    {
        return $this->belongsTo(SetEquipoRopa::class, 'IdSetEquipoRopa','IdSetEquipoRopa');
    }
    public function instrumentos()
    {
        return $this->belongsTo(InstrumentosQuirurgicos::class, 'IdInstrumento','IdInstrumento');
    }
    public function procedencias()
    {
        return $this->belongsTo(Procedencia::class, 'IdProcedencia','IdProcedencia');
    }



}
