<?php

namespace App\Models;

use App\Helpers\UtilityHelper;
use App\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Examen extends Model
{
    public $timestamps = false;
    protected $table = 'Examenes';
    protected $primaryKey = 'IdExamen';
    protected $connection = 'sqlsrv';
    protected $hidden = ['pivot'];
    protected $with = ['subexamenes', 'empleadoValido', 'empleadoVerifico', 'pruebas'];
    protected $appends      = ['fecha_creacion_text', 'empleado_abrev'];
    protected $orderBy = 'Prioridad';
    protected $orderDirection = 'DESC';


    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'IdExamen',
        'IdOrdenLaboratorio',
        'IdAreaLaboratorio',
        'Descripcion',
        'Comentarios',
        'FechaValidacion',
        'HoraValidadcion',
        'FechaTomaPrueba',
        'HoraTomaPrueba',
        'TipoMuestra',
        'examen_id',
        'child',
        'prioridad',
        'custom_view',
        'clave_e',
        'empleado_id'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'HoraTomaPrueba' => 'datetime:H:i',
        'child' => 'boolean',
        'examen_id' => 'integer',
        'FechaVerificacion' => 'datetime:d-m-Y h:i A'
    ];

    public function getFechaCreacionTextAttribute()
    {
        return (new Carbon($this->FechaCreacion))->format('Y-m-d H:i:s');
    }

    public function getEmpleadoAbrevAttribute()
    {
        $user = $this->empleado;
        if (isset($user->abreviatura)) {
            return $user->abreviatura;
        } else {
            $user = User::WhereInAuditoria('Examenes', 'Registrar')->firstWhere('IdReferencial', $this->IdExamen);
            return isset($user->abreviatura) ? $user->abreviatura : null;
        }
    }

    /**
     * Las pruebas que pertenecen a un examen.
     */
    public function pruebas()
    {
        return $this->hasMany('App\Models\Prueba', 'IdExamen', 'IdExamen')->Ordered();
    }

    public function areaLaboratorio()
    {
        return $this->belongsTo('App\Models\Laboratorio\AreaLaboratorio', 'IdAreaLaboratorio', 'IdAreaLaboratorio');
    }
    public function empleadoValido()
    {
        return $this->belongsTo('App\User', 'IdEmpleadoValido', 'IdEmpleado');
    }
    public function empleadoVerifico()
    {
        return $this->belongsTo('App\User', 'IdEmpleadoVerifico', 'IdEmpleado');
    }
    public function empleado()
    {
        return $this->belongsTo('App\User', 'empleado_id', 'IdEmpleado');
    }
    /**
     * Get the subexamenes that owns the examen
     */
    public function subexamenes()
    {
        return $this->hasMany('App\Models\Examen', 'examen_id', 'IdExamen')->Orderede();
    }
    public function scopeOrderede($query)
    {
        if ($this->orderBy) {
            return $query->orderBy($this->orderBy, $this->orderDirection);
        }

        return $query;
    }

    public function scopeGetOrderede($query)
    {
        return $this->scopeOrdered($query)->get();
    }
    public function scopeCustomView($query)
    {
        return $query->select('Examenes.IdExamen', 'Examenes.Descripcion', 'Examenes.custom_view', "Examenes.IdOrdenLaboratorio", "Examenes.clave_e")->where("custom_view", "!=", NULL);
    }

    public function scopeGetCustomView($query)
    {
        return $this->scopeCustomView($query)->get();
    }

    public function delete()
    {
        // delete all related subexamenes
        $this->pruebas()->delete();
        // delete all related subexamenes
        $this->subexamenes()->delete();

        // delete the examen
        return parent::delete();
    }

    public static function generateToAuditoriaFromCache($examenes)
    {
        $examenes = $examenes->toArray();

        foreach ($examenes as $key_area => $area) {
            foreach ($area as $key_exam => $examen) {
                $examenes[$key_area][$key_exam] = UtilityHelper::removeNullFromArray($examen);
                unset($examenes[ $key_area][$key_exam]['empleado']);
                unset($examenes[ $key_area][$key_exam]['area_laboratorio']);
                foreach ($examen['subexamenes'] as $key_sub_exam => $sub_examen) {
                    $examenes[ $key_area][$key_exam]['subexamenes'][$key_sub_exam] = UtilityHelper::removeNullFromArray($sub_examen);
                    unset($examenes[ $key_area][$key_exam]['subexamenes'][$key_sub_exam]['empleado']);
                    unset($examenes[ $key_area][$key_exam]['subexamenes'][$key_sub_exam]['area_laboratorio']);
                }
                foreach ($examen['pruebas'] as $key_prueb => $prueba) {
                    $examenes[ $key_area][$key_exam]['pruebas'][$key_prueb] = UtilityHelper::removeNullFromArray($prueba);
                    unset($examenes[ $key_area][$key_exam]['pruebas'][$key_prueb]['parentvalrefdet']);
                    unset($examenes[ $key_area][$key_exam]['pruebas'][$key_prueb]['DatosCombo']);
                }
            }
        }

        return $examenes;
    }
}
