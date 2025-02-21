<?php

namespace Modules\Common\Models;

use App\Models\ModelBase;
use Illuminate\Support\Facades\DB;

class HisProfesion  extends ModelBase
{
    protected $table = 'HisProfesiones'; 

    protected $primaryKey = 'IdProfesion';

    public $timestamps = false;

    protected $fillable = [
        'IdProfesion',
        'IdColegio',
        'Descripcion',
    ];

    protected $casts = [
        'IdColegio' => 'integer',
        'IdProfesion' => 'integer',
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
        return $this->belongsTo(HisColegio::class, 'IdColegio', 'IdColegio')->withDefault();
    }

    public function saveData($request)
    {
        $this->IdProfesion = $request->IdProfesion;
        $this->IdColegio = $request->IdColegio;
        $this->Descripcion = $request->Descripcion;

        DB::unprepared('SET IDENTITY_INSERT '.HisProfesion::tableName().' ON');
        $this->save();
        DB::unprepared('SET IDENTITY_INSERT '.HisProfesion::tableName().' OFF');
        // dd('especialidad', $this->toArray());
        return $this;
    }

    public function deleteData()
    {
        $this->delete();
        return true;
    }
}
