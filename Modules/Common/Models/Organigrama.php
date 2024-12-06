<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organigrama extends ModelSIGH
{
    protected $table = 'SIGH.dbo.Organigrama'; // Asegúrate de que el nombre de la tabla sea correcto

    protected $connection = 'sigh';
    protected $primaryKey = 'IdNodo';

    protected $fillable = [

        'Nombre',
        'IdTipoArea',
        'IdPadre',
    ];

    protected $casts = [
        'IdNodo' => 'integer',
        'IdTipoArea' => 'integer',
        'IdPadre'  => 'integer',
    ];

    public function scopeDisplaySelect($builder, $tipoArea = null)
    {
        // Si se pasa un tipo de área, filtra los resultados por IdTipoArea
        if ($tipoArea) {
            $builder->where('IdTipoArea', $tipoArea);
        }

        // Devuelve la transformación de los datos
        return $builder->get()->transform(function ($item) {
            return [
                'IdNodo' => $item->IdNodo,
                'Descripcion'  => $item->Nombre,
                // 'IdTipoArea' => $item->IdTipoArea,  // Asegúrate de incluir el IdTipoArea para el filtrado
            ];
        });
    }

    public function saveData($request)
    {
        // Asigna la descripción al modelo
        $this->Nombre = $request->Nombre;
        $this->IdTipoArea = $request->IdTipoArea;
        $this->IdPadre = $request->IdPadre;

        // Guarda el modelo (esto maneja tanto la creación como la actualización)
        $this->save();

        return $this;
    }
    public function deleteData(){
        return $this->delete();
    }

    /**
     * Relación con el tipo de área (TipoArea).
     * Un nodo pertenece a un tipo de área.
     */
    public function tipoArea(): BelongsTo
    {
        return $this->belongsTo(TipoArea::class, 'IdTipoArea', 'IdTipoArea');
    }
    /**
     * Relación con el nodo padre.
     * Un nodo puede tener un nodo padre.
     */
    public function padre(): BelongsTo
    {
        return $this->belongsTo(self::class, 'IdPadre', 'IdNodo');
    }
    /**
     * Relación con los nodos hijos.
     * Un nodo puede tener muchos nodos hijos.
     */
    public function hijos(): HasMany
    {
        return $this->hasMany(self::class, 'IdPadre', 'IdNodo');
    }

    public function empleados()
    {
        return $this->hasMany(Empleado::class, 'IdAreaTrabajo', 'IdNodo');  // Relación inversa
    }
    // La relación muchos a muchos con Empleado
    public function empleadosArea()
    {
        return $this->belongsToMany(Empleado::class, 'EmpleadoLugarTrabajoArea', 'IdAreaTrabajo', 'EmpleadoId');
    }
}
