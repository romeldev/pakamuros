<?php

namespace Modules\SISPRO\Models;

use App\Models\ModelSISPRO;
use App\SIGH\Models\Common\Atencion;

class FuaAtencion extends ModelSISPRO {

    protected $table = 'SIS_PRO.dbo.fuas_atenciones';

    protected $primaryKey =  null;

    public $timestamps = false;

    public $incrementing = false;

    protected $fillable = [
        'IdFua',
        'IdAtencion',
    ];

    protected $casts = [
        'IdFua' => 'integer',
        'IdAtencion' => 'integer',
    ];

    public function fua()
    {
        return $this->belongsTo(Fua::class, 'IdFua', 'IdFua');
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }
}
