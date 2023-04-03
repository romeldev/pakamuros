<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelBase;
use App\SIGH\Models\Maestra\TipoAlta;
use App\SIGH\Models\Maestra\CondicionAlta;
use App\SIGH\Models\Maestra\DestinoAtencion;

class Alta extends ModelBase {

    protected $table = 'altas';

    protected $primaryKey = 'IdAlta';

    public $timestamps = false;

    protected $fillable = [
        'IdAtencion',
        'IdDestino',
        'IdTipo',
        'IdCondicion',
        'IdMedico',
        'Fecha',
        'Pronostico',
        'OpQuirurgicas',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdDestino' => 'integer',
        'IdTipo' => 'integer',
        'IdCondicion' => 'integer',
        'IdMedico' => 'integer',
        'Fecha' => 'datetime',
    ];

    public function getDiasInternadosAttribute() {
        $fechaIngreso = $this->IdAtencion? $this->atencion->FechaIngreso: null;

        if($fechaIngreso){
            return $this->Fecha->diffInDays($fechaIngreso).' dias';
        }
        return '---';
    }

    public function atencion() {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }

    public function tipo() {
        return $this->belongsTo(TipoAlta::class, 'IdTipo', 'IdTipoAlta')->withDefault();
    }

    public function condicion() {
        return $this->belongsTo(CondicionAlta::class, 'IdTipo', 'IdCondicionAlta')->withDefault();
    }

    public function destino() {
        return $this->belongsTo(DestinoAtencion::class, 'IdDestino', 'IdDestinoAtencion')->withDefault();
    }

    public function medico() {
        return $this->belongsTo(Medico::class, 'IdMedico', 'IdMedico')->withDefault();
    }
}
