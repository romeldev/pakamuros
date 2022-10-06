<?php

namespace App\SIGH\SIGHMaster;

use App\Models\ModelSIGH;

class Etnia extends ModelSIGH {

    protected $table = 'HIS_tabEtnia';
    
    protected $primaryKey = 'codetni';

    protected $fillable = [
        'desetni',
        'codgen',
        'etnias',
    ];

    protected $casts = [
        'codetni' => 'integer'
    ];
}