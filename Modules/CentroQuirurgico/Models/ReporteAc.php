<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class ReporteAc extends ModelBase
{
    protected $table = 'cqx_reportes_ac';

    public $primaryKey = 'IdReporteAc';
    
    public $timestamps = false;

    const TIPO_ANESTESIOLOGO = 'anestesiologo';

    const TIPO_CIRUJANO = 'cirujano';
    
    protected $fillable = [
        'TipoReporte',
        'IdSolicitudSop',
        'UltimoAnestEnSala',
        'IdUltimoAnestesiologo',
        'IdTipoAnestesiaAplicada',
        'Grafica',
        'Balance',
        'IdTipoRecuentoGasa',
        'RecuentoGasasObservacion',
        'NroDrenajeTabular',
        'OtrosDrenajes',
        'Induccion',
        'Mantenimiento',
        'RecuperacionPostAnestesica',
        'CondicionAbandonarSop',
        'Indicaciones',
        'IdDestinoPaciente',

        'HallazgosQuirurgicos',
        'ProcedimientoQuirurgico',
        'MuestraQuirurgica',
        'SolicitudPatologica',
        'ObservacionesCirujano',
    ];

    protected $casts = [
        'IdSolicitudSop' => 'integer',
        'UltimoAnestEnSala' => 'boolean',
        'IdUltimoAnestesiologo' => 'integer',
        'IdTipoAnestesiaAplicada' => 'integer',
        'IdTipoRecuentoGasa' => 'integer',
        'IdDestinoPaciente' => 'integer',

        'MuestraQuirurgica' => 'boolean',
    ];

    public function cirugias()
    {
        return $this->belongsToMany(Cirugia::class, 'cqx_reportes_ac_cirugias', 'IdReporteAc', 'IdCirugia')
            ->withPivot('Tipo', 'IdEstadoCirugia');
    }


    public function saveCirugias($data, $context)
    {

    }
}
