<?php

namespace App\SIGH\Models\Laboratorio;

use App\Models\ModelSIGH;

class Item extends ModelSIGH {

    protected $table = 'LabItems';

    protected $primaryKey = 'idItem';

    protected $fillable = [
        'Item',
        'idProductoCpt',
    ];

    protected $casts = [
        'idProductoCpt' => 'integer',
    ];
}
