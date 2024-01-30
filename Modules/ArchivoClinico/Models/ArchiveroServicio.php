<?php

namespace Modules\ArchivoClinico\Models;

use App\Models\ModelSIGH;
use App\User;
use Modules\Programacion\Models\Consultorio;

class ArchiveroServicio extends ModelSIGH
{
    protected $table = 'ArchiveroServicio';
    protected $primaryKey   = "IdArchivero";
    public $timestamps      = false;

    protected $fillable = [
        "IdEmpleado",
        "IdServicio",
    ];

    public $casts = [
        'IdEmpleado' => 'integer'
    ];

    public function empleado(){ //all
        return $this->belongsTo(User::class,'IdEmpleado');
    }

    public function servicio(){
        return $this->belongsTo(Consultorio::class, 'IdServicio');
    }

}
