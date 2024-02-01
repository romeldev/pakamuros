<?php

namespace Modules\Common\Models;

use App\Models\ModelBase;
use Illuminate\Support\Facades\DB;

class CatalogoProfesion  extends ModelBase
{
    protected $table = 'CatalogoProfesiones'; 

    protected $primaryKey = 'IdProfesion';

    public $timestamps = false;

    protected $fillable = [
        'IdProfesion',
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
                'value' => $item->IdProfesion,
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
        $this->IdProfesion = $request->IdProfesion;
        $this->IdColegio = $request->IdColegio;
        $this->Descripcion = $request->Descripcion;
        $this->CodigoSis = $request->CodigoSis;
        $this->CodigoRefcon = $request->CodigoRefcon;
        $this->EsMedica = $request->EsMedica;

        DB::unprepared('SET IDENTITY_INSERT '.CatalogoProfesion::tableName().' ON');
        $this->save();
        DB::unprepared('SET IDENTITY_INSERT '.CatalogoProfesion::tableName().' OFF');
        // dd('especialidad', $this->toArray());
        return $this;
    }

    public function deleteData()
    {
        $this->delete();
        return true;
    }
}
