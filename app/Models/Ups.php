<?php

namespace App\Models;

class Ups extends ModelBase
{
    protected $table = 'tmp_ups';

    protected $primaryKey = 'IdUps';

    public $timestamps = false;

    protected $fillable = [
        'Codigo',
        'Nombre',
        'Nivel',
        'Padre',
        'Descripcion',
    ];

    public function subUps()
    {
        return $this->hasMany(Ups::class, 'Padre', 'Codigo');
    }

    public function children()
    {
        return $this->subUps()->with('children');
    }

    public function parent()
    {
        return $this->belongsTo(Ups::class, 'Padre', 'Codigo');
    }
}
