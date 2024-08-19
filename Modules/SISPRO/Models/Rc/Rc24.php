<?php

namespace Modules\SISPRO\Models\Rc;

use App\Models\ModelSISPRO;

class Rc24 extends ModelSISPRO {

    protected $table = 'rc_24';

    protected $primaryKey =  'IdRegla';

    public $timestamps = false;

    protected $fillable = [
        'CodigoCpms',
        'Activo',
    ];
}
