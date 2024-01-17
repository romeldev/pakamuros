<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;

class Contrarreferencia extends ModelBase {

    protected $table = 'ref_contrarreferecias';

    protected $primaryKey = 'IdContrarreferencia';

    public $timestamps = false;

    protected $fillable = [
        'IdAtencion',
    ];
}

