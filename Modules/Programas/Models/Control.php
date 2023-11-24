<?php

namespace Modules\Programas\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;

class Control extends ModelBase {

    protected $table = 'pro_controles';

    protected $primaryKey = 'IdControl';

    public $timestamps = false;

    protected $fillable = [
        'IdPeriodo',
        'IdAtencion',
    ];

    protected $casts = [
        'IdPeriodo' => 'integer',
        'IdAtencion' => 'integer',
    ];

    public function periodo()
    {
        return $this->belongsTo(Periodo::class, 'IdPeriodo', 'IdPeriodo');
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }

    public function controlVariables()
    {
        return $this->hasMany(ControlVariable::class, 'IdControl', 'IdControl');
    }

    public function controlGestante()
    {
        return $this->hasOne(ControlGestante::class, 'IdControl', 'IdControl')->withDefault();
    }

    public function calControlGestante()
    {
        $this->controlGestante->calData($this->Atencion);
    }
}
