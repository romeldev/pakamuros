<?php

namespace App;

use App\Models\Authorization\Rol;
use App\Models\Authorization\TipoCargo;
use App\Models\Medico;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Laravel\Sanctum\HasApiTokens;
use Modules\Common\Models\EmpleadoLugarTrabajo;
use Modules\Common\Models\Rol as CommonRol;
use Modules\Common\Models\TipoDocumento;
use Modules\Farmacia\Models\FarmMovimiento;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    public $timestamps = false;

    // protected $remember_token = 'claveVWeb';

    protected $table = 'Empleados';

    protected $primaryKey = 'IdEmpleado';

    protected $connection = 'sigh';

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',

        'idTipoDocumento' => 'integer',

        'esActivo' => 'boolean',
        'Agregar' => 'boolean',
        'Modificar' => 'boolean',
        'Eliminar' => 'boolean',
        'Consultar' => 'boolean',
    ];

    protected $hidden = [
        'pivot',
        'password',
        'remember_token',
    ];

    public function getUsernameAttribute()
    {
        return $this->Usuario;
    }

    public function getEmailAttribute()
    {
        return $this->correo;
    }

    public function getPhoneAttribute()
    {
        return $this->telefono;
    }

    public function getFirstnameAttribute()
    {
        return $this->Nombres;
    }

    public function getLastnameAttribute()
    {
        return trim(implode(" ", [$this->ApellidoPaterno, $this->ApellidoMaterno]));
    }

    public function getDocIdAttribute()
    {
        return $this->idTipoDocumento;
    }

    public function getDocNumberAttribute()
    {
        return $this->NroDocumento;
    }

    public function getApellidosNombresAttribute()
    {
        return trim(implode(" ", [$this->ApellidoPaterno, $this->ApellidoMaterno,  $this->Nombres]));
    }

    public function getInitialsAttribute()
    {
        return substr($this->Nombres, 0, 1) . substr($this->ApellidoPaterno, 0, 1);
    }

    public function getIdAttribute()
    {
        return $this->IdEmpleado;
    }

    public function getApiTokenAuthorizationAttribute()
    {
        return "Bearer " . $this->api_token;
    }

    public function scopeDisplaySelect($builder)
    {
        return $builder->OrderBy('ApellidoPaterno')
            ->OrderBy('ApellidoMaterno')
            ->OrderBy('Nombres')
            ->get()->transform(function ($item) {
                return [
                    'value' => $item->IdEmpleado,
                    'text'  => $item->full_name,
                    'dni'   => trim($item->DNI),
                ];
            });
    }

    public function scopeDefaultSelect($builder)
    {
        $builder->select(
            [
                'IdEmpleado',
                'ApellidoPaterno',
                'ApellidoMaterno',
                'Nombres',
                'FechaNacimiento',
                'Usuario',
                'esActivo',
                'loginPC'
            ]
        );
    }

    public function scopeCanBarItem($query, array $clave)
    {
        return $query->whereHas('roles.items', function ($q) use ($clave) {
            $q->whereIn('ListBarItems.Clave', $clave);
        });
    }

    public function scopeActivo($query)
    {
        return $query->where('esActivo', 1);
    }

    public function scopeIsMedico($query)
    {
        return $query->whereHas('medico');
    }

    public function getIsAdminAttribute()
    {
        return $this->IdEmpleado == 738;
    }

    public function getFullNameAttribute()
    {
        return strtoupper(trim(implode(
            " ",
            [
                $this->ApellidoPaterno,
                $this->ApellidoMaterno,
                $this->Nombres
            ]
        )));
    }

    public function getAbreviaturaFormalAttribute()
    {
        $codigo = "";

        $codigo = $codigo . strtoupper(substr($this->ApellidoPaterno, 0, 1));
        $codigo = $codigo . strtoupper(substr($this->ApellidoMaterno, 0, 1));
        //NAMES
        $names =  rtrim(ltrim($this->Nombres));
        $nameArr = explode(" ", $names);
        if (count($nameArr) > 1) {
            $codigo = $codigo . strtoupper(substr($nameArr[0], 0, 1));
            $codigo = $codigo . strtoupper(substr($nameArr[1], 0, 1));
        } else {
            $codigo = $codigo . strtoupper(substr($this->Nombres, 0, 1));
        }

        return $codigo;
    }

    public function getAbreviaturaAttribute()
    {
        $codigo = "";
        //NAMES
        $names =  rtrim(ltrim($this->Nombres));
        $nameArr = explode(" ", $names);
        if (count($nameArr) > 1) {
            $codigo = $codigo . strtoupper(substr($nameArr[0], 0, 1));
            $codigo = $codigo . strtoupper(substr($nameArr[1], 0, 1));
        } else {
            $codigo = $codigo . strtoupper(substr($this->Nombres, 0, 1));
        }

        $codigo = $codigo . strtoupper(substr($this->ApellidoPaterno, 0, 1));
        $codigo = $codigo . strtoupper(substr($this->ApellidoMaterno, 0, 1));

        return $codigo;
    }

    public static function Validar($idEmpleado)
    {
        if (!$idEmpleado) {
            throw new UserUnauthorizedException();
        };
    }

    /**
     * @param array needle submodulos de los cuales se quiere verificar permisos
     * @return boolean
     */
    public function AccesToAnySubModules(array $needle)
    {
        $subModulos = $this->BarItems()->pluck('Cargo')->toArray();
        foreach ($needle as $item) {
            if (in_array($item, $subModulos)) {
                return true;
            }
        }
        return false;
    }
    public static function query_select_complete_name($db_name, $alias)
    {
        return "upper($db_name.ApellidoPaterno + ' ' + $db_name.ApellidoMaterno + ' '
        + $db_name.Nombres) as $alias";
    }

    public function medico()
    {
        return $this->hasOne(Medico::class, 'IdEmpleado', 'IdEmpleado')->withDefault();
    }

    public function tipoDocumento()
    {
        return $this->belongsTo(TipoDocumento::class, 'idTipoDocumento', 'IdDocIdentidad')->withDefault();
    }

    public function empleado()
    {
        return $this->hasOne(Empleado::class, 'IdEmpleado', 'IdEmpleado');
    }

    public function datos()
    {
        $lastAuditRec = DB::table('Auditorias')->select('FechaCreacion')
            ->whereRaw("Accion = 'Logeo' AND  IdEmpleado = $this->IdEmpleado")
            ->orderBy('IdAuditoria', 'desc')
            ->first();
        return [
            'IdEmpleado'      => $this->IdEmpleado,
            'Usuario'         => $this->Usuario,
            'ApellidoPaterno' => $this->ApellidoPaterno,
            'ApellidoMaterno' => $this->ApellidoMaterno,
            'DNI'             => $this->DNI,
            'Nombres'         => $this->Nombres,
            'fecha'           => $lastAuditRec->FechaCreacion ?? null
        ];
    }

    /**
     * The roles that belong to the user.
     */
    public function roles()
    {
        return $this->belongsToMany(Rol::class, 'UsuariosRoles', 'IdEmpleado', 'IdRol');
    }

    public function roles2()
    {
        return $this->belongsToMany(CommonRol::class, 'UsuariosRoles', 'IdEmpleado', 'IdRol');
    }

    /**
     * The cargos that belong to the user.
     */
    public function cargos()
    {
        return $this->belongsToMany(TipoCargo::class, 'EmpleadosCargos', 'idEmpleado', 'idCargo');
    }

    public function lugaresTrabajoPivot()
    {
        return $this->hasMany(EmpleadoLugarTrabajo::class, 'idEmpleado', 'IdEmpleado');
    }

    public function farmMovimientos()
    {
        return $this->hasMany(FarmMovimiento::class, 'idUsuario', 'IdEmpleado');
    }

    public function canCargo(String $cargo)
    {
        $can = DB::connection("sqlsrv_sigh")->table('TiposCargo AS tc')->selectRaw('tc.*')
            ->join('EmpleadosCargos AS ec', 'tc.idTipoCargo', '=', 'ec.idCargo')
            ->where([['ec.idEmpleado', '=', $this->IdEmpleado], ['tc.Cargo', $cargo]])->get();
        return count($can) > 0;
    }

    public function canSpecialPermissions(array $permissions)
    {
        $can =  DB::connection("sqlsrv_sigh")->table('Permisos')->selectRaw('Permisos.*')
            ->join('RolesPermisos', 'RolesPermisos.IdPermiso', '=', 'Permisos.IdPermiso')
            ->join('UsuariosRoles', 'RolesPermisos.IdPermiso', '=', 'UsuariosRoles.IdRol')
            ->orderBy('Permisos.Modulo')
            ->where('UsuariosRoles.IdEmpleado', '=', $this->IdEmpleado)
            ->whereIn('Permisos.Descripcion', $permissions)
            ->get();

        return count($can) > 0;
    }

    public function scopeBarItems($query)
    {
        return $query->selectRaw('RolesItems.*,ListBarGrupos.Texto as TextGrupo,ListBarGrupos.Clave as ClaveGrupo,ListBarItems.Texto as TextoItem, ListBarItems.Clave as ClaveItem')
            ->join('UsuariosRoles', 'Empleados.IdEmpleado', '=', 'UsuariosRoles.IdEmpleado')
            ->join('RolesItems', 'UsuariosRoles.IdRol', '=', 'RolesItems.IdRol')
            ->join('ListBarItems', 'RolesItems.IdListItem', '=', 'ListBarItems.IdListItem')
            ->join('ListBarGrupos', 'ListBarItems.IdListGrupo', '=', 'ListBarGrupos.IdListGrupo')
            ->orderBy('ListBarGrupos.Clave')
            ->where('Empleados.IdEmpleado', '=', $this->IdEmpleado);
    }
    public function scopeBarGroups($query)
    {
        return $query->selectRaw('ListBarGrupos.IdListGrupo,ListBarGrupos.Texto,ListBarGrupos.Clave')
            ->join('UsuariosRoles', 'Empleados.IdEmpleado', '=', 'UsuariosRoles.IdEmpleado')
            ->join('RolesItems', 'UsuariosRoles.IdRol', '=', 'RolesItems.IdRol')
            ->join('ListBarItems', 'RolesItems.IdListItem', '=', 'ListBarItems.IdListItem')
            ->join('ListBarGrupos', 'ListBarItems.IdListGrupo', '=', 'ListBarGrupos.IdListGrupo')
            ->groupByRaw('ListBarGrupos.IdListGrupo,ListBarGrupos.Texto,ListBarGrupos.Clave')
            ->where('Empleados.IdEmpleado', '=', $this->IdEmpleado);
    }

    public function scopeSpecialPermissions($query)
    {
        return $query->selectRaw('Permisos.*')
            ->join('UsuariosRoles', 'Empleados.IdEmpleado', '=', 'UsuariosRoles.IdEmpleado')
            ->join('RolesPermisos', 'UsuariosRoles.IdRol', '=', 'RolesPermisos.IdRol')
            ->join('Permisos', 'RolesPermisos.IdPermiso', '=', 'Permisos.IdPermiso')
            ->orderBy('Permisos.Modulo')
            ->where('Empleados.IdEmpleado', '=', $this->IdEmpleado);
    }

    public function scopeReportPermissions($query)
    {
        return $query->selectRaw('ListBarReporte.MODULO,
        UPPER(ListBarReporte.id_MenuReporte) AS IdMenuReporte')
            ->join('UsuariosRoles', 'Empleados.IdEmpleado', '=', 'UsuariosRoles.IdEmpleado')
            ->join('RolesReportes', 'UsuariosRoles.IdRol', '=', 'RolesReportes.IdRol')
            ->join('ListBarReporte', 'RolesReportes.IdReporte', '=', 'ListBarReporte.IdReporte')
            ->groupByRaw('ListBarReporte.MODULO,
            ListBarReporte.id_MenuReporte')
            ->orderBy('ListBarReporte.MODULO')
            ->where([['Empleados.IdEmpleado', '=', $this->IdEmpleado], ['RolesReportes.TieneAcceso', '1']]);
    }

    /** Condicional para buscar usuario registrados en tabla auditoria
     *
     * @param string $table
     * @param string $action
     *
     */
    public function scopeWhereInAuditoria($query, $table, $action)
    {
        return $query->join(DB::raw('SISJAEN.dbo.Auditorias AS aud'), function (JoinClause $join) use ($table, $action) {
            $join->on('aud.IdEmpleado', '=', 'Empleados.IdEmpleado')
                ->on('aud.Tabla', '=', DB::raw("'" . $table . "'"))
                ->on('aud.Accion', '=', DB::raw("'" . $action . "'"));
        });
    }



    public function generateWatermark($regenerate = false)
    {
        //uuid name
        $text = $this->FullName;
        return make_watermark($text, $regenerate);
    }
}


class UserUnauthorizedException extends UnauthorizedHttpException
{
    public function __construct($code = 0, $message = "", \Throwable $previous = null)
    {
        parent::__construct(401, 'No estas autorizado para realizar esta acción', $previous);
    }
}
