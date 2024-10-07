<?php

namespace Modules\Laboratorio\Models\v1;

use Illuminate\Database\Eloquent\Collection;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use App\Models\ModelBase;
use App\User;
use DateTimeInterface;

class Examen extends ModelBase
{
    protected $table = 'SISJAEN.dbo.Examenes';
    protected $primaryKey = 'IdExamen';
    public $timestamps = false;

    protected $fillable = [
        'IdOrdenLaboratorio',
        'IdAreaLaboratorio',
        'Descripcion',
        'Comentarios',
        'FechaValidacion',
        'HoraValidacion',
        'IdEmpleadoValido',
        'FechaVerificacion',
        'IdEmpleadoVerifico',
        'FechaTomaPrueba',
        'HoraTomaPrueba',
        'TipoMuestra',
        'examen_id',
        'child',
        'prioridad',
        'custom_view',
        'clave_e',
        'empleado_id',
        'NroExamen',
    ];

    protected $casts = [
        'HoraTomaPrueba'        => 'datetime:H:i',
        'child'                 => 'boolean',
        'examen_id'             => 'integer',
        'IdOrdenLaboratorio'    => 'integer',
        'IdAreaLaboratorio'     => 'integer',
        'empleado_id'           => 'integer',
        'clave_e'               => 'integer',
        'NroExamen'             => 'integer',
        'FechaVerificacion'     => 'datetime',
        'FechaCreacion'         => 'datetime'
    ];

    public function scopeHaventParent($query)
    {
        return $query->whereNull('Examenes.examen_id');
    }

    public function scopeHaventCustomView($query)
    {
        return $query->whereNull('Examenes.custom_view');
    }

    public function scopeHaveCustomView($query)
    {
        return $query->whereNotNull('Examenes.custom_view');
    }

    public function scopeHaventConfidenciales($query)
    {
        // return $query->join('ExamenPlantillas as plantilla', 'plantilla.IdExamenPlantilla', 'Examenes.clave_e')
        //     ->where('plantilla.Confidencial', false);
        return $query->whereHas('plantilla', function ($q) {
            $q->where('Confidencial', false);
        });
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('Prioridad', 'DESC');
    }

    public function orden()
    {
        return $this->belongsTo(Orden::class, 'IdOrdenLaboratorio', 'IdOrdenLaboratorio');
    }

    public function area()
    {
        return $this->belongsTo(Area::class, 'IdAreaLaboratorio', 'IdAreaLaboratorio');
    }

    public function plantilla()
    {
        return $this->belongsTo(ExamenPlantilla::class, 'clave_e');
    }

    public function pruebas()
    {
        return $this->hasMany(Prueba::class, 'IdExamen', 'IdExamen')->orderBy('Orden', 'asc');
    }

    public function registro()
    {
        return $this->belongsTo(User::class, 'empleado_id')->withDefault();
    }

    public function valido()
    {
        return $this->belongsTo(User::class, 'IdEmpleadoValido')->withDefault();
    }

    public function verifico()
    {
        return $this->belongsTo(User::class, 'IdEmpleadoVerifico')->withDefault();
    }

    public function childs()
    {
        return $this->hasMany(Examen::class, 'examen_id')->Ordered();
    }

    //deprecated
    public function subexamenes()
    {
        return $this->hasMany(Examen::class, 'examen_id')->Ordered();
    }

    public function servicioByCodigoSis()
    {
        return $this->hasOneThrough(
            CatalogoServicio::class,
            ExamenPlantilla::class,
            'IdExamenPlantilla',
            'codigoSIS',
            'clave_e',
            'codigo'
        );
    }

    public static function purgarDataParaAuditoria(Collection $examenesGropedByArea)
    {
        $new_areas = $examenesGropedByArea->mapWithKeys(function ($examenes, $key) {
            return [
                $key => $examenes->map(function ($examen) {
                    $examen->load('childs', 'pruebas');
                    return parent::generateToAuditoriaExamen($examen->toArray());
                })
            ];
        });

        return $new_areas;
    }

    public static function generateToAuditoriaExamen(array $examen)
    {
        $remove = ['empleado', 'area'];
        $examen = leftJoinKeysInArray($examen, $remove);
        $examen = removeNullFromArray($examen);

        if (isset($examen['childs']) && count($examen['childs']) > 0) {
            $examen['childs'] = collect($examen['childs'])->map(function ($subexam) {
                return parent::generateToAuditoriaExamen($subexam);
            });
        }

        if (isset($examen['pruebas'])) {
            $examen['pruebas'] = collect($examen['pruebas'])->map(function ($prueba) {
                $prueba = removeNullFromArray($prueba);
                return leftJoinKeysInArray($prueba, ['parentvalrefdet', 'DatosCombo']);
            });
        }

        return $examen;
    }

    public static function saveData(int $IdPlantilla, int $IdOrden, $ParentId = null, int $NroExamen = 1): Self
    {
        $plantilla = ExamenPlantilla::find($IdPlantilla);
        //1._ save examen
        $examen = new Examen();
        $examen->IdOrdenLaboratorio = $IdOrden;
        $examen->IdAreaLaboratorio  = $plantilla['IdAreaLaboratorio'];
        $examen->Descripcion        = $plantilla['Descripcion'];
        $examen->child              = $plantilla['child'];
        $examen->prioridad          = $plantilla['prioridad'];
        $examen->custom_view        = $plantilla['custom_view'];
        $examen->clave_e            = $plantilla['IdExamenPlantilla'];
        $examen->empleado_id        = auth()->id();
        $examen->examen_id          = $ParentId;
        $examen->NroExamen          = $NroExamen;
        $examen->save();
        //2._ save pruebas
        if ($plantilla['child']) {
            $pruebas = $plantilla->pruebasPlantilla->map(function ($prueba) {
                return new Prueba([
                    'Descripcion' => $prueba->Descripcion,
                    'Orden' => $prueba->pivot->orden,
                    'Medida' => $prueba->Medida,
                    'TieneValorReferencial' => $prueba->TieneValorReferencial,
                    'EsPlantilla' => false,
                    'TipoValorReferencial' => $prueba->TipoValorReferencial,
                    'MinimoValorReferencial' => $prueba->MinimoValorReferencial,
                    'MaximoValorReferencial' => $prueba->MaximoValorReferencial,
                    'Metodo' => $prueba->Metodo,
                    'TipoCampo' => $prueba->TipoCampo,
                    'DatosCombo' => $prueba->DatosCombo,
                    // 'clave_p' => $prueba->IdPruebaPlantilla,
                    'IdPlantilla' => $prueba->IdPruebaPlantilla,
                    'tiene_val_ref_det' => $prueba->TieneValRefDet,
                    'val_ref_det' => $prueba->ValRefDet,
                    'adicional' => $prueba->Adicional,
                    'ClaveInterfazado' => $prueba->ClaveInterfazado,
                    'CodigoInterno' => $prueba->CodigoInterno,
                ]);
            });
            $examen->pruebas()->saveMany($pruebas);
        } else {
            $childrens = $plantilla->childrens;
            foreach ($childrens as $key => $child) {
                Self::saveData($child['IdExamenPlantilla'], $IdOrden, $examen->IdExamen);
            }
        }

        //3._ save audit
        $audBody = [];
        $audBody['clave_e'] = $examen->clave_e;
        $audBody['IdOrdenLaboratorio'] = $examen->IdOrdenLaboratorio;
        $json = json_encode($audBody);
        auditStore($examen, 'REGISTRO', $examen->IdExamen, $json);
        return $examen;
    }
}
