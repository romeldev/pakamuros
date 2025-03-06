<?php

namespace Modules\Common\Models;

use App\Models\ModelBase;
use Modules\Refcon\Models\Maestro\Profesion as ProfesionRefcon;

class CatalogoEspecialidad extends ModelBase {

    protected $table = 'CatalogoEspecialidades';

    protected $primaryKey = 'IdEspecialidad';

    public $timestamps = false;

    protected $fillable = [
        'Descripcion',
        'IdEspecialidadSis',
        'CodigoProfesionRefcon',
    ];

    protected $casts = [
        'IdEspecialidadSis' => 'string',
        'CodigoProfesionRefcon' => 'string',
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

    public function profesionRefcon()
    {
        return $this->belongsTo(ProfesionRefcon::class, 'CodigoProfesionRefcon', 'Codigo')->withDefault();
    }

    public function saveData($request)
    {
        $this->Descripcion = $request->Descripcion;
        $this->IdEspecialidadSis = $request->IdEspecialidadSis;
        $this->CodigoProfesionRefcon = $request->CodigoProfesionRefcon;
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
