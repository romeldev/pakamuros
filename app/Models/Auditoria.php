<?php

namespace App\Models;

use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

class Auditoria extends Model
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

    protected $table = 'Auditorias';

    /**
     * PrimaryKey asociada con la tabla.
     *
     * @var string
     */

    protected $primaryKey = 'IdAuditoria';

    /**
     * Nombre de conexion del modelo.
     *
     * @var string
     */
    protected $connection = 'sqlsrv';

    public static function Registrar($idEmpleado, $tabla, $accion, $idReferencial, $detalle = null)
    {
        if ($idEmpleado) {
            //Habilito la inserción de primary key
            DB::unprepared('SET IDENTITY_INSERT Auditorias ON');
            $maxAudId = Auditoria::max('IdAuditoria');
            $auditoria = new Auditoria();
            $auditoria->IdAuditoria = (int) $maxAudId + 1;
            $auditoria->IdEmpleado = $idEmpleado;
            $auditoria->Tabla = $tabla;
            $auditoria->Accion = $accion;
            $auditoria->IdReferencial = $idReferencial;
            $auditoria->Detalle = $detalle;

            $auditoria->save();
            //Deshabilito la inserción de primary key
            DB::unprepared('SET IDENTITY_INSERT Auditorias OFF');
        } else {
            throw new UserUnauthorizedException();
        }
    }
    public static function RegistrarVSIGH(Int $IdEmpleado, String $Accion, Int $IdRegistro, String $Tabla, Int $idListItem, String $ipPC, String $observaciones)
    {
        if ($IdEmpleado) {
            $macAddr = false;
            #run the external command, break output into lines
            $arp = `arp -a $ipPC`;
            $lines = explode("\n", $arp);

            #look for the output line describing our IP address
            foreach ($lines as $line) {
                $cols = preg_split('/\s+/', trim($line));
                if ($cols[0] == $ipPC) {
                    $macAddr = $cols[1];
                }
            }
            $data = [$IdEmpleado, $Accion, $IdRegistro, $Tabla, $idListItem,$macAddr !=False?$macAddr:$ipPC, $observaciones];
            //dd($data);
            DB::connection("sqlsrv_sigh")->statement("EXEC AuditoriaAgregarV ?,?,?,?,?,?,?", $data);
        } else {
            throw new UserUnauthorizedException();
        }
    }
}

class UserUnauthorizedException extends UnauthorizedHttpException
{
    public function __construct($code = 0, $message = "", \Throwable $previous = null)
    {
        parent::__construct(401, 'No estas autorizado para realizar esta acción', $previous);
    }
}
