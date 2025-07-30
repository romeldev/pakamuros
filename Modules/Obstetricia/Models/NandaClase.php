<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;

class NandaClase extends ModelBase {

    protected $table = 'enf_nanda_clases';

    protected $primaryKey = 'IdClase';

    public $timestamps = false;

    protected $fillable = [
        'IdDominio',
        'Nombre',
        'Descripcion',
    ];

    protected $casts = [
        'IdDominio' => 'integer',
    ];

    public function nandaDominio()
    {
        return $this->belongsTo(NandaDominio::class, 'IdDominio', 'IdDominio');
    }

    public function nandaDiagnosticos()
    {
        return $this->hasMany(NandaDiagnostico::class, 'IdClase', 'IdClase');
    }

  
    public function diagnosticos()
    {
        return $this->hasManyThrough(Diagnostico::class, NandaDiagnostico::class, 'IdClase', 'IdDiagnostico', 'IdClase', 'IdDiagnostico');
    }
}

