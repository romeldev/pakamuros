<?php

namespace Modules\His\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Maestra\CondicionTrabajo;
use App\SIGH\Models\Maestra\DocIdentidad;
use App\SIGH\Models\Maestra\Pais;
use App\SIGH\Models\Maestra\TipoEmpleado;
use Modules\Common\Models\Empleado;

class HisPersonalAtiendeRegistra extends ModelBase
{
    protected $table = 'HisPersonalAtiendeRegistra';
    protected $primaryKey   = "IdHis";
    public $timestamps      = false;
    public $incrementing = false;

    protected $fillable = [
        "IdEmpleadoAt",
        "IdTipoDocumentoAt",
        "NroDocumentoAt",
        "IdPaisAt",
        "IdTipoEmpleadoAt",
        "IdCondicionAt",

        "IdEmpleadoReg",
        "IdTipoDocumentoReg",
        "NroDocumentoReg",
        "IdPaisReg",
        "IdTipoEmpleadoReg",
        "IdCondicionReg",
    ];

    public $casts = [
        'IdEmpleadoAt' => 'integer',
        'IdEmpleadoReg' => 'integer',
        'IdCondicionAt' => 'integer',
        'IdCondicionReg' => 'integer',
        'IdTipoDocumentoAt' => 'integer',
        'IdTipoDocumentoReg' => 'integer',
        'IdTipoEmpleadoAt' => 'integer',
        'IdTipoEmpleadoReg' => 'integer',
        'IdPaisAt' => 'integer',
        'IdPaisReg' => 'integer',

    ];

    public function empleadoAtiende()
    {
        return $this->belongsTo(Empleado::class, 'IdEmpleadoAt', 'IdEmpleado');
    }

    public function empleadoRegistra()
    {
        return $this->belongsTo(Empleado::class, 'IdEmpleadoReg', 'IdEmpleado');
    }

    public function tipoDocumentoAt()
    {
        return $this->belongsTo(DocIdentidad::class, 'IdTipoDocumentoAt', 'IdDocIdentidad');
    }

    public function tipoDocumentoReg()
    {
        return $this->belongsTo(DocIdentidad::class, 'IdTipoDocumentoReg', 'IdDocIdentidad');
    }

    public function paisAt()
    {
        return $this->belongsTo(Pais::class, 'IdPaisAt', 'IdPais');
    }

    public function paisReg()
    {
        return $this->belongsTo(Pais::class, 'IdPaisReg', 'IdPais');
    }

    public function tipoEmpleadoAt()
    {
        return $this->belongsTo(TipoEmpleado::class, 'IdTipoEmpleadoAt', 'IdTipoEmpleado');
    }

    public function tipoEmpleadoReg()
    {
        return $this->belongsTo(TipoEmpleado::class, 'IdTipoEmpleadoReg', 'IdTipoEmpleado');
    }

    public function condicionAt()
    {
        return $this->belongsTo(CondicionTrabajo::class, 'IdCondicionAt', 'IdCondicionTrabajo');
    }

    public function condicionReg()
    {
        return $this->belongsTo(CondicionTrabajo::class, 'IdCondicionReg', 'IdCondicionTrabajo');
    }



}
