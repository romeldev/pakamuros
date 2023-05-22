<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;

class NocClase extends ModelBase {

    protected $table = 'enf_noc_clases';

    protected $primaryKey = 'IdClase';

    public $timestamps = false;

    protected $fillable = [
        'IdDominio',
        'Nombre',
        'Codigo',
        'Descripcion',
    ];

    protected $casts = [
        'IdDominio' => 'integer',
    ];

    public function nocDominio()
    {
        return $this->belongsTo(NocDominio::class, 'IdDominio', 'IdDominio');
    }

    public function nocResultados()
    {
        return $this->hasMany(NocResultado::class, 'IdClase', 'IdClase');
    }
}

