<?php

namespace App\Models\ConsultaExterna;

use Illuminate\Database\Eloquent\Model;

class RecetaView extends Model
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

    protected $table = 'v_recetas';

    /**
     * PrimaryKey asociada con la tabla.
     *
     * @var string
     */

    protected $primaryKey = 'idReceta';

    /**
     * Nombre de conexion del modelo.
     *
     * @var string
     */
    protected $connection = 'sqlsrv_sigh';

    protected $fillable = [
        "idReceta",
        "IdPuntoCarga",
        "FechaReceta",
        "idCuentaAtencion",
        "idServicioReceta",
        "idEstado",
        "DocumentoDespacho",
        "idComprobantePago",
        "idMedicoReceta",
        "fechaVigencia",
        "PuntoCarga",
        "DocumentoDespachoMain",
        "Producto",
        "CantidadPedidad"
    ];
}
