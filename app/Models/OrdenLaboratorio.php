<?php

namespace App\Models;

use App\Models\Laboratorio\OrdenRecogida;
use App\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class OrdenLaboratorio extends Model
{

    public $timestamps    = false;
    protected $table      = 'OrdenesLaboratorio';
    protected $primaryKey = 'IdOrdenLaboratorio';
    protected $connection = 'sqlsrv';
    protected $with       = ['areas', 'tipoServicio', 'customviews'];
    protected $appends    = ['empleado_abrev'];
    protected $hidden     = ['laravel_through_key'];

    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'IdOrdenLaboratorio',
        'TipoReferencia',
        'CodigoReferencia',
        'IdPaciente',
        'NroHistoriaClinica',
        'NroDocumento',
        'ApellidosNombres',
        'DireccionDomicilio',
        'Sexo',
        'Edad',
        'IdDiagnostico',
        'DescripcionDiagnostico',
        'CodigoCIE10',
        'IdMedicoTratante',
        'DescripcionMedicoTratante',
        'IdTomaMuestra',
        'IdBioquimicaInmunologia',
        'IdHematologiaInmunologiaEco',
        'TriajeCOVID',
        'IdTipoSeguro',
        'TipoSeguro',
        'CodigoSeguro',
        'EstadoImpresion',
        'IdProcedencia',
        'DescripcionProcedencia',
        'IdServicio',
        'DescripcionServicio',
        'Cama',
        'Estado',
        'EsPrograma',
        'NumeroImpresion',
        'id_atencion',
        'empleado_id',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'TriajeCovic' => 'boolean',
        'EsPrograma' => 'boolean',
        'NumeroImpresion' => 'Integer',
        'FechaCreacion' => 'datetime:d-m-Y h:i A'
    ];


    public function getEmpleadoAbrevAttribute()
    {
        return isset($this->empleado->abreviatura) ?  $this->empleado->abreviatura : ($this->getCreationUser())->abreviatura;
    }

    /**
     * Los examenes que pertenecen a una orden de laboratorio.
     */
    public function examenes()
    {
        return $this->hasMany('App\Models\Examen', 'IdOrdenLaboratorio', 'IdOrdenLaboratorio')->Orderede();
    }
    /**
     * Los examenes que pertenecen a una orden de laboratorio.
     */
    public function customviews()
    {
        return $this->hasMany('App\Models\Examen', 'IdOrdenLaboratorio', 'IdOrdenLaboratorio')->CustomView()->without(['subexamenes', 'empleadoValido', 'pruebas']);
    }
    /**
     * Las pruebas que pertenecen a una orden de laboratorio.
     */
    public function pruebas()
    {
        return $this->hasManyThrough(
            'App\Models\Prueba',
            'App\Models\Examen',
            'IdOrdenLaboratorio', // Foreign key on examenes table...
            'IdExamen', // Foreign key on ordenes table...
            'IdOrdenLaboratorio', // Local key on ordeneslabortario table...
            'IdExamen' // Local key on examenes table...
        );
    }
    /**
     * Las areas que pertenecen a una orden de laboratorio.
     */
    public function areas()
    {
        return $this->hasManyThrough(
            'App\Models\Laboratorio\AreaLaboratorio',
            'App\Models\Examen',
            'IdOrdenLaboratorio', // Foreign key on examenes table...
            'IdAreaLaboratorio', // Foreign key on ordenes table...
            'IdOrdenLaboratorio', // Local key on ordeneslabortario table...
            'IdAreaLaboratorio' // Local key on examenes table...
        );
    }
    /**
     * Las areas que pertenecen a una orden de laboratorio.
     */
    public function tipoServicio()
    {
        return $this->hasOneThrough(
            'App\Models\TipoServicio',
            'App\Models\Servicio',
            'IdServicio', // Foreign key on servicios table...
            'IdTipoServicio', // Foreign key on orserviciodenes table...
            'IdServicio',
            'IdTipoServicio' // Local key on tipo servicio table...
        );
    }

    /**
     * Remueve un item de producción mensual almacenado en cache
     * en base al id_area, año y mes de este
     * @param int $id_area
     * @param Carbon $fecha
     */
    public static function eliminarCacheProduccionMensual(Int $id_area, Carbon $fecha)
    {
        $month = $fecha->month;
        $year = $fecha->year;
        Cache::forget("OL.Prod.Mensual.Area.$id_area.$year.$month");
    }
    /**
     * Genera el codigo de edicion a mostrar en las ordenes impresas
     * en base al usuario que registro la orden
     * @param OrdenLaboratorio
     * @return String $codigoEdicion
     */
    public function generarCodigoEdicion()
    {
        $raw_audit = DB::table('Auditorias AS aud')->select('aud.IdEmpleado')
            ->where([['aud.IdReferencial', '=', $this->IdOrdenLaboratorio], ['aud.Tabla', 'OrdenesLaboratorio'], ['aud.Accion', '=', 'Registrar']])->first();
        $id_empl = $raw_audit->IdEmpleado;
        $key = "OL.codigo.edicion.$id_empl";
        $cdg =   Cache::rememberForever($key, function () use ($id_empl) {
            $emp = User::find($id_empl);
            return $emp->abreviatura_formal . "-" . $emp->IdEmpleado;
        });

        return $cdg;
    }
    public function getCreationUser(): User
    {
        $user = User::join(DB::raw('SISJAEN.dbo.Auditorias AS aud'), function (JoinClause $join) {
            $join->on('aud.IdEmpleado', '=', 'Empleados.IdEmpleado')
                ->on('aud.Tabla', '=', DB::raw("'OrdenesLaboratorio'"))
                ->on('aud.Accion', '=', DB::raw("'Registrar'"));
        })->firstWhere('aud.IdReferencial', $this->IdOrdenLaboratorio);
        return $user;
    }

    public static function procedencias()
    {
        return OrdenLaboratorio::select('DescripcionProcedencia')->where('Estado', 'Completado')->groupBy('DescripcionProcedencia')->get();
    }

    public static function completadoPor($IdOrdenLaboratorio)
    {
        return OrdenLaboratorio::selectRaw('SIGH.dbo.Empleados.ApellidoPaterno,SIGH.dbo.Empleados.ApellidoMaterno,SIGH.dbo.Empleados.Nombres,Auditorias.FechaCreacion,OrdenesLaboratorio.IdOrdenLaboratorio')
            ->join('Auditorias', 'OrdenesLaboratorio.IdOrdenLaboratorio', '=', 'Auditorias.IdReferencial')
            ->join(DB::Raw('SIGH.dbo.Empleados'), 'Auditorias.IdEmpleado', '=', DB::Raw('SIGH.dbo.Empleados.IdEmpleado'))
            ->orderBy('Auditorias.IdAuditoria', 'desc')
            ->where([['Auditorias.IdReferencial', '=', $IdOrdenLaboratorio], ['Auditorias.Accion', '=', 'Resultado']])->first();
    }

    public function getCompleteUser()
    {
        return User::select('Empleados.*', 'aud.IdAuditoria')->join(DB::raw('SISJAEN.dbo.Auditorias AS aud'), function (JoinClause $join) {
            $join->on('aud.IdEmpleado', '=', 'Empleados.IdEmpleado')
                ->on('aud.Tabla', '=', DB::raw("'OrdenesLaboratorio'"))
                ->on('aud.Accion', '=', DB::raw("'Resultado'"));
        })->orderBy('aud.IdAuditoria', 'desc')->firstWhere('aud.IdReferencial', $this->IdOrdenLaboratorio);
    }

    public function recogidoPor()
    {
        return OrdenRecogida::where('id_orden', $this->IdOrdenLaboratorio)
            ->orderBy('id', 'desc')->first();
    }

    public function empleado()
    {
        return $this->belongsTo('App\User', 'empleado_id', 'IdEmpleado');
    }

    public function tomoMuestra()
    {
        $user = User::find($this->IdTomaMuestra);
        return isset($user->full_name) ? $user->full_name : '';
    }
}
