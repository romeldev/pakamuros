<?php

namespace App\Models;

use App\Models\Laboratorio\OrdenRecogida;
use App\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class OrdenLaboratorio extends Model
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

    protected $table = 'OrdenesLaboratorio';

    /**
     * PrimaryKey asociada con la tabla.
     *
     * @var string
     */

    protected $primaryKey = 'IdOrdenLaboratorio';

    /**
     * Nombre de conexion del modelo.
     *
     * @var string
     */
    protected $connection = 'sqlsrv';

    protected $with = ['areas', 'tipoServicio', 'customviews'];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = ['laravel_through_key'];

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
     * Remueve un item de producción mensual almacenado en cache
     * en base al id_area, año y mes de este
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
            $usuario = DB::connection("sqlsrv_sigh")->table('Empleados AS emp')
                ->selectRaw('emp.ApellidoPaterno,emp.ApellidoMaterno,emp.Nombres')
                ->where("IdEmpleado", $id_empl)->first();
            $codigo = strtoupper(substr($usuario->ApellidoPaterno, 0, 1));
            $codigo = $codigo . strtoupper(substr($usuario->ApellidoMaterno, 0, 1));
            $codigo = $codigo . strtoupper(substr($usuario->Nombres, 0, 1));
            $codigo = $codigo . "-$id_empl";
            return $codigo;
        });

        return $cdg;
    }

    public static function procedencias()
    {
        return OrdenLaboratorio::select('DescripcionProcedencia')->where('Estado', 'Completado')->groupBy('DescripcionProcedencia')->get();
    }

    /**
     * Asignamos la edad.
     *
     * @param  string  $value
     * @return void
     */
    /* public function setEdadAttribute($value)
    {
        $this->attributes['Edad'] = (int) filter_var($value, FILTER_SANITIZE_NUMBER_INT);
    }*/
    public static function completadoPor($IdOrdenLaboratorio)
    {
        return OrdenLaboratorio::selectRaw('SIGH.dbo.Empleados.ApellidoPaterno,SIGH.dbo.Empleados.ApellidoMaterno,SIGH.dbo.Empleados.Nombres,Auditorias.FechaCreacion,OrdenesLaboratorio.IdOrdenLaboratorio')
            ->join('Auditorias', 'OrdenesLaboratorio.IdOrdenLaboratorio', '=', 'Auditorias.IdReferencial')
            ->join(DB::Raw('SIGH.dbo.Empleados'), 'Auditorias.IdEmpleado', '=', DB::Raw('SIGH.dbo.Empleados.IdEmpleado'))
            ->orderBy('Auditorias.IdAuditoria', 'desc')
            ->where([['Auditorias.IdReferencial', '=', $IdOrdenLaboratorio], ['Auditorias.Accion', '=', 'Resultado']])->first();
    }
    public function recogidoPor()
    {
        return OrdenRecogida::where('id_orden', $this->IdOrdenLaboratorio)
            ->orderBy('id', 'desc')->first();
    }
    public function tomoMuestra()
    {
        $user = User::find($this->IdTomaMuestra);
        $name = "";
        if ($user) {
            $name = $user->ApellidoPaterno . " " . $user->ApellidoMaterno . " " . $user->Nombres;
        }
        return $name;
    }
}
