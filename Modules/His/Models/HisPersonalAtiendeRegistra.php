<?php

namespace Modules\His\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Maestra\CondicionTrabajo;
use App\SIGH\Models\Maestra\DocIdentidad;
use App\SIGH\Models\Maestra\Pais;
use App\SIGH\Models\Maestra\TipoEmpleado;
use Modules\Common\Models\Empleado;
use Modules\Common\Models\HisProfesion;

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
        "IdProfesionAt",
        "IdCondicionAt",

        "IdEmpleadoReg",
        "IdTipoDocumentoReg",
        "NroDocumentoReg",
        "IdPaisReg",
        "IdProfesionReg",
        "IdCondicionReg",
    ];

    public $casts = [
        'IdEmpleadoAt' => 'integer',
        'IdEmpleadoReg' => 'integer',
        'IdCondicionAt' => 'integer',
        'IdCondicionReg' => 'integer',
        'IdTipoDocumentoAt' => 'integer',
        'IdTipoDocumentoReg' => 'integer',
        'IdProfesionAt' => 'integer',
        'IdProfesionReg' => 'integer',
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
        return $this->belongsTo(HisTipoDocumento::class, 'IdTipoDocumentoAt', 'IdDocHis');
    }

    public function tipoDocumentoReg()
    {
        return $this->belongsTo(HisTipoDocumento::class, 'IdTipoDocumentoReg', 'IdDocHis');
    }

    public function paisAt()
    {
        return $this->belongsTo(Pais::class, 'IdPaisAt', 'IdPais');
    }

    public function paisReg()
    {
        return $this->belongsTo(Pais::class, 'IdPaisReg', 'IdPais');
    }

    public function profesionAt()
    {
        return $this->belongsTo(HisProfesion::class, 'IdProfesionAt', 'IdProfesion');
    }

    public function profesionReg()
    {
        return $this->belongsTo(HisProfesion::class, 'IdProfesionReg', 'IdProfesion');
    }

    public function condicionAt()
    {
        return $this->belongsTo(HisCondicion::class, 'IdCondicionAt', 'IdCondicion');
    }

    public function condicionReg()
    {
        return $this->belongsTo(HisCondicion::class, 'IdCondicionReg', 'IdCondicion');
    }



}
