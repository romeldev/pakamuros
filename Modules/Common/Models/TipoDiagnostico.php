<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Diagnostico;

class TipoDiagnostico extends ModelSIGH
{
    protected $table = 'SIGH.dbo.TipoDiagnostico'; // Asegúrate de que el nombre de la tabla sea correcto
    protected $connection = 'sigh';
    protected $primaryKey = 'IdTipoDiagnostico';

    protected $fillable = [
        'Codigo',
        'Descripcion',
    ];

    protected $casts = [
        'IdTipoDiagnostico' => 'integer',
        // 'Descripcion'  => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoDiagnostico,
                'text'  => $item->Descripcion,
            ];
        });
    }
    public function saveData($request)
    {
        // Asigna la descripción al modelo
        $this->Codigo = $request->Codigo;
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
        return $this->hasMany(Diagnostico::class, 'TipoDx', 'IdTipoDiagnostico');
    }
}
