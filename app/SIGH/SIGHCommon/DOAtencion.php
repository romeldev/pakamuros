<?php

namespace App\SIGH\SIGHCommon;

class DOAtencion extends ModelSIGH {

    protected $table = 'Atenciones';
    protected $primaryKey = 'IdAtencion';

    protected $fillable = [
        //'PisoDomicilio',
        'HoraIngreso',
        'FechaIngreso',
        'IdTipoServicio',
        'IdPaciente',
        'IdAtencion',
        'IdTipoCondicionALEstab',
        'FechaEgresoAdministrativo',
        'IdCamaEgreso',
        'IdCamaIngreso',
        'IdServicioEgreso',
        'IdTipoAlta',
        'IdCondicionAlta',
        'IdTipoEdad',
        'IdOrigenAtencion',
        'IdDestinoAtencion',
        'HoraEgresoAdministrativo',
        'IdTipoCondicionAlServicio',
        'HoraEgreso',
        'FechaEgreso',
        'IdMedicoEgreso',
        'Edad',
        'IdEspecialidadMedico',
        'IdMedicoIngreso',
        'IdServicioIngreso',
        'IdTipoGravedad',
        'IdCuentaAtencion',
        //'IdComprobantePago',
        'IdFormaPago',
        'idFuenteFinanciamiento',
        'IdEstadoAtencion',
        'EsPacienteExterno',
        'idSunasaPacienteHistorico'
        //'RecomendacionesyTratamiento',
        //'Pronostico',
        //'EnfermedadActual'
    ];

    public static function Modificar()
    {
        dd('DOAtencion.php Modificar');
    }
}