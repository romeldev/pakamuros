<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Evolucion;
use Modules\CentroQuirurgico\Http\Requests\NotaQuirurgicoRequest;
use Modules\CentroQuirurgico\Http\Resources\NotaQuirurgicoResource;
use Modules\Common\Models\Empleado as ModelsEmpleado;

class InstrumentoEnfermeria extends ModelBase
{

    protected $table = 'cqx_InstrumentoEnfermeria';

    protected $primaryKey = 'IdInstrumentoEnfermeria';

    public $timestamps = false;

    protected $fillable = [
        'IdProgramacion',
        'FechaRegistro',
    ];

    protected $casts = [
        'FechaRegistro' => 'datetime',
        'IdProgramacion' => 'integer'
    ];


    public function deleteData()
    {
        return $this->delete();
    }
    public function detalle()
    {
        return $this->hasMany(SetMaterialesDetalles::class, 'IdInstrumentoEnfermeria', 'IdInstrumentoEnfermeria');
    }
    public function detalleSetRopa()
    {
        return $this->hasMany(SetEquipoRopaDetalles::class, 'IdInstrumentoEnfermeria', 'IdInstrumentoEnfermeria');
    }
    public function detalleMedic()
    {
        return $this->hasMany(AdmiMecEnfermeria::class, 'IdInstrumentoEnfermeria', 'IdInstrumentoEnfermeria');
    }
      public function detalleBiomedico()
    {
        return $this->hasMany(EquipoBiomedicosDetalles::class, 'IdInstrumentoEnfermeria', 'IdInstrumentoEnfermeria');
    }
    public function programacion()
    {
        return $this->belongsTo(Programacion::class, 'IdProgramacion', 'IdProgramacion');
    }
}
