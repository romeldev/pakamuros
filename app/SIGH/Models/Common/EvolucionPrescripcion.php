<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelBase;

class EvolucionPrescripcion extends ModelBase {

    protected $table = 'evolucion_prescripciones';

    protected $primaryKey = 'IdPrescripcion';

    public $timestamps = false;

    const TIPO_DIETA = 1;

    const TIPO_MEDICAMENTOS = 2;

    const TIPO_PROCEDIMIENTOS = 3;

    protected $fillable = [
        'IdEvolucion',
        'Descripcion',
        'Tipo',
    ];

    protected $casts = [
        'Tipo' => 'integer',
        'IdEvolucion' => 'integer',
        'Descripcion' => 'array',
    ];

    public static function tipos()
    {
        return collect([
            (object) ['value' => self::TIPO_DIETA, 'text' => 'Dieta'],
            (object) ['value' => self::TIPO_MEDICAMENTOS, 'text' => 'Medicamentos'],
            (object) ['value' => self::TIPO_PROCEDIMIENTOS, 'text' => 'Procedimientos']
        ]);
    }

    public function getTipoTextAttribute()
    {
        $item = self::tipos()->firstWhere('value', $this->Tipo);
        return $item? $item->text : '';
    }

    public function evolucion()
    {
        return $this->belongsTo(Evolucion::class, 'IdEvolucion', 'IdEvolucion')->withDefault();
    }
}
