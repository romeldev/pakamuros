<?php

namespace Modules\Laboratorio\Models\v1;

use App\Models\ModelBase;

class ExamenPlantilla extends ModelBase
{
    protected $table = 'SISJAEN.dbo.ExamenPlantillas';
    protected $primaryKey = 'IdExamenPlantilla';
    public $timestamps = false;

    protected $fillable = [
        'Descripcion',
        'codigo',
        'Estado',
        'confidencial',
        'IdAreaLaboratorio',
        'ExamenPlantilla_id',
        'child',
        'prioridad',
        'automatico',
        'custom_view'
    ];

    protected $casts = [
        'child'              => 'boolean',
        'confidencial'       => 'boolean',
        'automatico'         => 'boolean',
        'IdAreaLaboratorio'  => 'integer',
        'ExamenPlantilla_id' => 'integer',
        'IdExamenPlantilla'  => 'integer',
        'parent_id'          => 'integer',
    ];

    public static function customViewsOpt()
    {
        return ['descripcion_resultado', 'p_antibiograma', 'p_urocultivo'];
    }

    public function scopeDisplaySelect($query)
    {
        return $query->orderBy('Descripcion')
            ->get()
            ->transform(function ($item) {
                return [
                    'value' => $item->IdExamenPlantilla,
                    'text'  => $item->CodigoNombre,
                    'disabled' => $item->Estado == 'Inactivo',
                ];
            });
    }

    public function scopeIsChild($query)
    {
        return $query->where('child', true);
    }

    public function scopeIsParent($query)
    {
        return $query->where('child', false);
    }

    public function scopeIsActive($query)
    {
        return $query->where('Estado', 'Activo');
    }

    public function scopeWhereDescripcion($query, $description)
    {
        return $query->whereRaw("Descripcion COLLATE Latin1_General_CI_AI LIKE ?", ["$description"]);
    }

    public function getCodigoNombreAttribute()
    {
        if (trim($this->codigo) == '') return $this->Descripcion;
        return "({$this->codigo}) {$this->Descripcion}";
    }

    public function getAllPruebasPlantillaAttribute()
    {
        return $this->pruebasPlantilla->merge($this->childrens->map(function ($child) {
            return $child->pruebasPlantilla;
        })->flatten());
    }

    public function parents()
    {
        return $this->belongsToMany(ExamenPlantilla::class, 'plantilla_plantilla', 'child_id', 'parent_id');
    }

    public function childrens()
    {
        return $this->belongsToMany(ExamenPlantilla::class, 'plantilla_plantilla', 'parent_id', 'child_id');
    }

    public function pruebasPlantilla()
    {
        return $this->belongsToMany(PruebaPlantilla::class, 'LabExamenPlantillaPruebaPlantilla', 'IdExamenPlantilla', 'IdPruebaPlantilla')
            ->withPivot('orden') // Incluimos la columna 'orden' de la tabla pivote
            ->orderBy('LabExamenPlantillaPruebaPlantilla.Orden');
    }

    public function area()
    {
        return $this->belongsTo(Area::class, 'IdAreaLaboratorio')->withDefault();
    }

    public function saveData($data)
    {
        $this->Descripcion = $data['Descripcion'];
        $this->codigo = $data['Codigo'];
        $this->Estado = $data['Activo'] ? 'Activo' : 'Inactivo';
        $this->confidencial = $data['Confidencial'];
        $this->IdAreaLaboratorio = $data['IdAreaLaboratorio'];
        $this->child = $data['Child'] ?? true;
        $this->prioridad = $data['Prioridad'];
        $this->automatico = $data['Automatico'];
        $this->custom_view = $data['CustomView'];
        $this->save();

        if (!$data['Child']) return $this;
        // DETALLE DE EXAMENES
        $this->parents()->sync($data['ParentsId']);
        $pruebas = collect($data['Pruebas']);
        $pruebas = $pruebas->mapWithKeys(function ($prueba, $key) {
            return [$prueba['IdPruebaPlantilla'] => ['Orden' => $key]];
        })->toArray();
        $this->pruebasPlantilla()->sync($pruebas);
        return $this;
    }
}
