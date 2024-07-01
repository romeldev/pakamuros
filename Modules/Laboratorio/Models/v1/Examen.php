<?php

namespace Modules\Laboratorio\Models\v1;

use App\SIGH\Models\Facturacion\CatalogoServicio;
use App\Models\ExamenPlantilla;
use App\Models\ModelBase;
use App\User;

class Examen extends ModelBase
{
    protected $table = 'Examenes';
    protected $primaryKey = 'IdExamen';
    public $timestamps = false;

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
        'FechaVerificacion'     => 'datetime:d-m-Y h:i A',
        'FechaCreacion'         => 'datetime:d-m-Y h:i A'
    ];

    public function scopeHaventParent($query)
    {
        return $query->whereNull('examen_id');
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
        return $this->hasMany(Prueba::class, 'IdExamen', 'IdExamen')->orderBy('Orden', 'desc');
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

    public function servicioByCodigoSis(){
        return $this->hasOneThrough(
            CatalogoServicio::class,
            ExamenPlantilla::class,
            'IdExamenPlantilla',
            'codigoSIS',
            'clave_e',
            'codigo'
        );
    }
}
