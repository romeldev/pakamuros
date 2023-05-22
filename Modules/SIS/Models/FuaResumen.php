<?php

namespace Modules\SIS\Models;

use App\SIGH\Models\Common\ModelEXT;

class FuaResumen extends ModelEXT {

    protected $table = 'SisFuaResumen';

    protected $primaryKey =  'idResumen';

    protected $fillable = [
        'idResumen',
        'Anio',
        'Mes',
        'NroEnvio',
        'NomPaquete',
        'VersionGTI',
        'CantFilATE',
        'CantFilSMI',
        'CantFilDIA',
        'CantFilMED',
        'CantFilINS',
        'CantFilPRO',
        'CantFilUSU',
    ];

    protected $casts = [
        'idResumen' => 'integer',
        'CantFilATE' => 'integer',
        'CantFilSMI' => 'integer',
        'CantFilDIA' => 'integer',
        'CantFilMED' => 'integer',
        'CantFilINS' => 'integer',
        'CantFilPRO' => 'integer',
        'CantFilUSU' => 'integer',
    ];
}
