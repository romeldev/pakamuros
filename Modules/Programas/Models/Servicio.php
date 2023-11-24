<?php

namespace Modules\Programas\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Servicio as ServicioHos;

class Servicio extends ModelBase {

    protected $table = 'pro_servicios';

    protected $primaryKey = null;

    public $timestamps = false;

    public $incrementing = false;

    protected $fillable = [
        'IdServicio',
        'IdPrograma',
    ];

    protected $casts = [
        'IdServicio' => 'integer',
        'IdPrograma' => 'integer',
    ];

    public function ServicioHos()
    {
        return $this->belongsTo(ServicioHos::class, 'IdServicio', 'IdServicio');
    }

    public function programa()
    {
        return $this->belongsTo(Programa::class, 'IdPrograma', 'IdPrograma');
    }
}
