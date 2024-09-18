<?php

namespace Modules\Laboratorio\Models\v1;

use App\Models\ModelBase;

class OrdenRecogida extends ModelBase
{
   public $timestamps = false;
    protected $table = 'ordenes_recogidas';
    protected $dateFormat = 'd-m-Y H:i:s';

    protected $fillable = [
        'id_orden',
        'tipo_doc',
        'apell_nom',
        'id_empleado',
        'nro_doc',
        'tipo_persona',
        'fecha_creacion',
    ];

    protected $casts = [
        'fecha_creacion' => 'datetime:d-m-Y h:i A'
    ];

    public function orden()
    {
        return $this->belongsTo(Orden::class, 'id_orden');
    }
}
