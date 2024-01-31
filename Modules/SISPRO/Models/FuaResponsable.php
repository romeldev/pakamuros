<?php

namespace Modules\SISPRO\Models;

use App\Models\ModelSISPRO;
use App\SIGH\Models\Common\Empleado;
use Modules\SISPRO\Models\Maestra\Especialidad;
use Modules\SISPRO\Models\Maestra\TipoDocumento;
use Modules\SISPRO\Models\Maestra\TipoPersonal;

class FuaResponsable extends ModelSISPRO {

    protected $table = 'fuas_responsables';

    protected $primaryKey =  'IdFua';

    public $incrementing = false;

    public $timestamps = false;


    const EGRESADO = 0;
    
    const NO_EGRESADO = 1;

    protected $fillable = [
        'IdFua',
        'IdEmpleado',
        'IdTipoDocumento',
        'NumeroDocumento',
        'IdTipoPersonal',
        'IdEspecialidad',
        'EsEgresado',
        'Colegiatura',
        'Rne',
    ];

    protected $casts = [
        'IdFua' => 'integer',
        'IdEmpleado' => 'integer',
        'IdTipoDocumento' => 'integer',
        // 'IdTipoPersonal' => 'string',
        // 'IdEspecialidad' => 'string',
        'EsEgresado' => 'integer',
    ];

    public function fua()
    {
        return $this->belongsTo(Fua::class, 'IdFua', 'IdFua');
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'IdEmpleado', 'IdEmpleado')->withDefault();
    }

    public function tipoDocumento()
    {
        return $this->belongsTo(TipoDocumento::class, 'IdTipoDocumento', 'IdTipoDocumento')->withDefault();
    }

    public function tipoPersonal()
    {
        return $this->belongsTo(TipoPersonal::class, 'IdTipoPersonal', 'IdTipoPersonal')->withDefault();
    }

    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class, 'IdEspecialidad', 'IdEspecialidad')->withDefault();
    }
}
