<?php

namespace App\Models;

use App\Models\Laboratorio\OrdenRecogida;
use App\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Modules\Laboratorio\Models\InterLabCabecera;
use Modules\Laboratorio\Models\InterLabDetalle;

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
        // 'IdOrdenLaboratorio',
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
        'IdReceta',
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
        'IdReceta' => 'Integer',
        'FechaCreacion' => 'datetime:d-m-Y h:i A'
    ];


    public function getEmpleadoAbrevAttribute()
    {
        return isset($this->empleado->abreviatura) ?  $this->empleado->abreviatura : needle($this->getCreationUser())->abreviatura;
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

    public function empleado()
    {
        return $this->belongsTo('App\User', 'empleado_id', 'IdEmpleado');
    }

    public static function procedencias()
    {
        return OrdenLaboratorio::select('DescripcionProcedencia')->where('Estado', 'Completado')->groupBy('DescripcionProcedencia')->get();
    }

    public function paciente()
    {
        return $this->belongsTo('App\Models\Paciente', 'IdPaciente', 'IdPaciente');
    }

    public function medico()
    {
        return $this->belongsTo('App\Models\Medico', 'IdMedicoTratante', 'IdMedico')->with('empleado');
    }

    public function servicio()
    {
        return $this->belongsTo('App\Models\Servicio', 'IdServicio', 'IdServicio');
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
            return optional($emp)->abreviatura_formal . "-" . optional($emp)->IdEmpleado;
        });

        return $cdg;
    }

    /** * @return User */
    public function getCreationUser(): ?User
    {
        $user = User::WhereInAuditoria('OrdenesLaboratorio', 'Registrar')
            ->firstWhere('aud.IdReferencial', $this->IdOrdenLaboratorio);
        return $user;
    }

    public static function completadoPor($IdOrdenLaboratorio)
    {
        return OrdenLaboratorio::selectRaw('SIGH.dbo.Empleados.ApellidoPaterno,SIGH.dbo.Empleados.ApellidoMaterno,SIGH.dbo.Empleados.Nombres,Auditorias.FechaCreacion,OrdenesLaboratorio.IdOrdenLaboratorio')
            ->join('Auditorias', 'OrdenesLaboratorio.IdOrdenLaboratorio', '=', 'Auditorias.IdReferencial')
            ->join(DB::Raw('SIGH.dbo.Empleados'), 'Auditorias.IdEmpleado', '=', DB::Raw('SIGH.dbo.Empleados.IdEmpleado'))
            ->orderBy('Auditorias.IdAuditoria', 'desc')
            ->where([['Auditorias.IdReferencial', '=', $IdOrdenLaboratorio], ['Auditorias.Accion', '=', 'Resultado']])->first();
    }

    /** * @return User|null */
    public function getCompleteUser()
    {
        return User::select('Empleados.*', 'aud.IdAuditoria')->WhereInAuditoria('OrdenesLaboratorio', 'Resultado')
            ->orderBy('aud.IdAuditoria', 'desc')
            ->firstWhere('aud.IdReferencial', $this->IdOrdenLaboratorio);
    }

    public function recogidoPor()
    {
        return OrdenRecogida::where('id_orden', $this->IdOrdenLaboratorio)
            ->orderBy('id', 'desc')->first();
    }

    public function tomoMuestra()
    {
        $user = User::find($this->IdTomaMuestra);
        return isset($user->full_name) ? $user->full_name : '';
    }

    public function delete()
    {
        // delete all related examns
        $this->examenes()->delete();

        // delete the OrderLaboratorio
        return parent::delete();
    }

    public function examenesAutomaticos()
    {
        $exams = $this->examenes()->whereHas('plantilla', function ($q) {
            $q->where('automatico', 1);
        })->with('plantilla')->without(['pruebas', 'empleadoVerifico', 'empleadoValido'])->get();
        return  $exams;
    }

    public function insertInInterfazado()
    {

        $examenes = $this->examenesAutomaticos();
        if (count($examenes)) {
            $interCab = InterLabCabecera::where('num_orden', $this->IdOrdenLaboratorio)->first();
            if (!$interCab) {
                $interCab = $this->insertInterLabCabecera();
            }
            $current_exams = $interCab->detalles()->pluck('cptCodigo')->toArray();
            $examenes = $examenes->filter(function ($item) use ($current_exams) {
                return !in_array($item->plantilla->codigo, $current_exams);
            });
            $detalles = $examenes->map(function ($item) {
                $plant = $item->plantilla;
                $interDet = new InterLabDetalle;
                $interDet->cptCodigo = $plant->codigo;
                $interDet->cpt = $item->Descripcion;
                $interDet->DNI = '00000000';
                $interDet->item = $item->Descripcion;
                $interDet->idEstado = 1;
                $interDet->und = "S/N";
                return $interDet;
            });

            $interCab->detalles()->saveMany($detalles);
            return $interCab;
        }
        return null;
    }

    public function insertInterLabCabecera()
    {
        $paciente = $this->paciente;
        $medico = $this->medico;
        $servicio = $this->servicio;
        $userMedico = $medico->empleado ?? null;

        $interCab = new InterLabCabecera;
        $interCab->num_orden = $this->IdOrdenLaboratorio;
        if ($paciente) {
            $interCab->aPaterno = $paciente->ApellidoPaterno;
            $interCab->aMaterno = $paciente->ApellidoMaterno;
            $interCab->primerNombre = $paciente->PrimerNombre;
            $sNombre = $paciente->SegundoNombre . ' ' . $paciente->TercerNombre;
            $interCab->segundoNombre = trim($sNombre);
            $interCab->sexo = $paciente->IdTipoSexo == 1 ? 'M' : 'F';
            $interCab->Historia = $paciente->NroHistoriaClinica;
        } else {
            $interCab->Historia = $this->NroHistoriaClinica;
            $partes = explode(' ', $this->ApellidosNombres);
            $interCab->aPaterno = $partes[0];
            $interCab->aMaterno = $partes[1];
            $interCab->primerNombre = $partes[2];
            $sNombre = '';
            if (count($partes) > 3) {
                $sNombre = implode(" ", array_slice($partes, 3));
            }
            $interCab->segundoNombre = $sNombre;
            $interCab->sexo = str_contains(strtoupper($this->PacienteNombre), 'FEMENINO') ? 'F' : 'M';
        }
        $paciente = needle($paciente);
        $interCab->PacienteEmail = $paciente->Email ?? "S/N";
        $interCab->PacienteId = $paciente->IdPaciente ?? "00";
        $interCab->PacienteTipoDocumento = $paciente->IdDocIdentidad ?? 1;
        $interCab->PacienteDocumento = $paciente->NroDocumento ?? $this->NroDocumento;
        $interCab->fnacimiento = $paciente->FechaNacimiento ?? Carbon::now()->format('Y-m-d');


        $interCab->PacienteFiliacion = '00';
        $interCab->cama = "00";
        $interCab->dxCodigo = "00";
        $interCab->dx = "S/N";
        $interCab->medicoDNI = optional($userMedico)->DNI ? substr($userMedico->DNI, 0, 8) : 'S/N';
        $interCab->medicoDocIdent = $userMedico->DNI ?? 'S/N';
        $interCab->medico = $userMedico->FullName ?? 'S/N';
        $interCab->medicoColegiatura = $medico->Colegiatura ?? 'S/N';
        $interCab->servicioCodigo = $servicio->Codigo ?? 'S/N';
        $interCab->servicio = $servicio->Nombre ?? 'S/N';
        $interCab->isEstado = true;
        $interCab->fechaHoraMuestra = Carbon::now()->format('Y-m-d H:i:s');
        $interCab->save();
        return $interCab;
    }
}
