<?php

namespace App\Models;

use App\Models\Admision\FacturacionCuentaAtencion;
use App\Models\Admision\TipoAlta;
use Illuminate\Database\Eloquent\Model;
use Modules\Hospitalizacion\Entities\AtencionEstanciaHospitalaria;

class Atencion extends Model
{
    public $timestamps = false;
    protected $table = 'Atenciones';
    protected $primaryKey = 'IdAtencion';
    protected $connection = 'sqlsrv_sigh';

    /**
     * Get the tipo servicio.
     */
    public function datosAdicionales()
    {
        return $this->hasOne('App\Models\AtencionDatosAdicionales','idAtencion','IdAtencion');
    }
    /**
     * Get the servicios.
     */
    public function servicio()
    {
        return $this->hasOne(Servicio::class,'IdServicio','IdServicioIngreso')->with('especialidad');
    }
    /**
     * Get the tipo servicio.
     */
    public function tipoServicio()
    {
        return $this->hasOne(TipoServicio::class,'IdTipoServicio','IdTipoServicio');
    }
    /**
     * Get the medico.
     */
    public function medico()
    {
        return $this->belongsTo(Medico::class,'IdMedicoIngreso','IdMedico');
    }
    /**
     * Get the tipo de financiamiento.
     */
    public function fuenteFinanciamiento()
    {
        return $this->belongsTo(FuenteFinanciamiento::class,'IdFuenteFinanciamiento','IdFuenteFinanciamiento');
    }

    public function fuenteFinanciamiento_sgh()
    {
        return $this->belongsTo(FuenteFinanciamiento::class,'idFuenteFinanciamiento','IdFuenteFinanciamiento');
    }
        /**
     * Get the tipo servicio.
     */
    public function sisFuaAtencion()
    {
        return $this->hasOne(SisFuaAtencion::class,'idCuentaAtencion','IdAtencion');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class,'IdPaciente','IdPaciente');
    }

    public function tipoAlta()
    {
        return $this->belongsTo(TipoAlta::class,'IdTipoAlta','IdTipoAlta');
    }

    public function facturacionCuentasAtencion()
    {
        return $this->belongsTo(FacturacionCuentaAtencion::class,'IdCuentaAtencion','IdCuentaAtencion');
    }

    public function estancias()
    {
        return $this->hasMany(AtencionEstanciaHospitalaria::class, 'IdAtencion', 'IdAtencion');
    }
}
