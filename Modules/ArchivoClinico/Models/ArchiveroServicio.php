<?php

namespace Modules\ArchivoClinico\Models;

use App\Models\ModelSIGH;

class ArchiveroServicio extends ModelSIGH
{
    protected $table = 'ArchiveroServicio';
    protected $primaryKey   = "IdArchivero";
    public $timestamps      = false;

    protected $fillable = [
        "IdEmpleado",
        "IdServicio",
    ];

}
