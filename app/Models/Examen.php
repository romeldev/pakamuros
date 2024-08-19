<?php

namespace App\Models;

use App\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Modules\Laboratorio\Models\InterLabCabecera;
use Modules\Laboratorio\Models\InterLabDetalle;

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
        'empleado_id',
        'NroExamen'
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
        'clave_e' => 'integer',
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
    public function plantilla()
    {
        return $this->belongsTo(ExamenPlantilla::class, 'clave_e', 'IdExamenPlantilla');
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

    public function scopeExcludeConfidenciales($query)
    {
        return $query->join('ExamenPlantillas as plantilla', 'plantilla.IdExamenPlantilla', 'Examenes.clave_e')
            ->where('plantilla.Confidencial', false);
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

    public static function generateToAuditoriaFromCache(Collection $examenesPorIdOl)
    {
        $new_areas = $examenesPorIdOl->mapWithKeys(function ($examenes, $key) {
            return [
                $key => $examenes->map(function ($examen) {
                    return parent::generateToAuditoriaExamen($examen->toArray());
                })
            ];
        });

        return $new_areas;
    }

    public static function generateToAuditoriaExamen(array $examen)
    {
        $remove = ['empleado', 'area_laboratorio'];
        $examen = leftJoinKeysInArray($examen, $remove);
        $examen = removeNullFromArray($examen);

        $examen['subexamenes'] = collect($examen['subexamenes'])->map(function ($subexam) {
            return parent::generateToAuditoriaExamen($subexam);
        });
        $examen['pruebas'] = collect($examen['pruebas'])->map(function ($prueba) {
            $prueba = removeNullFromArray($prueba);
            return leftJoinKeysInArray($prueba, ['parentvalrefdet', 'DatosCombo']);
        });

        return $examen;
    }
    public static function convertToArray($examen)
    {
        $temp_exam = [];
        if ($examen->IdExamen) {
            $temp_exam['IdExamen'] = $examen->IdExamen;
        }
        if ($examen->IdOrdenLaboratorio) {
            $temp_exam['IdOrdenLaboratorio'] = $examen->IdOrdenLaboratorio;
        }
        if ($examen->Descripcion) {
            $temp_exam['Descripcion'] = $examen->Descripcion;
        }
        if ($examen->Comentarios) {
            $temp_exam['Comentarios'] = $examen->Comentarios;
        }
        if ($examen->FechaCreacion) {
            $temp_exam['FechaCreacion'] = $examen->fecha_creacion_text;
        }
        if ($examen->IdAreaLaboratorio) {
            $temp_exam['IdAreaLaboratorio'] = $examen->IdAreaLaboratorio;
        }
        if ($examen->IdEmpleadoValido) {
            $temp_exam['IdEmpleadoValido'] = $examen->IdEmpleadoValido;
        }
        if ($examen->FechaValidacion) {
            $temp_exam['FechaValidacion'] = $examen->FechaValidacion;
        }
        if ($examen->HoraValidacion) {
            $temp_exam['HoraValidacion'] = $examen->HoraValidacion;
        }
        if ($examen->FechaTomaPrueba) {
            $temp_exam['FechaTomaPrueba'] = $examen->FechaTomaPrueba;
        }
        if ($examen->HoraTomaPrueba) {
            $temp_exam['HoraTomaPrueba'] = $examen->HoraTomaPrueba;
        }
        if ($examen->TipoMuestra) {
            $temp_exam['TipoMuestra'] = $examen->TipoMuestra;
        }
        if ($examen->examen_id) {
            $temp_exam['examen_id'] = $examen->examen_id;
        }
        if ($examen->clave_e) {
            $temp_exam['clave_e'] = $examen->clave_e;
        }
        if ($examen->FechaVerificacion) {
            $temp_exam['FechaVerificacion'] = $examen->FechaVerificacion;
        }
        if ($examen->empleado_id) {
            $temp_exam['empleado_id'] = $examen->empleado_id;
        }
        if (count($examen->subexamenes) > 0) {
            $temp_exam['subexamenes'] = [];
            foreach ($examen->subexamenes as $key => $sub_exam) {
                $temp_subexam = self::convertToArray($sub_exam);
                array_push($temp_exam['subexamenes'], $temp_subexam);
            }
        }
        if ($examen->pruebas) {
            $temp_exam['pruebas'] = [];
            foreach ($examen->pruebas as $key => $prueba) {
                $temp_prueba = $prueba->toArray();
                $temp_prueba = removeNullFromArray($temp_prueba);
                unset($temp_prueba['parentvalrefdet']);
                unset($temp_prueba['DatosCombo']);
                array_push($temp_exam['pruebas'], $temp_prueba);
            }
        }

        return $temp_exam;
    }

    public function interfaz_fetch(){

    }
}
