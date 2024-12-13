<?php

namespace Modules\Common\Models;

use App\SIGH\Models\Common\Diagnostico;
use Illuminate\Database\Eloquent\Model;

class TipoDiagnostico extends Model
{
    protected $table = 'HisTiposActividad'; // Asegúrate de que el nombre de la tabla sea correcto

    protected $primaryKey = 'Id';
    public $timestamps = false;
    protected $fillable = [
        'Tipo',
        'Descripcion',
    ];

    protected $casts = [
        'Id' => 'integer',
        // 'Descripcion'  => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->Id,
                'text'  => $item->Descripcion,
            ];
        });
    }
    public function saveData($request)
    {
        // Asigna la descripción al modelo
        $this->Tipo = $request->Tipo;
        $this->Descripcion = $request->Descripcion;

        // Guarda el modelo (esto maneja tanto la creación como la actualización)
        $this->save();

        return $this;
    }
    public function deleteData()
    {
        $this->delete();
        return true;
    }
    // Relación inversa con Diagnosticos
    public function diag()
    {
        return $this->hasMany(Diagnostico::class, 'TipoDx', 'Id');
    }
}
