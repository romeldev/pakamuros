<?php

namespace App\Models;

use App\User;
use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

class Auditoria extends Model
{
    public $timestamps = false;
    protected $table = 'Auditorias';
    protected $primaryKey = 'IdAuditoria';
    protected $connection = 'sqlsrv';
    protected $appends       = ['fecha_creacion_text'];

    protected $fillable = [
        'IdAuditoria',
        'IdEmpleado',
        'Tabla',
        'Accion',
        'IdReferencial',
        'Detalle',
        'show_details',
    ];

    protected $casts = [
        'FechaCreacion' => 'datetime:d-m-Y H:i:s',
        'show_details'   => 'boolean',
    ];


    public function getAbreviaturaFormalAttribute()
    {
        $user = User::find($this->IdEmpleado);
        return $user->abreviatura_formal;
    }

    public function getColorAttribute()
    {
        $color = '';
        switch ($this->Accion) {
            case 'Eliminar':
                $color = 'error';
                break;
            case 'Eliminar-job':
                $color = 'error';
                break;
            case 'CambioPassword':
                $color = 'error';
                break;
            case 'Registrar':
                $color = 'primary';
                break;
            case 'Validar':
                $color = 'success';
                break;
            default:
                if (str_contains(strtolower($this->Accion), 'edit')) {
                    $color = 'warning';
                }
                if (str_contains(strtolower($this->Accion), 'gener')) {
                    $color = 'deep-purple';
                }
                if (str_contains(strtolower($this->Accion), 'Eliminar')) {
                    $color = 'error';
                }
                break;
        }
        return $color;
    }

    public function getAbreviaturaAttribute()
    {
        $user = User::find($this->IdEmpleado);
        return $user->abreviatura;
    }
    public function getFullNameUserAttribute()
    {
        $user = User::find($this->IdEmpleado);
        return $user->full_name;
    }
    public function getFechaCreacionTextAttribute()
    {
        $date = date_create($this->FechaCreacion);

        return date_format($date, "Y-m-d H:i:s");
    }

    public function scopeWhereTablaAndAccion($query, $tabla, $accion)
    {
        return $query->where([['Tabla', '=', $tabla], ['Accion', '=', $accion]]);
    }

    public function scopeOrWhereTablaAndAccion($query, $tabla, $accion)
    {
        return $query->orWhere([['Tabla', '=', $tabla], ['Accion', '=', $accion]]);
    }

    public static function Registrar($idEmpleado, $tabla, $accion, $idReferencial, $detalle = null, $showDetails = true)
    {
        DB::table('Auditorias')->insert([
            //  'IdAuditoria'    => (int) $maxAudId + 1,
            'IdEmpleado'     => $idEmpleado,
            'Tabla'          => $tabla,
            'Accion'         => $accion,
            'IdReferencial'  => $idReferencial,
            'Detalle'        => $detalle,
            'show_details'   => $showDetails,
        ]);
        // if (isset($idEmpleado)) {
        //     //Habilito la inserción de primary key
        //     //$maxAudId = Auditoria::max('IdAuditoria');
        //     //DB::unprepared('SET IDENTITY_INSERT Auditorias ON');
        //     DB::table('Auditorias')->insert([
        //         //  'IdAuditoria'    => (int) $maxAudId + 1,
        //         'IdEmpleado'     => $idEmpleado,
        //         'Tabla'          => $tabla,
        //         'Accion'         => $accion,
        //         'IdReferencial'  => $idReferencial,
        //         'Detalle'        => $detalle,
        //         'show_details'   => $showDetails,
        //     ]);
        //     //Deshabilito la inserción de primary key
        //     //DB::unprepared('SET IDENTITY_INSERT Auditorias OFF');
        // } else {
        //     throw new UserUnauthorizedException();
        // }
    }

    public static function RegistrarSIGH($tabla, $registroId, $usuarioId = null, $accion = 'A')
    {
        if ($usuarioId == null) {
            $usuarioId = auth()->user()->IdEmpleado;
        }
        DB::connection("sqlsrv_sigh")->statement("EXEC AuditoriaAgregar ?,?,?,?", [$usuarioId, $accion, $registroId, $tabla]);
    }

    public static function RegistrarVSIGH($tabla, $registroId, $userId = null, $accion = 'A', $observaciones = null, $idListItem = null, $nombrePC = 'WEB')
    {
        if ($userId == null) {
            $userId = auth()->user()->IdEmpleado;
        }
        if ($userId) {
            $data = [$userId, $accion, $registroId, $tabla, $idListItem, $nombrePC, $observaciones];
            DB::connection("sqlsrv_sigh")->statement("EXEC AuditoriaAgregarV ?,?,?,?,?,?,?", $data);
        } else {
            throw new UserUnauthorizedException();
        }
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'IdEmpleado');
    }
}

class UserUnauthorizedException extends UnauthorizedHttpException
{
    public function __construct($code = 0, $message = "", \Throwable $previous = null)
    {
        parent::__construct(401, 'No estas autorizado para realizar esta acción', $previous);
    }
}
