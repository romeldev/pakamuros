<?php

namespace Modules\Programas\Models;

use App\Models\ModelBase;

class ControlVariable extends ModelBase {

    protected $table = 'pro_controles_variables';

    protected $primaryKey = 'IdDetalle';

    public $timestamps = false;

    protected $fillable = [
        'IdControl',
        'IdVariable',
        'Valor',
    ];

    protected $casts = [
        'IdControl' => 'integer',
        'IdVariable' => 'integer',
    ];

    public function control()
    {
        return $this->belongsTo(Control::class, 'IdControl', 'IdControl');
    }

    public function variable()
    {
        return $this->belongsTo(Variable::class, 'IdVariable', 'IdVariable');
    }
}
