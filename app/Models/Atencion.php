<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Atencion extends Model
{
    /**
     * Indica si el modelo tiene marcas de tiempo.
     *
     * @var bool
     */

    public $timestamps = false;

    /**
     * Tabla asociada con el modelo.
     *
     * @var string
     */

    protected $table = 'Atenciones';

    /**
     * PrimaryKey asociada con la tabla.
     *
     * @var string
     */

    protected $primaryKey = 'IdAtencion';

    /**
     * Nombre de conexion del modelo.
     *
     * @var string
     */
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
        return $this->hasOne('App\Models\Servicio','IdServicio','IdServicioIngreso')->with('especialidad');
    }
    /**
     * Get the tipo servicio.
     */
    public function tipoServicio()
    {
        return $this->hasOne('App\Models\TipoServicio','IdTipoServicio','IdTipoServicio');
    }
    /**
     * Get the medico.
     */
    public function medico()
    {
        return $this->belongsTo('App\Models\Medico','IdMedicoIngreso','IdMedico');
    }
    /**
     * Get the tipo de financiamiento.
     */
    public function fuenteFinanciamiento()
    {
        return $this->belongsTo('App\Models\FuenteFinanciamiento','IdFuenteFinanciamiento','IdFuenteFinanciamiento');
    }
        /**
     * Get the tipo servicio.
     */
    public function sisFuaAtencion()
    {
        return $this->hasOne('App\Models\SisFuaAtencion','idCuentaAtencion','IdAtencion');
    }
}
