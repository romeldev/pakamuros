<?php

namespace Modules\Common\Models;

use App\Models\ModelBase;

class CatalogoEspecialidad extends ModelBase {

    protected $table = 'CatalogoEspecialidades';

    protected $primaryKey = 'IdEspecialidad';

    public $timestamps = false;

    protected $fillable = [
        'Descripcion',
        'IdEspecialidadSis',
        'IdEspecialidadRefcon',
    ];

    protected $casts = [
        'IdEspecialidadSis' => 'string',
        'IdEspecialidadRefcon' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdEspecialidad,
                'text'  => $item->Descripcion
            ];
        });
    }

    public function saveData($request)
    {
        $this->Descripcion = $request->Descripcion;
        $this->IdEspecialidadSis = $request->IdEspecialidadSis;
        $this->IdEspecialidadRefcon = $request->IdEspecialidadRefcon;
        $this->save();
        // dd('CatalogoEspecialidad', $this->toArray());
        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
        return true;
    }
}
