<?php

namespace App\Models\ConsultaExterna;

use Illuminate\Database\Eloquent\Model;

class AtencionCEView extends Model
{
    /**
     * Indica si el modelo tiene marcas de tiempo.
     *
     * @var bool
     */

    public $timestamps = false;

    /**
     * Tabla asociada con el modelo.
     *
     * @var string
     */

    protected $table = 'v_atenciones_ce';

    /**
     * PrimaryKey asociada con la tabla.
     *
     * @var string
     */

    protected $primaryKey = 'IdAtencionMain';

    /**
     * Nombre de conexion del modelo.
     *
     * @var string
     */
    protected $connection = 'sqlsrv_sigh';

    protected $fillable = [
        "IdPaciente",
        "IdAtencionMain",
        "NroCuenta",
        "ApellidoPaterno",
        "ApellidoMaterno",
        "PrimerNombre",
        "SegundoNombre",
        "NombreCompleto",
        "NroHistoriaClinicaMain",
        "FichaFamiliar",
        "FecNacim",
        "FechaIngreso",
        "HoraIngreso",
        "HoraEgreso",
        "ServicioIngreso",
        "Edad",
        "IdCita",
        "IdTipoNumeracion",
        "IdServicioIngreso",
        "IdMedicoIngreso",
        "TipoNumeracion",
        "idEstadoAtencion",
        "IdFormaPago",
        "GeneraPago",
        "idEspecialidad",
        "EpsPorcentaje",
        "TipoFinanciamiento",
        "idAtencion",
        "NroHistoriaClinica",
        "CitaDniMedicoJamo",
        "CitaFecha",
        "CitaMedico",
        "CitaServicioJamo",
        "CitaIdServicio",
        "CitaMotivo",
        "CitaExamenClinico",
        "CitaDiagMed",
        "CitaExClinicos",
        "CitaTratamiento",
        "CitaObservaciones",
        "CitaFechaAtencion",
        "CitaIdUsuario",
        "TriajeEdad",
        "TriajePresion",
        "TriajeTalla",
        "TriajeTemperatura",
        "TriajePeso",
        "TriajeFecha",
        "TriajeIdUsuario",
        "TriajePulso",
        "TriajeFrecRespiratoria",
        "CitaAntecedente",
        "TriajePerimCefalico",
        "TriajeFrecCardiaca",
        "TriajeOrigen",
        "TriajePerimAbdominal",
        "TriajeSaturacionOxigeno",
        "CondicionMaterna",
        "NombreMedico",
        "IdEstadoCita",
        "EstadoCita",
        "IdTipoEdad",
        "TipoEdad",
        "FechaAtencion",
        "HoraAtencion",
        "antecedentes",
        "antecedAlergico",
        "antecedObstetrico",
        "antecedQuirurgico",
        "antecedFamiliar",
        "antecedPatologico",
        "madreDNI",
        "madreApellidoPaterno",
        "madreApellidoMaterno",
        "madrePrimerNombre",
        "madreSegundoNombre",
        "NroOrdenHijo",
        "FNacimientoCalculada",
        "IdSiaSis",
        "SisCodigo"
    ];
}
