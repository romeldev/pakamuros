<?php

namespace Modules\Common\Models;

use App\Models\ModelBase;
use Illuminate\Support\Facades\DB;

class CatalogoEspecialidad  extends ModelBase
{
    protected $table = 'CatalogoEspecialidades'; 

    protected $primaryKey = 'IdEspecialidad';

    public $timestamps = false;

    protected $fillable = [
        'IdEspecialidad',
        'IdColegio',
        'Descripcion',
        'CodigoSis',
        'CodigoRefcon',
        'EsMedica',
    ];

    protected $casts = [
        'EsMedica' => 'boolean',
        'IdColegio' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdEspecialidad,
                'text'  => $item->Descripcion,
            ];
        });
    }

    public function colegio()
    {
        return $this->belongsTo(CatalogoColegio::class, 'IdColegio', 'IdColegio')->withDefault();
    }

    public function saveData($request)
    {
        $this->IdEspecialidad = $request->IdEspecialidad;
        $this->IdColegio = $request->IdColegio;
        $this->Descripcion = $request->Descripcion;
        $this->CodigoSis = $request->CodigoSis;
        $this->CodigoRefcon = $request->CodigoRefcon;
        $this->EsMedica = $request->EsMedica;

        DB::unprepared('SET IDENTITY_INSERT '.CatalogoEspecialidad::tableName().' ON');
        $this->save();
        DB::unprepared('SET IDENTITY_INSERT '.CatalogoEspecialidad::tableName().' OFF');
        // dd('especialidad', $this->toArray());
        return $this;
    }

    public function deleteData()
    {
        $this->delete();
        return true;
    }
}
