<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;

// Tabla 2. Deatlle de cada paquete
class EscalaCaidaDetalle extends ModelBase
{
    protected $table = 'EscalaCaidaDetalle';

    public $timestamps = false;

    protected $fillable = [

        // Para Downton - ADULTOS
        'IdEscalaCaida',

        'nombreDownton',
        'caidasPreviasDownton',
        'usoMedicamentosDownton',
        'deficitSensorialDownton',
        'estadoMentalDownton',
        'deambulacionDownton',
        'puntajeTotalDownton',
        'comentarioDownton',

        // Para Norton - ADULTOS
        'nombreNorton',
        'condicionFisicaNorton',
        'estadoMentalNorton',
        'actividadNorton',
        'movilidadNorton',
        'incontinenciaNorton',
        'puntajeTotalNorton',
        'comentarioNorton',

        // Para Humpy Dumpty - Pediatricos
        'nombreHumpty',
        'diagnosticoHumpty',
        'deterioroCognitivoHumpty',
        'factoresAmbientalesHumpty',
        'cirugiaSedacionHumpty',
        'medicacionHumpty',
        'puntajeTotalHumpty',
        'comentarioHumpty',

        // Para Humpy Braden Q - Pediatricos
        'nombreBraden',
        'movilidadBraden',
        'actividadBraden',
        'percepcionSensorialBraden',
        'humedadBraden',
        'friccionCizaBraden',
        'nutricionBraden',
        'perfusionBraden',
        'puntajeTotalBraden',
        'comentarioBraden',
    ];

    public function escalaCaidaCabecera()
    {
        return $this->belongsTo(EscalaCaidaCabecera::class, 'IdEscalaCaida', 'IdEscalaCaida');
    }

}
