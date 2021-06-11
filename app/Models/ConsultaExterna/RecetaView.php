<?php

namespace App\Models\ConsultaExterna;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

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
        "CantidadPedidad",
        "NombreMedicoReceta",
        "Colegiatura",
        "Rne",
        "TipoEmpleado",
        "SiglaColegiatura"
    ];

    public static function recetaCabecera($idReceta)
    {
        $responseArray = DB::connection('sqlsrv_sigh')->select("exec RecetaCabeceraPorIdReceta :idReceta", ["idReceta" =>$idReceta]);
        $responseCollect = collect($responseArray)->first();
        $responseCollect->PuntoCarga = trim($responseCollect->PuntoCarga);
        $responseCollect->DireccionEESS = str_replace(' - Region Cajamarca', '', $responseCollect->DireccionEESS);
        return $responseCollect;
    }

    public static function recetaDetalleServicio($idReceta)
    {
        $responseArray = DB::connection('sqlsrv_sigh')->select("exec RecetaDetalleServicioPorIdReceta :idReceta", ["idReceta" =>$idReceta]);
        $responseCollect = collect($responseArray);
        return $responseCollect;
    }

    public static function recetaDetalleFarmacia($idReceta)
    {
        $responseArray = DB::connection('sqlsrv_sigh')->select("exec RecetaDetallePorIdReceta :idReceta", ["idReceta" =>$idReceta]);
        $responseCollect = collect($responseArray);
        return $responseCollect;
    }

    public static function recetaDiagnosticos($idAtencion)
    {
        $responseArray = DB::connection('sqlsrv_sigh')->select("exec RecetaDiagnosticosPorIdAtencion :idAtencion", ["idAtencion" =>$idAtencion]);
        $responseCollect = collect($responseArray);
        return $responseCollect;
    }

    public static function datosSeguroSIS($idSiaSis, $codigo)
    {
        $injectQuery = "'where idSiaSis=$idSiaSis and codigo=''$codigo'''";
        $responseArray = DB::connection('sqlsrv_sigh_externa')->select("exec SisFiltraPacientesAfiliados $injectQuery",);
        $responseCollect = collect($responseArray)->first() ?? null;
        return $responseCollect;
    }


}
