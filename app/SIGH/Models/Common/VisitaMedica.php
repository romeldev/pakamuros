<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelBase;

class VisitaMedica extends ModelBase {

    protected $table = 'visitas_medicas';

    protected $primaryKey = 'IdVisitaMedica';

    public $timestamps = false;

    protected $fillable = [
        'IdAtencion',
        'IdEstancia',
        'IdServicio',
        'IdMedico',
        'Fecha',

        'Evolucion',
        'Subjetivo',
        'Apreciacion',
        'Plan',

        'Objetivo', // es el examen fisicoi
        'EFGeneral',
        'EFRespiratorio',
        'EFCardiovascular',
        'EFAbdomen',
        'EFNeurologico',
        'EFGenitouterino',
        'EFLocomotor',
        'Otros',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdServicio' => 'integer',
        'IdMedico' => 'integer',
        'Fecha' => 'datetime',
    ];

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'IdServicio', 'IdServicio')->withDefault();
    }

    public function medico()
    {
        return $this->belongsTo(Medico::class, 'IdMedico', 'IdMedico')->withDefault();
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function visitaDiagnosticos()
    {
        return $this->hasMany(visitaDiagnostico::class, 'IdVisitaMedica', 'IdVisitaMedica');
    }

    public function visitaRecetas()
    {
        return $this->hasMany(Receta::class, 'IdVisitaMedica', 'IdVisitaMedica');
    }
}
