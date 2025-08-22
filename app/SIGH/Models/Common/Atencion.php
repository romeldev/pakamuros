<?php

namespace App\SIGH\Models\Common;

use Carbon\Carbon;
use NumberFormatter;
use App\Models\ModelSIGH;
use Modules\Firma\Models\Doc;
use Modules\SISPRO\Models\Fua;
use App\SIGH\Models\Maestra\Edad;
use Modules\His\Models\HisAtencion;
use App\SIGH\Negocios\ReglasComunes;
use App\SIGH\Models\Maestra\Gravedad;
use App\SIGH\Models\Maestra\TipoAlta;
use Modules\Emergencia\Models\Triaje;
use Modules\His\Models\OtraActividad;
use App\SIGH\Models\Enfermeria\Visita;
use Modules\Caja\Models\FactOrdenBien;
use Modules\SISPRO\Models\FuaAtencion;
use App\SIGH\Models\SIS\SISFuaAtencion;
use Modules\Common\Models\AtencionFile;
use Modules\Laboratorio\Models\v1\Area;
use Modules\Common\Models\Interconsulta;
use Modules\Epidemio\Models\EpiPaciente;
use Modules\Laboratorio\Models\v1\Orden;
use App\SIGH\Models\Maestra\EstadoCuenta;
use App\SIGH\Models\Maestra\TipoServicio;
use Modules\Enfermeria\Models\SignoVital;
use Modules\Farmacia\Models\FarmPreVenta;
use Modules\Laboratorio\Models\v1\Examen;
use Modules\Laboratorio\Models\v1\Prueba;
use App\SIGH\Models\Maestra\CondicionAlta;
use App\SIGH\Models\Facturacion\PuntoCarga;
use App\SIGH\Models\Maestra\EstadoAtencion;
use App\SIGH\Models\Maestra\OrigenAtencion;
use App\SIGH\Models\Maestra\TipoReferencia;
use Modules\Refcon\Models\Contrareferencia;
use App\SIGH\Models\Maestra\ClasificacionDx;
use App\SIGH\Models\Maestra\DestinoAtencion;
use App\SIGH\Models\ConsultaExterna\TriajeCe;
use App\SIGH\Models\Facturacion\ServicioPago;
use Modules\Enfermeria\Models\NotaEnfermeria;
use Modules\Obstetricia\Models\NotaEnfermeria as NotaObstetricia;
use Modules\Reporte\Traits\ReporteHistoriaCe;
use App\SIGH\Models\Facturacion\OrdenServicio;
use App\SIGH\Models\Maestra\EstadoFacturacion;
use Modules\Emergencia\Models\EvolucionActual;
use App\SIGH\Models\ConsultaExterna\AtencionCe;
use Modules\Rehabilitacion\Models\OrdenTerapia;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use App\SIGH\Models\Facturacion\ServicioDespacho;
use App\SIGH\Models\Maestra\FuenteFinanciamiento;
use Modules\Common\Models\SolicitudProcedimiento;
use Modules\Emergencia\Models\HistoriaEmergencia;
use Modules\Laboratorio\Models\v1\ExamenPlantilla;
use Modules\ConsultaExterna\Models\AtencionMaterna;
use Modules\SISPRO\Models\Maestra\CondicionMaterna;
use Modules\ArchivoClinico\Models\SolicitudHistoria;
use App\SIGH\Models\Facturacion\ServicioFinanciamiento;
use App\SIGH\Models\Maestra\Establecimiento;
use Modules\ConsultaExterna\Models\AdmisionDiagnostico;
use Modules\Refcon\Models\Solicitud as SolicitudRefcon;
use Awobaz\Compoships\Database\Eloquent\Relations\HasOne;
use Modules\ConsultaExterna\Models\AdmisionProcedimiento;
use Modules\ConsultaExterna\Models\AtencionProcedimiento;
use Modules\Odonto\Models\Evaluacion as OdontoEvaluacion;
use Awobaz\Compoships\Database\Eloquent\Relations\HasMany;
use Awobaz\Compoships\Database\Eloquent\Relations\BelongsTo;
use Modules\AnatoPatologia\Models\Solicitudes;
use Modules\CentroQuirurgico\Models\Programacion as ProgramacionCqx;
use Modules\Enfermeria\Models\EscalaAtencion;
use Modules\Refcon\Models\RecibirReferenciaPaciente;
use Modules\Refcon\Models\Referencia;
use Modules\Reporte\Traits\ReporteTopico;
// use Modules\Topico\Models\DiagnosticoTopico;
use Modules\Topico\Models\MotivoTopico;
use Modules\Common\Models\Empleado as ModelsEmpleado;
use Modules\Refcon\Traits\ReferenciaAtencionBuilder;
use Modules\Rehabilitacion\Models\SesionTerapia;

class Atencion extends ModelSIGH
{
    use \Awobaz\Compoships\Compoships, ReporteHistoriaCe, ReporteTopico, ReferenciaAtencionBuilder;

    protected $table = 'SIGH.dbo.Atenciones';

    protected $primaryKey = 'IdAtencion';

    const TC_NUEVO = 1;

    const TC_REINGRESANTE = 2;

    const TC_CONTINUADOR = 3;

    const INTRA_MURAL = "I";
    const EXTRA_MURAL = "E";

    protected $fillable = [
        'IdCuentaAtencion',
        'IdPaciente',
        'Edad',
        'FechaIngreso',
        'HoraIngreso',
        'IdDestinoAtencion',
        'IdTipoCondicionAlServicio',
        'IdTipoCondicionALEstab',
        'IdServicioIngreso',
        'IdMedicoIngreso',
        'IdEspecialidadMedico',
        'IdMedicoEgreso',
        'FechaEgreso',
        'HoraEgreso',
        'IdOrigenAtencion',
        'FechaEgresoAdministrativo',
        'HoraEgresoAdministrativo',
        'IdCondicionAlta',
        'IdTipoAlta',
        'IdServicioEgreso',
        'IdCamaIngreso',
        'IdCamaEgreso',
        'IdTipoGravedad',
        'IdTipoEdad',
        'IdTipoServicio',
        'IdFormaPago',
        'idFuenteFinanciamiento',
        'idEstadoAtencion',
        'EsPacienteExterno',
        'idSunasaPacienteHistorico',
        'FyHInicioI',
        'FyHFinal',
        'idCondicionMaterna',
        'FechaProbableParto',
        'FechaParto',
        'AlturaUterina',
        'EdadGestacionalSemanas',
        'EdadGestacionalDias',
        'CondicionMaterna',
        'OrdenExterna',

        // (new)
        'IdFua',
        'IdCuentaOrigen',
        'IdTriajeIngreso',
        'IntraExtraMural',
        'Interconsulta',
        'IdOrdenTerapia'
    ];

    protected $casts = [
        'FechaIngreso' => 'date',
        'FechaEgreso' => 'date',
        'FechaUltimaMenstruacion' => 'date',
        'FechaProbableParto' => 'date',
        'FechaParto' => 'date',
        'FechaEgresoAdministrativo' => 'date',
        'IdPaciente' => 'integer',

        'IdDestinoAtencion' => 'integer',
        'IdTipoCondicionAlServicio' => 'integer',
        'IdTipoCondicionALEstab' => 'integer',
        'IdServicioIngreso' => 'integer',
        'IdMedicoIngreso' => 'integer',
        'IdEspecialidadMedico' => 'integer',
        'IdMedicoEgreso' => 'integer',

        'IdOrigenAtencion' => 'integer',

        'IdCondicionAlta' => 'integer',
        'IdTipoAlta' => 'integer',
        'IdServicioEgreso' => 'integer',
        'IdCamaIngreso' => 'integer',
        'IdCamaEgreso' => 'integer',
        'IdTipoGravedad' => 'integer',
        'IdTipoEdad' => 'integer',
        'IdCuentaAtencion' => 'integer',
        'IdTipoServicio' => 'integer',
        'IdFormaPago' => 'integer',
        'idFuenteFinanciamiento' => 'integer',
        'idEstadoAtencion' => 'integer',

        'idSunasaPacienteHistorico' => 'integer',
        'idCondicionMaterna' => 'integer',
        'IdFua' => 'integer',
        // 'EsPacienteExterno' => 'boolean',

        'CondEstab' => 'integer',
        'CondServ' => 'integer',
        'EdadGestacionalSemanas' => 'integer',
        'EdadGestacionalDias' => 'integer',
        'AlturaUterina' => 'float',
        'CondicionMaterna' => 'integer',
        'OrdenExterna' => 'boolean',

        // (new)
        'IdCuentaOrigen' => 'integer',
        'IdTriajeIngreso' => 'integer',
        'Interconsulta' => 'boolean',
        'IdOrdenTerapia' => 'integer',
    ];

    protected $appends = [
        'IdTipoFinanciamiento',
        'IdCuenta',
    ];

    public function getIdCondicionMaternaSisAttribute()
    {
        switch ($this->idCondicionMaterna) {
            case 1: // Gestante
                return 1;
            case 2: // Puerpera
                return 2;
            case 3: // Ninguna
                return 0;
            default:
                return 0;
        }
    }

    public function getEdadTextAttribute()
    {
        $IdTipoEdad = $this->IdTipoEdad;
        $Edad = $this->Edad;

        if ($IdTipoEdad == Edad::YEARS) {
            return "$Edad años";
        } else if ($IdTipoEdad == Edad::MONTHS) {
            return "$Edad meses";
        } else if ($IdTipoEdad == Edad::DAYS) {
            return "$Edad dias";
        } else if ($IdTipoEdad == Edad::HOURS) {
            return "$Edad horas";
        }
        return null;
    }

    public function getEdadAniosAttribute()
    {
        if ($this->IdTipoEdad == Edad::YEARS) {
            return $this->Edad;
        } else {
            return 0;
        }
    }

    public function getEdadYmdTextAttribute()
    {
        if (!$this->paciente->FechaNacimiento || !$this->FechaIngreso) return null;
        $diferencia = $this->paciente->FechaNacimiento->diff($this->FechaIngreso);
        return $diferencia->y . ' años ' . $diferencia->m . ' meses ' . $diferencia->d . ' días';
    }

    public static function tiposCondicion()
    {
        return collect([
            (object)['value' => self::TC_NUEVO, 'text' => 'Nuevo', 'abrev' => 'N'],
            (object)['value' => self::TC_REINGRESANTE, 'text' => 'Reingresante', 'abrev' => 'R'],
            (object)['value' => self::TC_CONTINUADOR, 'text' => 'Continuador', 'abrev' => 'C'],
        ]);
    }

    //    public function examen()
    //     {
    //         return $this->belongsTo(Examen::class, 'IdAtencion', 'id_atencion');
    //     }
    public function Orden()
    {
        return $this->belongsTo(Orden::class, 'id_atencion', 'IdAtencion');
    }
      public function responsable()
    {
        return $this->belongsTo(ModelsEmpleado::class, 'IdUsuario', 'IdEmpleado')->withDefault();
    }



    public function contrareferencia()
    {
        return $this->hasOne(Contrareferencia::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function referencia()
    {
        return $this->hasOne(Referencia::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function programacionCqx()
    {
        return $this->hasOne(ProgramacionCqx::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }


    public function atencionPrevia()
    {
        return $this->hasOne(self::class, 'IdPaciente', 'IdPaciente')
            ->whereIn('IdTipoServicio', [1, 2])
            ->whereColumn('FechaIngreso', '<=', 'atenciones.FechaIngreso')
            ->whereRaw("DATEDIFF(HOUR, FechaIngreso, atenciones.FechaIngreso) <= 12")
            ->orderByDesc('FechaIngreso');
    }


    // public static function obtenerAtencionPreviaConProgramacion($idAtencionActual)
    // {
    //     return self::from('SIGH.dbo.Atenciones as a1')
    //         ->join('SIGH.dbo.Atenciones as a2', 'a1.IdPaciente', '=', 'a2.IdPaciente')
    //         ->where('a2.IdAtencion', $idAtencionActual)
    //         ->whereIn('a1.IdTipoServicio', [1, 2])
    //         ->whereColumn('a1.FechaIngreso', '<=', 'a2.FechaIngreso')
    //        // ->whereRaw('DATEDIFF(HOUR, a1.FechaIngreso, a2.FechaIngreso) <= 12')
    //         // ->whereExists(function ($query) {
    //         //     $query->selectRaw(1)
    //         //         ->from('cqx_programaciones as p')
    //         //         ->whereColumn('p.IdAtencion', 'a1.IdAtencion');
    //         // })
    //         ->orderByDesc('a1.FechaIngreso')
    //         ->select('a1.*')
    //         ->first();
    // }
    public static function obtenerAtencionPreviaConProgramacion($idAtencionActual)
    {
        return self::from('SIGH.dbo.Atenciones as a1')
            ->join('SIGH.dbo.Atenciones as a2', 'a1.IdPaciente', '=', 'a2.IdPaciente')
            ->leftJoin('SISJAEN.dbo.cqx_programaciones as p', 'a1.IdAtencion', '=', 'p.IdAtencion')
            ->where('a2.IdAtencion', $idAtencionActual)
            ->whereIn('a1.IdTipoServicio', [1, 2])
            ->whereColumn('a1.FechaIngreso', '<=', 'a2.FechaIngreso')
            ->orderByRaw('CASE WHEN p.IdProgramacion IS NOT NULL THEN 1 ELSE 0 END DESC')
            ->orderByDesc('a1.FechaIngreso')
            ->select('a1.*')
            ->first();
    }

    public function getIdEstadoAttribute()
    {
        return $this->idEstadoAtencion;
    }

    public function setIdEstadoAttribute($value)
    {
        $this->attributes['idEstadoAtencion'] = $value;
    }


    public function getTipoCondicionALEstabAttribute()
    {
        $condicion = self::tiposCondicion()->firstWhere('value', $this->IdTipoCondicionALEstab);
        return $condicion;
    }

    public function getTipoCondicionAlServicioAttribute()
    {
        $condicion = self::tiposCondicion()->firstWhere('value', $this->IdTipoCondicionAlServicio);
        return $condicion;
    }

    public function scopeFindCuenta($query, $IdCuenta)
    {
        return $query->firstWhere('IdCuentaAtencion', $IdCuenta);
    }

    public static function findByCuenta($value)
    {
        return self::where('IdCuentaAtencion', $value)->first();
    }

    public function getIdTipoFinanciamientoAttribute()
    {
        return $this->IdFormaPago;
    }

    public function setIdTipoFinanciamientoAttribute($value)
    {
        $this->attributes['IdFormaPago'] = $value;
    }
    public function getConsumoServicioAttribute()
    {
        $formatter = new NumberFormatter('es_PE', NumberFormatter::CURRENCY);
        $total = 0.0;
        foreach ($this->ordenServicioConsumo as $consumoServicio) {
            $servicioDespacho = ServicioDespacho::where('idOrden', $consumoServicio->IdOrden)->get();
            foreach ($servicioDespacho as $despacho) {
                $total += floatval($despacho->Total);
            }
        }
        return $formatter->formatCurrency($total, 'PEN');
    }

    // public function getIdFuenteFinanciamientoAttribute()
    // {
    //     return $this->attributes['idFuenteFinanciamiento'];
    // }

    // public function setIdFuenteFinanciamientoAttribute($value)
    // {
    //     $this->attributes['idFuenteFinanciamiento'] = $value;
    // }

    public function escalas()
    {
        return $this->hasMany(EscalaAtencion::class, 'IdAtencion');
    }

    public function topicoMotivo()
    {
        return $this->hasOne(MotivoTopico::class, 'IdAtencion');
    }

    public function getIdCuentaAttribute()
    {
        return $this->IdCuentaAtencion;
    }

    public function setIdCuentaAttribute($value)
    {
        $this->attributes['IdCuentaAtencion'] = $value;
    }

    public function fuaAtencion()
    {
        return $this->belongsTo(Fua::class, 'IdFua', 'IdFua')->withDefault();
    }

    public function atencionOrigen()
    {
        return $this->belongsTo(Atencion::class, 'IdCuentaOrigen', 'IdCuentaAtencion')->withDefault();
    }

    public function fua()
    {
        return $this->hasOneThrough(Fua::class, FuaAtencion::class, 'IdAtencion', 'IdFua', 'IdAtencion', 'IdFua')->withDefault();
    }

    public function procedimientos()
    {
        return $this->hasMany(AtencionProcedimiento::class, 'IdAtencion', 'IdAtencion');
    }

    public function otrasActividades()
    {
        return $this->hasMany(OtraActividad::class, 'IdAtencion', 'IdAtencion');
    }

    public function hisAtencion()
    {
        return $this->hasOne(HisAtencion::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function admisionProcedimientos()
    {
        return $this->hasMany(AdmisionProcedimiento::class, 'IdAtencion', 'IdAtencion');
    }

    public function ordenesTerapias()
    {
        return $this->hasMany(OrdenTerapia::class, 'IdAtencion', 'IdAtencion');
    }

    public function sesionTerapia()
    {
        return $this->hasOne(OrdenTerapia::class, 'IdAtencion', 'IdAtencion');
    }
    public function sesionesTerapia()
    {
        return $this->hasMany(SesionTerapia::class, 'IdAtencion');
    }

    public function historiaEmergencia()
    {
        return $this->hasOne(HistoriaEmergencia::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function destinoAtencion()
    {
        return $this->belongsTo(DestinoAtencion::class, 'IdDestinoAtencion', 'IdDestinoAtencion')->withDefault();
    }

    public function tipoAlta()
    {
        return $this->belongsTo(TipoAlta::class, 'IdTipoAlta', 'IdTipoAlta')->withDefault();
    }
    public function condicionAlta()
    {
        return $this->belongsTo(CondicionAlta::class, 'IdCondicionAlta', 'IdCondicionAlta')->withDefault();
    }

    /*public function motivoEliminarAlta()
    {
        return $this->hasOne(AtencionMotivoEliminarAlta::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }*/
    public function motivoEliminarAlta()
    {
        return $this->hasMany(AtencionMotivoEliminarAlta::class, 'IdAtencion', 'IdAtencion');
    }

    public function movimientoHistoriaClinia()
    {
        return $this->hasOne(MovimientoHistoriaClinica::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function cita()
    {
        return $this->hasOne(Cita::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function atencionCe()
    {
        return $this->hasOne(AtencionCe::class, 'idAtencion', 'IdAtencion')->withDefault();
    }

    public function triajeCe()
    {
        return $this->hasOne(TriajeCe::class, 'idAtencion', 'IdAtencion')->withDefault();
    }

    // public function triajeIngreso()
    // {
    //     return $this->hasOne(Triaje::class, 'IdAtencion', 'IdAtencion')->withDefault();
    // }

    public function triajeIngreso()
    {
        return $this->belongsTo(Triaje::class, 'IdTriajeIngreso', 'IdTriaje')->withDefault();
    }

    public function signosVitalesEnf()
    {
        return $this->hasMany(SignoVital::class, 'IdAtencion', 'IdAtencion');
    }

    public function ultimosSignosVitalesEnf()
    {
        return $this->hasOne(SignoVital::class, 'IdAtencion', 'IdAtencion')->latest('Fecha')->withDefault();
    }

    public function primerSignosVitalesEnf()
    {
        return $this->hasOne(SignoVital::class, 'IdAtencion', 'IdAtencion')->oldest('Fecha')->withDefault();
    }

    public function origen()
    {
        return $this->belongsTo(OrigenAtencion::class, 'IdOrigenAtencion', 'IdOrigenAtencion')->withDefault();
    }

    public function origenAtencion()
    {
        return $this->belongsTo(OrigenAtencion::class, 'IdOrigenAtencion', 'IdOrigenAtencion')->withDefault();
    }

    public function estado()
    {
        return $this->belongsTo(EstadoAtencion::class, 'idEstadoAtencion', 'IdEstadoAtencion')->withDefault();
    }

    public function tipoEdad()
    {
        return $this->belongsTo(Edad::class, 'IdTipoEdad', 'IdTipoEdad')->withDefault();
    }

    public function tipoServicio()
    {
        return $this->belongsTo(TipoServicio::class, 'IdTipoServicio', 'IdTipoServicio')->withDefault();
    }

    public function gravedad()
    {
        return $this->belongsTo(Gravedad::class, 'IdTipoGravedad', 'IdTipoGravedad')->withDefault();
    }

    public function solicitudesProcedimientos()
    {
        return $this->hasMany(SolicitudProcedimiento::class, 'IdCuenta', 'IdCuentaAtencion');
    }

    // public function solici tudesProcedimientosCab()
    // {
    //     return $this->hasMany(SolicitudProcedimientoCab::class, 'IdCuenta', 'IdCuentaAtencion');
    // }

    public function recetas()
    {
        return $this->hasMany(Receta::class, 'idCuentaAtencion', 'IdCuentaAtencion');
    }

    public function camaIngreso()
    {
        return $this->belongsTo(Cama::class, 'IdCamaIngreso', 'IdCama')->withDefault();
    }

    public function camaEgreso()
    {
        return $this->belongsTo(Cama::class, 'IdCamaEgreso', 'IdCama')->withDefault();
    }

    public function visitas()
    {
        return $this->hasMany(Visita::class, 'IdCuentaAtencion', 'IdCuentaAtencion');
    }

    public function visitasMedicas()
    {
        return $this->hasMany(VisitaMedica::class, 'IdAtencion', 'IdAtencion');
    }

    public function odontoEvaluaciones()
    {
        return $this->hasMany(OdontoEvaluacion::class, 'cuenta_id', 'IdCuentaAtencion');
    }

    public function ultimaOdontoEvaluacion()
    {
        return $this->hasOne(OdontoEvaluacion::class, 'cuenta_id', 'IdCuentaAtencion')->latest('id')->withDefault();
    }

    public function recetaGrupos()
    {
        return $this->recetas()->with(['servicio', 'medico.empleado'])
            ->groupBy('idMedicoReceta')
            ->groupBy('idCuentaAtencion')
            ->groupBy('idServicioReceta')
            ->groupBy('FechaReceta')
            ->select(
                'idMedicoReceta',
                'idCuentaAtencion',
                'idServicioReceta',
                'FechaReceta'
            )
            ->orderBy('FechaReceta', 'desc')
            ->get();
    }

    public function tipoFinanciamiento()
    {
        return $this->belongsTo(TipoFinanciamiento::class, 'IdFormaPago', 'IdTipoFinanciamiento')->withDefault();
    }

    public function fuenteFinanciamiento()
    {
        return $this->belongsTo(FuenteFinanciamiento::class, 'idFuenteFinanciamiento', 'IdFuenteFinanciamiento')->withDefault();
    }

    public function datosAdicionales()
    {
        return $this->hasOne(AtencionDatosAdicionales::class, 'idAtencion', 'IdAtencion')->withDefault();
    }

    public function datosAdicionalesAlta()
    {
        return $this->hasOne(AtencionDatosAdicionalesAlta::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente')->withDefault();
    }

    public function epiPaciente(): BelongsTo
    {
        return $this->belongsTo(EpiPaciente::class, 'IdPaciente', 'IdPaciente')->withDefault();
    }

    // TODO: deprecated
    public function cuentaAtencion(): BelongsTo
    {
        return $this->belongsTo(CuentaAtencion::class, 'IdCuentaAtencion', 'IdCuentaAtencion')->withDefault();
    }

    public function cuenta(): BelongsTo
    {
        return $this->belongsTo(CuentaAtencion::class, 'IdCuentaAtencion', 'IdCuentaAtencion')->withDefault();
    }

    public function historiaSolicitada(): HasOne
    {
        return $this->hasOne(HistoriaSolicitada::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function solicitudHistoria(): HasOne
    {
        return $this->hasOne(SolicitudHistoria::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function solicitudesHistoria()
    {
        return $this->hasMany(SolicitudHistoria::class, 'IdAtencion', 'IdAtencion');
    }

    public function atencionEmergencia(): HasOne
    {
        return $this->hasOne(AtencionEmergencia::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }
    public function notaEnfermeria()
    {
        return $this->hasMany(NotaEnfermeria::class, 'IdAtencion', 'IdAtencion');
    }
      public function notaObstetrica()
    {
        return $this->hasMany(NotaObstetricia::class, 'IdAtencion', 'IdAtencion');
    }

    public function atencionDiagnosticos(): HasMany
    {
        return $this->hasMany(AtencionDiagnostico::class, 'IdAtencion', 'IdAtencion');
    }
    // public function atencionDiagnosticosTopico(): HasMany
    // {
    //     return $this->hasMany(DiagnosticoTopico::class, 'IdAtencion', 'IdAtencion');
    // }

    public function admisionDiagnosticos(): HasMany
    {
        return $this->hasMany(AdmisionDiagnostico::class, 'IdAtencion', 'IdAtencion');
    }

    public function atencionDiagnosticosIngreso(): HasMany
    {
        return $this->hasMany(AtencionDiagnostico::class, 'IdAtencion', 'IdAtencion')->where('IdClasificacionDx', ClasificacionDx::INGRESO_HOSPITALIZACION_EMERGENCIA);
    }

    public function atencionDiagnosticosEgreso(): HasMany
    {
        return $this->hasMany(AtencionDiagnostico::class, 'IdAtencion', 'IdAtencion')->where('IdClasificacionDx', ClasificacionDx::EGRESO_HOSPITALIZACION_EMERGENCIA);
    }

    // @alias
    public function diagnosticos()
    {
        return $this->hasMany(AtencionDiagnostico::class, 'IdAtencion', 'IdAtencion');
    }

    // @alias
    public function nacimientos(): HasMany
    {
        return $this->hasMany(AtencionNacimiento::class, 'IdAtencion', 'IdAtencion');
    }

    public function diagnosticosEgreso(): HasMany
    {
        return $this->hasMany(AtencionDiagnostico::class, 'IdAtencion', 'IdAtencion')
            ->whereHas('subClasificacionDx', function ($query) {
                return $query->where('IdTipoServicio', 3);
            })
            ->whereIn('IdClasificacionDx', [3, 4, 5]);
    }

    public function diagnosticosIngreso(): HasMany
    {
        return $this->hasMany(AtencionDiagnostico::class, 'IdAtencion', 'IdAtencion')
            ->where('IdClasificacionDx', ClasificacionDx::INGRESO_HOSPITALIZACION_EMERGENCIA);
    }

    //TODO: deprecated
    public function factOrdenServicio()
    {
        return $this->hasOne(FactOrdenServicio::class, ['IdPaciente', 'IdCuentaAtencion'], ['IdPaciente', 'IdCuentaAtencion']);
    }

    public function ordenesServicio()
    {
        return $this->hasMany(OrdenServicio::class, 'IdCuentaAtencion', 'IdCuentaAtencion');
    }

    public function ordenesServicios()
    {
        return $this->hasMany(OrdenServicio::class, 'IdCuentaAtencion', 'IdCuentaAtencion');
    }

    public function ordenServicioConsumo() // punto carga: consumo en servicio
    {
        return $this->hasMany(OrdenServicio::class, 'IdCuentaAtencion', 'IdCuentaAtencion')->where('IdPuntoCarga', 1);
    }

    public function medicoIngreso()
    {
        return $this->belongsTo(Medico::class, 'IdMedicoIngreso', 'IdMedico')->withDefault();
    }

    public function medicoEgreso()
    {
        return $this->belongsTo(Medico::class, 'IdMedicoEgreso', 'IdMedico')->withDefault();
    }

    public function servicioIngreso()
    {
        return $this->belongsTo(Servicio::class, 'IdServicioIngreso', 'IdServicio')->withDefault();
    }

    public function servicioEgreso()
    {
        return $this->belongsTo(Servicio::class, 'IdServicioEgreso', 'IdServicio')->withDefault();
    }

    public function sisFua()
    {
        return $this->belongsTo(SISFuaAtencion::class, 'idCuentaAtencion', 'IdCuentaAtencion')->withDefault();
    }

    public function atencionV()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencionV', 'IdAtencion')->withDefault();
    }
    public function ordenTerapia()
    {
        return $this->belongsTo(OrdenTerapia::class, 'IdOrdenTerapia', 'IdOrdenTerapia')->withDefault();
    }

    // Interconsultas
    public function solicitudesEspecialidades(): HasMany
    {
        return $this->hasMany(AtencionSolicitudEspecialidad::class, 'IdAtencion', 'IdAtencion');
    }

    public function estancias(): HasMany
    {
        return $this->hasMany(Estancia::class, 'IdAtencion', 'IdAtencion');
    }

    public function estanciaInicial()
    {
        return $this->hasOne(Estancia::class, 'IdAtencion', 'IdAtencion')
            ->orderBy('Secuencia')
            ->withDefault(['Secuencia' => 1]);
    }

    public function estanciaFinal()
    {
        return $this->hasOne(Estancia::class, 'IdAtencion', 'IdAtencion')
            ->orderByDesc('Secuencia')
            ->withDefault();
    }

    public function estanciasDx(): HasMany
    {
        return $this->hasMany(Estancia::class, 'IdAtencion', 'IdAtencion')->orderBy('Secuencia');
    }

    public function calTiempoEstancia($format = 'hours')
    {
        $horaFinal = $this->FechaHoraEgreso ?? now();
        $horaInicial = $this->FechaHoraIngreso;

        if ($format == 'hours') {
            return $horaFinal->diffInHours($horaInicial);
        } else {
            dd('formato no soportado');
        }
    }

    public function ultimaEstancia()
    {
        return $this->hasOne(Estancia::class, 'IdAtencion', 'IdAtencion')
            ->latest('Secuencia');
    }

    public function estanciaActual()
    {
        return $this->hasOne(EstanciaActual::class, 'IdAtencion', 'IdAtencion')->withDefault();
        // return $this->hasOne(Estancia::class, 'IdAtencion', 'IdAtencion')
        //     ->orderBy('Secuencia', 'desc')
        //     ->withDefault();
    }

    public function atencionMaterna()
    {
        return $this->hasOne(AtencionMaterna::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function ultimaEvolucion()
    {
        return $this->hasOne(Evolucion::class, 'IdAtencion', 'IdAtencion')
            ->orderByDesc('SecuenciaEstancia')
            ->orderByDesc('IdEvolucion')
            ->withDefault();
    }

    // public function evolucionActual()
    // {
    //     return $this->hasOne(Evolucion::class, 'IdAtencion', 'IdAtencion')
    //         ->orderByDesc('SecuenciaEstancia')
    //         ->orderByDesc('IdEvolucion');
    // }

    public function evolucionActual()
    {
        return $this->hasOne(EvolucionActual::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function evolucionCero()
    {
        return $this->hasOne(Evolucion::class, 'IdAtencion', 'IdAtencion')
            // ->orderBy('SecuenciaEstancia')
            ->orderBy('IdEvolucion')
        ;
    }

    public function visitasEnfermeria(): HasMany
    {
        return $this->hasMany(Visita::class, 'IdCuentaAtencion', 'IdCuentaAtencion');
    }

    public function evoluciones(): HasMany
    {
        return $this->hasMany(Evolucion::class, 'IdAtencion', 'IdAtencion');
    }

    public function alta()
    {
        return $this->hasOne(Alta::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function atencionAlta()
    {
        return $this->hasOne(AtencionAlta::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function evolucionDiagnosticos()
    {
        return $this->hasManyThrough(
            EvolucionDiagnostico::class,
            Evolucion::class,
            'IdAtencion',
            'IdEvolucion',
            'IdAtencion',
            'IdEvolucion'
        );
    }

    public function evolucionDietas()
    {
        return $this->hasManyThrough(
            EvolucionDieta::class,
            Evolucion::class,
            'IdAtencion',
            'IdEvolucion',
            'IdAtencion',
            'IdEvolucion'
        );
    }

    public function interconsultas()
    {
        return $this->hasManyThrough(
            Interconsulta::class,
            Evolucion::class,
            'IdAtencion',
            'IdEvolucion',
            'IdAtencion',
            'IdEvolucion'
        );
    }

    public function atencionInterconsultas()
    {
        return $this->hasMany(Interconsulta::class, 'IdAtencion', 'IdAtencion');
    }

    // public function recetasFarm()
    // {
    //     return $this->hasManyThrough(
    //         RecetaFarm::class,
    //         Evolucion::class,
    //         'IdAtencion',
    //         'IdEvolucion',
    //         'IdAtencion',
    //         'IdEvolucion'
    //     );
    // }
    public function EvolucionRecetasFarm()
    {
        return $this->hasManyThrough(
            RecetaFarm::class,
            Evolucion::class,
            'IdAtencion',
            'IdEvolucion',
            'IdAtencion',
            'IdEvolucion'
        );
    }

    public function EvolucionRecetasServ()
    {
        return $this->hasManyThrough(
            RecetaServ::class,
            Evolucion::class,
            'IdAtencion',
            'IdEvolucion',
            'IdAtencion',
            'IdEvolucion'
        );
    }

    public function recetasFarm()
    {
        return $this->hasMany(RecetaFarm::class, 'idCuentaAtencion', 'IdCuentaAtencion');
    }


    public function recetasServ()
    {
        return $this->hasMany(RecetaServ::class, 'idCuentaAtencion', 'IdCuentaAtencion');
    }

    public function recetasDetallesFarm()
    {
        return $this->hasManyThrough(
            RecetaDetalleFarm::class,
            RecetaFarm::class,
            'IdCuentaAtencion',   // Foreign key on the RecetaFarm table IdAtencion/IdCuenta
            'idReceta',     // Foreign key on the RecetaDetalleFarm table
            'IdCuentaAtencion',   // Local key on the Atencion table
            'idReceta'   // Local key on the RecetaFarm table
        )
            ->where('recetaCabecera.IdPuntoCarga', 5);
    }

    public function recetasDetallesServ()
    {
        return $this->hasManyThrough(
            RecetaDetalleServ::class,
            RecetaServ::class,
            'IdCuentaAtencion',   // Foreign key on the RecetaFarm table IdAtencion/IdCuenta
            'idReceta',     // Foreign key on the RecetaDetalleFarm table
            'IdCuentaAtencion',   // Local key on the Atencion table
            'idReceta'   // Local key on the RecetaFarm table
        )
            ->where('recetaCabecera.IdPuntoCarga', '<>', 5);
    }

    public function files(): HasMany
    {
        return $this->hasMany(AtencionFile::class, 'IdCuenta', 'IdCuentaAtencion');
    }

    public function condicionMaterna()
    {
        return $this->belongsTo(CondicionMaterna::class, 'idCondicionMaterna', 'IdCondicionMaterna')->withDefault();
    }

    public function ordenesBienes()
    {
        return $this->hasMany(FactOrdenBien::class, 'idCuentaAtencion', 'IdCuentaAtencion');
    }

    public function preventasFarm()
    {
        return $this->hasMany(FarmPreVenta::class, 'idCuentaAtencion', 'IdCuentaAtencion');
    }

    public function condicionAlEstab()
    {
        return $this->belongsTo(CondicionPaciente::class, 'IdTipoCondicionALEstab', 'IdTipoCondicionPaciente');
    }

    public function condicionAlServ()
    {
        return $this->belongsTo(CondicionPaciente::class, 'IdTipoCondicionAlServicio', 'IdTipoCondicionPaciente');
    }

    public function emerHosp()
    {
        return $this->hasOne(AtencionEmerHosp::class, 'IdcuentaatencionE', 'IdCuentaAtencion')
            ->orWhere('IdcuentaatencionH', $this->IdCuentaAtencion);
    }
    
    public function recibirReferenciaPaciente()
    {
        return $this->hasOne(RecibirReferenciaPaciente::class, 'IdAtencion', 'IdAtencion');
    }

    public function solicitudesAnato()
    {
        return $this->hasMany(Solicitudes::class, 'IdAtencion', 'IdAtencion');
    }

    public function getAtencionEmerHospiAttribute()
    {
        if ($this->EmerHosp) {
            if ($this->IdTipoServicio == TipoServicio::EMERGENCIA)
                return  $this->EmerHosp->AtencionH;
            else return $this->EmerHosp->AtencionE;
        }
        return null;
    }

    public function firma()
    {
        return $this->hasOne(Doc::class, 'IdReporte', 'IdAtencion')
            ->where('TipoReporte', Doc::HISTORIA_CE)
            ->withDefault(['TipoReporte' => Doc::HISTORIA_CE]);
    }
    // Para ifnorme de topico
    public function firmaTopico()
    {
        return $this->hasOne(Doc::class, 'IdReporte', 'IdAtencion')
            ->where('TipoReporte', Doc::REPORTE_TOPICO)
            ->withDefault(['TipoReporte' => Doc::REPORTE_TOPICO]);
    }

    public function getTieneAltaAttribute()
    {
        return !!$this->FechaEgreso;
    }

    public function getTieneEgresoAttribute()
    {
        return !!$this->FechaEgreso;
    }

    public function financiamientoGeneraPago()
    {
        return $this->tipoFinanciamiento->GeneraPago == 1;
    }

    public function getFechaHoraIngresoAttribute()
    {
        if (!$this->FechaIngreso) return null;
        $fechaHora = Carbon::parse($this->FechaIngreso->format('d-m-Y') . ' ' . $this->HoraIngreso);
        return $fechaHora;
    }
    public function getFechaHoraIngreso2Attribute()
    {
        $fechaHora = $this->FechaIngreso->format('d/m/Y') . ' ' . $this->HoraIngreso;
        return $fechaHora;
    }

    public function getFechaHoraEgresoAttribute()
    {
        if ($this->FechaEgreso) {
            if ($this->HoraEgreso) {
                $x = Carbon::parse($this->FechaEgreso->format('d-m-Y') . ' ' . $this->HoraEgreso);
                return $x;
                // dd($this->FechaEgreso->format('d-m-Y').' '.$this->HoraEgreso, $x->format('d-m-Y H:i'));
            } else {
                return $this->FechaEgreso;
            }
        }
        return null;
    }

    public function getEdadTextDetailAttribute()
    {
        $fechaNacimiento = $this->Paciente->FechaNacimiento;
        $fechaIngreso = $this->FechaIngreso;
        $edad = $fechaNacimiento->diff($fechaIngreso);
        $edadText = '';
        if ($edad->y > 0) {
            $edadText .= $edad->y . ' Año(s) ';
        }
        if ($edad->m > 0) {
            $edadText .= $edad->m . ' Mes(es) ';
        }
        if ($edad->d > 0) {
            $edadText .= $edad->d . ' día(s) ';
        }
        return $edadText;
    }

    public function getFechaHoraEgresoAdministrativoAttribute()
    {
        if ($this->FechaEgresoAdministrativo) {
            if ($this->HoraEgresoAdministrativo) {
                return Carbon::parse($this->FechaEgresoAdministrativo->format('d-m-Y') . ' ' . $this->HoraEgresoAdministrativo);
            } else {
                return $this->FechaEgresoAdministrativo;
            }
        }
        return null;
    }

    public function getInfoTextAttribute()
    {
        $ServicioActual = $this->ServicioIngreso;

        if ($this->EstanciaActual->IdEstancia) {
            $ServicioActual = $this->EstanciaActual->Servicio;
        }


        return implode('', [
            "F.ING:" . $this->FechaHoraIngreso->format('Y-m-d H:i'),
            "(" . $this->tipoFinanciamiento->Descripcion . ")",
            "(" . $this->Cuenta->Estado->Descripcion . ")",
            "(" . $ServicioActual->TipoServicio->Abreviatura . ")",
            "(" . $ServicioActual->Nombre . ")",
        ]);
    }


    public function revertirAlta2($Motivo, $IdUsuario)
    {
        $motivoEliminarAlta = AtencionMotivoEliminarAlta::updateOrCreate(
            ['IdAtencion' => $this->IdAtencion],
            [
                'IdAtencion' => $this->IdAtencion,
                'idusuario' => $IdUsuario,
                'motivo' => $Motivo,
                'fecha' => now(),
            ]
        );
        // dd('motivoEliminarAlta', $motivoEliminarAlta->toArray());

        $this->update([
            'IdDestinoAtencion' => null,
            'IdMedicoEgreso' => null,
            'FechaEgreso' => null,
            'HoraEgreso' => null,
            'IdCondicionAlta' => null,
            'IdTipoAlta' => null,
            'idEstadoAtencion' => EstadoAtencion::REGISTRADO,
        ]);
        // dd('atencion', $this->toArray());

        $this->cuenta()->update([
            'IdEstado' => EstadoCuenta::ABIERTO,
        ]);
        // dd('cuenta', $this->cuenta->only('IdEstado'));

        $diagnosticosAlta = $this->atencionDiagnosticos()->where('IdClasificacionDx', 3)->delete();
        // dd('diagnosticosAlta', $diagnosticosAlta);

        $datosAdicionalesAlta = $this->datosAdicionalesAlta()->delete();
        // dd('datosAdicionalesAlta', $datosAdicionalesAlta);

        return $this;
    }

    public function calCodigoPrestacional()
    {
        if ($this->IdTipoServicio == TipoServicio::CONSULTA_EXTERNA) {
            // dd($this->ServicioIngreso->CodigoPrestacional->toArray());
            return $this->ServicioIngreso->CodigoPrestacional->FuaCodigoPrestacion;
        }

        if ($this->IdTipoServicio == TipoServicio::EMERGENCIA) {
            // calcular el servicio de mayor costo
            return null;
        }

        if ($this->IdTipoServicio == TipoServicio::HOSPITALIZACION) {
            return null;
        }
    }

    public function calIdDestinoAsegurado()
    {
        if ($this->IdTipoServicio == TipoServicio::CONSULTA_EXTERNA) {
            return $this->DestinoAtencion->id_destinoAseguradoSIS;
        }

        if ($this->IdTipoServicio == TipoServicio::EMERGENCIA) {
            return null;
            dd('calIdDestinoAsegurado - emergencia');
        }
    }

    public function saveEgreso($request)
    {
        $fechaHoraEgreso = Carbon::parse($request->FechaHoraEgreso);
        $this->FechaEgreso = $fechaHoraEgreso->format('Y-m-d');
        $this->HoraEgreso = $fechaHoraEgreso->format('H:i');
        $this->IdMedicoEgreso = $this->IdMedicoIngreso;
        $this->IdServicioEgreso = $this->IdServicioIngreso;
        $this->IdDestinoAtencion = $request->IdDestinoAtencion;
        $this->IdCondicionAlta = $request->IdCondicionAlta;
        $this->save();

        // if (in_array($this->DestinoAtencion->Codigo, ['C', 'R'])) {
        //     $this->DatosAdicionales->IdTipoReferenciaDestino = $request->IdTipoReferencia;
        //     $this->DatosAdicionales->IdEstablecimientoDestino = $request->IdTipoReferencia == TipoReferencia::MINSA ? $request->IdEstablecimiento : null;
        //     $this->DatosAdicionales->IdEstablecimientoNoMinsaDestino = $request->IdTipoReferencia == TipoReferencia::NO_MINSA ? $request->IdEstablecimiento : null;
        //     $this->DatosAdicionales->NroReferenciaDestino = $request->NroReferencia;
        // } else {
        //     $this->DatosAdicionales->IdTipoReferenciaDestino = null;
        //     $this->DatosAdicionales->IdEstablecimientoDestino = null;
        //     $this->DatosAdicionales->IdEstablecimientoNoMinsaDestino = null;
        //     $this->DatosAdicionales->NroReferenciaDestino = null;
        //     $this->DatosAdicionales->ProximaCita=$request->ProximaCita;
        // }
        // $this->DatosAdicionales->save();

        if (in_array($this->DestinoAtencion->Codigo, ['I'])) {
            $this->DatosAdicionales->ProximaCita = $request->ProximaCita;
            $this->DatosAdicionales->save();
        }

        $this->AtencionCe->NroHistoriaClinica = $this->Paciente->NroHistoriaClinica;
        $this->AtencionCe->CitaObservaciones = $request->Observaciones;
        $this->AtencionCe->save();
        // Cerrar Atencion y Cuenta
        // $this->IdEstado = EstadoAtencion::CERRADO;
        // $this->Cuenta->IdEstado = EstadoCuenta::CERRADO;

        // Guardar condicion el paciente
        $this->saveCondicionPaciente();

        // Verificar si el servicio de egreso es "TopicoAmbulatorio"
        //  sino, sería consulta externa y guarda "$this->saveReporteHistoriaCe();"
        if ($this->servicioEgreso->TopicoAmbulatorio == true) {
            $this->saveReporteTopico();
        } else {
            // Generar reporte de historia clinica de consulta externa
            $this->saveReporteHistoriaCe();
        }
        // $this->saveReporteHistoriaCe();

    }

    public function saveCondicionPaciente()
    {
        if (!$this->IdTipoCondicionALEstab) {
            $this->IdTipoCondicionALEstab = Paciente::calCondEstab(
                $this->IdPaciente,
                $this->FechaHoraIngreso,
                $this->IdAtencion,
            );
        }

        if (!$this->IdTipoCondicionAlServicio) {
            $this->IdTipoCondicionAlServicio = Paciente::calCondServ(
                $this->IdPaciente,
                $this->FechaHoraIngreso,
                $this->IdAtencion,
                $this->IdServicioIngreso
            );
        }

        $this->save();
    }

    public function deleteEgreso()
    {
        $this->FechaEgreso = null;
        $this->HoraEgreso = null;
        // $this->IdMedicoEgreso = null;
        // $this->IdServicioEgreso = null;
        // $this->IdDestinoAtencion = null;
        $this->save();

        $this->DatosAdicionales->IdTipoReferenciaDestino = null;
        $this->DatosAdicionales->IdEstablecimientoDestino = null;
        // $this->DatosAdicionales->IdEstablecimientoNoMinsaDestino = null;
        $this->DatosAdicionales->NroReferenciaDestino = null;
        $this->DatosAdicionales->save();

        // $this->AtencionCe->CitaObservaciones = null;
        $this->AtencionCe->save();


        // anular reporte de historia clinica de consulta externa
        $this->ReporteHistoriaCe()->delete();
    }


    public function saveConsulta($request)
    {

        $this->idCondicionMaterna = $request['Gestante.IdCondicionMaterna'] ?? null;
        $this->AlturaUterina = $request['Gestante.AlturaUterina'] ?? null;
        $this->EdadGestacionalSemanas = $request['Gestante.EdadGestacionalSemanas'] ?? null;
        $this->EdadGestacionalDias = $request['Gestante.EdadGestacionalDias'] ?? null;
        $this->FechaParto = $request['Gestante.FechaParto'] ? Carbon::parse($request['Gestante.FechaParto'])->format('d-m-Y') : null;
        $this->FechaProbableParto = $request['Gestante.FechaProbableParto'] ? Carbon::parse($request['Gestante.FechaProbableParto'])->format('d-m-Y') : null;
        $this->FechaUltimaMenstruacion = $request['Gestante.FechaUltimaMenstruacion'] ? Carbon::parse($request['Gestante.FechaUltimaMenstruacion'])->format('d-m-Y') : null;
        $this->save();
        $this->Paciente->IdCondicionMaterna = $this->idCondicionMaterna;
        $this->Paciente->FechaUltimaMenstruacion = optional($this->FechaUltimaMenstruacion)->format('d-m-Y');
        $this->Paciente->FechaProbableParto = optional($this->FechaProbableParto)->format('d-m-Y');
        $this->Paciente->save();

        // GUARDAR ANTECEDENTES
        $this->Paciente->DatosAdicionales->antecedentes = $request['Antecedentes.Otros'] ?? null;
        $this->Paciente->DatosAdicionales->antecedAlergico = $request['Antecedentes.Alergicos'] ?? null;
        $this->Paciente->DatosAdicionales->antecedObstetrico = $request['Antecedentes.Obstetricos'] ?? null;
        $this->Paciente->DatosAdicionales->antecedQuirurgico = $request['Antecedentes.Quirurgicos'] ?? null;
        $this->Paciente->DatosAdicionales->antecedFamiliar = $request['Antecedentes.Familiares'] ?? null;
        $this->Paciente->DatosAdicionales->antecedPatologico = $request['Antecedentes.Patologicos'] ?? null;
        $this->Paciente->DatosAdicionales->save();
        // dd('antecedentes', $this->Paciente->DatosAdicionales->toArray());


        // GUARDAR ATENCION CE
        $this->AtencionCe->NroHistoriaClinica = $this->Paciente->NroHistoriaClinica;

        // GUARDAR ANAMNESIS
        $data = null;
        if (trim($request['Anamnesis.MotivoConsulta']) != '') $data['MotivoConsulta'] = $request['Anamnesis.MotivoConsulta'];
        if (trim($request['Anamnesis.TiempoEnfermedad']) != '') $data['TiempoEnfermedad'] = $request['Anamnesis.TiempoEnfermedad'];
        if (trim($request['Anamnesis.Relato']) != '') $data['Relato'] = $request['Anamnesis.Relato'];
        if (trim($request['Anamnesis.FuncionesBiologicas']) != '') $data['FuncionesBiologicas'] = $request['Anamnesis.FuncionesBiologicas'];


        $this->AtencionCe->CitaMotivo = $data !== null ? json_encode($data) : null;
        $this->AtencionCe->save();
        // dd('anamnesis', $this->AtencionCe->CitaMotivo);

        // GUARDAR EXAMEN FISICO
        $data = null;
        if (trim($request['EF.General']) != '') $data['General'] = $request['EF.General'];
        if (trim($request['EF.Cardiovascular']) != '') $data['Cardiovascular'] = $request['EF.Cardiovascular'];
        if (trim($request['EF.Neurologico']) != '') $data['Neurologico'] = $request['EF.Neurologico'];
        if (trim($request['EF.Locomotor']) != '') $data['Locomotor'] = $request['EF.Locomotor'];
        if (trim($request['EF.Respiratorio']) != '') $data['Respiratorio'] = $request['EF.Respiratorio'];
        if (trim($request['EF.Abdomen']) != '') $data['Abdomen'] = $request['EF.Abdomen'];
        if (trim($request['EF.Genitourinario']) != '') $data['Genitourinario'] = $request['EF.Genitourinario'];
        if (trim($request['EF.Otros']) != '') $data['Otros'] = $request['EF.Otros'];

        $this->AtencionCe->NroHistoriaClinica = $this->Paciente->NroHistoriaClinica;
        $this->AtencionCe->CitaExamenClinico = $data !== null ? json_encode($data) : null;
        $this->AtencionCe->save();
        // dd('examen fisico', $this->AtencionCe->CitaExamenClinico);
    }


    public function calCondicionPaciente($FechaIngreso, $IdAtencion = null, $IdServicio, $IdPaciente)
    {
        return ReglasComunes::TiposCondicionPacienteCondicionAlEstablecimientoYservicio(
            $FechaIngreso,
            $IdAtencion,
            $IdServicio,
            $IdPaciente,
        );
    }

    public function deleteIngreso()
    {

        $_Cuenta = $this->Cuenta->delete();
        $_DatosAdicionales = $this->DatosAdicionales->delete();
        $_HistoriaSolicitada = $this->HistoriaSolicitada->delete();
        $_AtencionCe = $this->AtencionCe->delete();

        $OrdenesServicio = OrdenServicio::where('IdCuentaAtencion', $this->IdCuentaAtencion)->get();

        $_ServiciosFinanciamiento = ServicioFinanciamiento::whereIn('idOrden', $OrdenesServicio->pluck('IdOrden'))->delete();

        // $_ServiciosDespacho = ServicioDespacho::whereIn('IdOrden', $OrdenesServicio->pluck('IdOrden'))->delete();

        // $OrdenesServicioPago = OrdenServicioPago::whereIn('idOrden', $OrdenesServicio->pluck('get'))->get();

        // $_ServiciosPago = ServicioPago::whereIn('idOrdenPago', $OrdenesServicioPago->pluck('idOrdenPago'))->delete();



        dd(compact('_Cuenta', '_DatosAdicionales', '_HistoriaSolicitada', '_AtencionCe', '_ServiciosDespacho', '_ServiciosFinanciamiento'));
    }

    public function saveIngreso(
        $IdPaciente,
        $IdTipoServicio,
        $IdOrigenAtencion,
        $IdServicioIngreso,
        $IdMedicoIngreso,
        $IdCamaIngreso = null,
        $FechaIngreso,
        $HoraIngreso,
        $Edad,
        $IdTipoEdad,
        $IdFuenteFinanciamiento,
        $IdTipoFinanciamiento,
        $IdSiaSis = null,
        $IdTipoGravedad = null,

        $IdTipoReferenciaOrigen = null,
        $NroReferenciaOrigen = null,
        $IdEstablecimientoOrigen = null,
        $HoraInicioCita = null,
        $HoraFinCita = null
        // $IdDestinoAtencion=null,
        // $IdServicioEgreso=null,
        // $IdMedicoEgreso=null,
        // $IdCamaEgreso=null,
        // $FechaEgreso=null,
        // $HoraEgreso=null,
        // $FechaEgresoAdministrativo=null,
        // $HoraEgresoAdministrativo=null,
        // $IdCondicionAlta=null,
        // $IdTipoAlta=null,
        // $EsPacienteExterno=null,
        // $FyHInicioI=null,
        // $FyHFinal=null,
        // $IdCondicionMaterna=null
    ) {
        // CUENTA
        $this->saveCuentaAtencion($IdPaciente, $FechaIngreso, $HoraIngreso);


        // ATENCION
        $condicionPaciente = $this->calCondicionPaciente($FechaIngreso, $this->IdAtencion, $IdServicioIngreso, $IdPaciente);
        $isNew = $this->IdAtencion == null;
        $IdTipoFinanciamientoOld = null;
        if ($isNew) {
            if ($isNew) $this->idEstadoAtencion = EstadoAtencion::REGISTRADO;
        } else {
            $IdTipoFinanciamientoOld = $this->IdFormaPago;
        }

        $this->IdPaciente = $IdPaciente;
        $this->IdTipoServicio = $IdTipoServicio;
        $this->IdOrigenAtencion = $IdOrigenAtencion;
        $this->IdServicioIngreso = $IdServicioIngreso;
        $this->IdMedicoIngreso = $IdMedicoIngreso;
        $this->IdCamaIngreso = $IdCamaIngreso;
        $this->FechaIngreso = $FechaIngreso;
        $this->HoraIngreso = $HoraIngreso;
        $this->Edad = $Edad;
        $this->IdTipoEdad = $IdTipoEdad;
        $this->idFuenteFinanciamiento = $IdFuenteFinanciamiento;
        $this->IdFormaPago = $IdTipoFinanciamiento;
        $this->IdTipoGravedad = $IdTipoGravedad;
        $this->IdTipoCondicionAlServicio = $condicionPaciente['IdCondicionServicio'] ?? 1;
        $this->IdTipoCondicionALEstab = $condicionPaciente['IdCondicionEstablecimiento'] ?? 1;
        $this->IdEspecialidadMedico = $this->ServicioIngreso->IdEspecialidad;
        $this->idSunasaPacienteHistorico = $this->Paciente->Sunasa->idSunasaPacienteHistorico;
        // EGRESO
        // $this->IdDestinoAtencion = $IdDestinoAtencion;
        // $this->IdServicioEgreso = $IdServicioEgreso;
        // $this->IdMedicoEgreso = $IdMedicoEgreso;
        // $this->IdCamaEgreso = $IdCamaEgreso;
        // $this->FechaEgreso = $FechaEgreso;
        // $this->HoraEgreso = $HoraEgreso;
        // $this->FechaEgresoAdministrativo = $FechaEgresoAdministrativo;
        // $this->HoraEgresoAdministrativo = $HoraEgresoAdministrativo;
        // $this->IdCondicionAlta = $IdCondicionAlta;
        // $this->IdTipoAlta = $IdTipoAlta;
        // $this->EsPacienteExterno = $EsPacienteExterno;
        // $this->FyHInicioI = $FyHInicioI;
        // $this->FyHFinal = $FyHFinal;
        // $this->idCondicionMaterna = $IdCondicionMaterna;
        $this->save();
        // dd('atencion', $this->toArray([
        //     'IdCuentaAtencion',
        //     'IdPaciente',
        //     'IdTipoServicio',
        //     'IdOrigenAtencion',
        //     'IdServicioIngreso',
        //     'IdMedicoIngreso',
        //     'IdCamaIngreso',
        //     'FechaIngreso',
        //     'HoraIngreso',
        //     'Edad',
        //     'IdTipoEdad',
        //     'idFuenteFinanciamiento',
        //     'IdFormaPago',
        //     'IdTipoGravedad',
        //     'IdTipoCondicionAlServicio',
        //     'IdTipoCondicionALEstab',
        //     'IdEspecialidadMedico',
        //     'idSunasaPacienteHistorico',
        // ]));

        // GUARDAR AtencionDatosAdicionales
        $this->saveAtencionDatosAdicionales($IdTipoReferenciaOrigen, $IdEstablecimientoOrigen, $NroReferenciaOrigen, $IdSiaSis);

        // GUARDAR Solicitud de Historia
        $this->saveSolicitudHistoria($HoraInicioCita, $HoraFinCita);

        // GUARDAR Orden de Servicio y Pago
        $this->saveOrdenServicioPago($isNew, $IdTipoFinanciamientoOld);

        // GUARDAR AtencionCE
        if ($this->IdTipoServicio == TipoServicio::CONSULTA_EXTERNA) {
            $this->saveAtencionCe();
        }

        return $this;
    }

    public function saveCuentaAtencion($IdPaciente, $FechaApertura, $HoraIngreso)
    {
        if ($this->Cuenta->IdCuentaAtencion == null) {
            $this->Cuenta->FechaCreacion = now();
            $this->Cuenta->IdUsuarioCrea = auth()->id();
            $this->Cuenta->IdEstado = EstadoCuenta::ABIERTO;
            // $this->Cuenta->TotalAsegurado = null;
            // $this->Cuenta->TotalExonerado = null;
            // $this->Cuenta->TotalPagado = null;
            // $this->Cuenta->TotalPorPagar = null;
            // $this->Cuenta->FechaCierre = null;
            // $this->Cuenta->HoraCierre = null;
        } else {
            $this->Cuenta->FechaModificacion = now();
            $this->Cuenta->IdUsuarioModifica = auth()->id();
        }

        $this->Cuenta->IdPaciente = $IdPaciente;
        $this->Cuenta->FechaApertura = $FechaApertura;
        $this->Cuenta->HoraApertura = $HoraIngreso;
        $this->Cuenta->save();
        // dd('cuenta', $this->Cuenta->toArray([
        //     'FechaCreacion',
        //     'IdUsuarioCrea',
        //     'IdEstado',
        //     'FechaModificacion',
        //     'IdUsuarioModifica',
        //     'IdPaciente',
        //     'FechaApertura',
        //     'HoraApertura',
        // ]));
        $this->IdCuentaAtencion = $this->Cuenta->IdCuentaAtencion;
        return $this->Cuenta;
    }

    public function saveAtencionDatosAdicionales($IdTipoReferenciaOrigen = null, $IdEstablecimientoOrigen = null, $NroReferenciaOrigen = null, $IdSiaSis = null)
    {
        $this->DatosAdicionales->DireccionDomicilio = $this->Paciente->DireccionDomicilio;
        $this->DatosAdicionales->NombreAcompaniante = null;
        $this->DatosAdicionales->NumeroDeHijos = null;
        $this->DatosAdicionales->IdSiaSis = $IdSiaSis;
        $this->DatosAdicionales->FuaCodigoPrestacion = $this->ServicioIngreso->CodigoPrestacional->FuaCodigoPrestacion;
        $this->DatosAdicionales->SisCodigo = $this->DatosAdicionales->SisFiliacion->Codigo;
        $this->DatosAdicionales->IdTipoReferenciaOrigen = $IdTipoReferenciaOrigen;
        $this->DatosAdicionales->IdEstablecimientoOrigen = $IdTipoReferenciaOrigen == TipoReferencia::MINSA ? $IdEstablecimientoOrigen : null;
        $this->DatosAdicionales->IdEstablecimientoNoMinsaOrigen = $IdTipoReferenciaOrigen == TipoReferencia::NO_MINSA ? $IdEstablecimientoOrigen : null;
        $this->DatosAdicionales->HuboInfeccionIntraHospitalaria = null;
        $this->DatosAdicionales->NroReferenciaOrigen = $NroReferenciaOrigen;
        $this->DatosAdicionales->RecienNacido = null;
        // EGRESO
        // $this->DatosAdicionales->Observacion = null;
        // $this->DatosAdicionales->ProximaCita = null;
        // $this->DatosAdicionales->IdTipoReferenciaDestino = null;
        // $this->DatosAdicionales->IdEstablecimientoDestino = null;
        // $this->DatosAdicionales->IdEstablecimientoNoMinsaDestino = null;
        // $this->DatosAdicionales->TieneNecropsia = null;
        // $this->DatosAdicionales->IdMedicoRespNacimiento = null;
        // $this->DatosAdicionales->NroReferenciaDestino = null;
        // $this->DatosAdicionales->NroExpediente = null;
        $this->DatosAdicionales->save();
        // dd('DatosAdicionales', $this->DatosAdicionales->toArray([
        //     'idAtencion',
        //     'DireccionDomicilio',
        //     'NombreAcompaniante',
        //     'NumeroDeHijos',
        //     'IdSiaSis',
        //     'FuaCodigoPrestacion',
        //     'SisCodigo',
        //     'IdTipoReferenciaOrigen',
        //     'IdEstablecimientoOrigen',
        //     'IdEstablecimientoNoMinsaOrigen',
        //     'HuboInfeccionIntraHospitalaria',
        //     'NroReferenciaOrigen',
        //     'RecienNacido',
        // ]));
        return $this->DatosAdicionales;
    }

    public function saveSolicitudHistoria($HoraInicioCita = null, $HoraFinCita = null)
    {
        if ($this->HistoriaSolicitada->IdHistoriaSolicitada == null) {
            $this->HistoriaSolicitada->FechaHoraReg = now();
        }

        $this->HistoriaSolicitada->FechaSolicitud = now()->format('Y-m-d');
        $this->HistoriaSolicitada->HoraSolicitud = now()->format('H:i');
        $this->HistoriaSolicitada->IdPaciente = $this->IdPaciente;
        $this->HistoriaSolicitada->FechaRequerida = $this->FechaIngreso;
        $this->HistoriaSolicitada->HoraRequerida = $this->HoraIngreso;
        $this->HistoriaSolicitada->IdServicio = $this->IdServicioIngreso;
        // $this->HistoriaSolicitada->IdMovimiento = null;
        $this->HistoriaSolicitada->IdEmpleadoSolicita = auth()->id();

        // TODO: evaluar texto adicion de "PACIENTE NUEVO" en la observacion
        if ($this->IdTipoServicio == TipoServicio::CONSULTA_EXTERNA) {
            $this->HistoriaSolicitada->IdMotivo = 1;    // Atencion consultorios CE
            $this->HistoriaSolicitada->Observacion = "CITA CE: Ubicar historia clinica - Fecha: {$this->FechaIngreso->format('d/m/Y')} ({$HoraInicioCita} - {$HoraFinCita})";
        } else if ($this->IdTipoServicio == TipoServicio::EMERGENCIA) {
            $this->HistoriaSolicitada->IdMotivo = 3;    // Atencion emergencia
            $this->HistoriaSolicitada->Observacion = "ADMISION EMERGENCIA:  Fecha Ingreso: {$this->FechaIngreso->format('d/m/Y')} ({$HoraInicioCita} - {$HoraFinCita})";
        } else if ($this->IdTipoServicio == TipoServicio::HOSPITALIZACION) {
            $this->HistoriaSolicitada->IdMotivo = 2;    // Atencion hospitalizacion
            $this->HistoriaSolicitada->Observacion = "ADMISION HOSP:  Fecha Ingreso: {$this->FechaIngreso->format('d/m/Y')}";
        }

        $this->HistoriaSolicitada->save();
        // dd('HistoriaSolicitada', $this->HistoriaSolicitada->toArray([
        //     'IdHistoriaSolicitada',
        //     'IdAtencion',
        //     'IdPaciente',
        //     'FechaSolicitud',
        //     'HoraSolicitud',
        //     'FechaRequerida',
        //     'HoraRequerida',
        //     'IdMotivo',
        //     'IdServicio',
        //     'Observacion',
        //     'IdMovimiento',
        //     'IdEmpleadoSolicita',
        //     'FechaHoraReg',
        // ]));
        return $this->HistoriaSolicitada;
    }

    public function saveOrdenServicioPago($isNew, $IdTipoFinanciamientoOld)
    {
        $producto = $this->calProductoAtencion();
        $puntoCarga = $this->calPuntoCargaAtencion();

        // TODO: crear FactOrdenServicio (punto de carga CE)
        $ordenServicio = OrdenServicio::firstWhere([
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'IdPuntoCarga' => $puntoCarga->IdPuntoCarga,
        ]) ?? new OrdenServicio([
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'IdPuntoCarga' => $puntoCarga->IdPuntoCarga,
            'FechaCreacion' => now(),
            'IdEstadoFacturacion' => EstadoFacturacion::ATENDIDO,
        ]);

        $ordenServicio->IdServicioPaciente = $this->IdServicioIngreso;
        $ordenServicio->IdPaciente = $this->IdPaciente;
        $ordenServicio->idFuenteFinanciamiento = $this->idFuenteFinanciamiento;
        $ordenServicio->idTipoFinanciamiento = $this->IdTipoFinanciamiento;
        $ordenServicio->IdUsuario = auth()->id();
        $ordenServicio->FechaDespacho = $ordenServicio->FechaCreacion;
        $ordenServicio->IdUsuarioDespacho = auth()->id();
        $ordenServicio->FechaHoraRealizaCpt = now();
        $ordenServicio->save();
        // dd('ordenServicio', $ordenServicio->toArray());

        // TODO: crear FacturacionServicioDespacho (para la orden de servicio con el producto. Ejem: CE=4584)
        $servicioDespacho = ServicioDespacho::updateOrCreate([
            'idOrden' => $ordenServicio->IdOrden,
            'IdProducto' => $producto->IdProducto,
        ], [
            'Cantidad' => 1,
            'Precio' => $producto->Precio,
            'Total' => $producto->Precio,
            'idReceta' => 0,
            'labConfHIS' => '',
            'GrupoHIS' => 0,
            'SubGrupoHIS' => 0,
        ]);
        // dd('servicioDespacho', $servicioDespacho->toArray());
        if ($isNew == false && $IdTipoFinanciamientoOld != $this->IdTipoFinanciamiento) {
            dd('eliminar pagos anteriores por cambio de financiamiento');
            $this->deletePago($ordenServicio->IdOrden, $producto->IdProducto, $IdTipoFinanciamientoOld);
        }

        // TODO: si financiamiento genera pago (contado):
        // FactOrdenServicioPagos para la "orden de servicio"
        // FacturacionServicioPagos para la "orden de servicio pago" + el IdServicio de CE
        if ($this->financiamientoGeneraPago()) {
            $ordenServicioPago = OrdenServicioPago::firstWhere([
                'idOrden' => $ordenServicio->IdOrden
            ]) ?? new OrdenServicioPago([
                'idOrden' => $ordenServicio->IdOrden,
                'FechaCreacion' => $ordenServicio->FechaCreacion,
                'IdEstadoFacturacion' => EstadoFacturacion::ATENDIDO,
            ]);

            $ordenServicioPago->IdUsuario = auth()->id();
            $ordenServicioPago->ImporteExonerado = 0;
            $ordenServicioPago->save();
            // dd('ordenServicioPago', $ordenServicioPago->toArray());

            $servicioPago = ServicioPago::updateOrCreate([
                'idOrdenPago' => $ordenServicioPago->idOrdenPago,
                'idProducto' => $producto->IdProducto,
            ], [
                'Cantidad' => 1,
                'Precio' => $producto->Precio,
                'Total' => $producto->Precio,
            ]);
            // dd('servicioPago', $servicioPago->toArray());
        }
        // TODO: si financiamiento NO genera pago (Sis,Soat,exoneracion, convenio)
        // FacturacionServicioFinanciamientos para la "orden de servicio" + el IdServicio de CE
        else {
            $servicioFinanciamiento = ServicioFinanciamiento::firstWhere([
                'idOrden' => $servicioDespacho->idOrden,
                'idProducto' => $servicioDespacho->IdProducto,
            ]) ?? new ServicioFinanciamiento([
                'idOrden' => $servicioDespacho->idOrden,
                'idProducto' => $servicioDespacho->IdProducto,
                'idEstadoFacturacion' => EstadoFacturacion::ATENDIDO,
            ]);

            $servicioFinanciamiento->FechaAutoriza = now();
            $servicioFinanciamiento->IdUsuarioAutoriza = auth()->id();
            $servicioFinanciamiento->idFuenteFinanciamiento = $this->idFuenteFinanciamiento;
            $servicioFinanciamiento->IdTipoFinanciamiento = $this->IdTipoFinanciamiento;
            $servicioFinanciamiento->CantidadFinanciada = 1;
            $servicioFinanciamiento->PrecioFinanciado = $producto->Precio;
            $servicioFinanciamiento->TotalFinanciado = $producto->Precio;
            $servicioFinanciamiento->save();
            // dd('servicioFinanciamiento', $servicioFinanciamiento->toArray());
        }
    }

    public function saveAtencionCe()
    {
        $this->AtencionCe->NroHistoriaClinica = $this->Paciente->NroHistoriaClinica;
        // $this->save();
        // dd('atencionCe', $this->AtencionCe->toArray());
        return $this->AtencionCe;
    }

    public function deletePago($IdOrden, $IdProducto, $IdTipoFinanciamiento)
    {
        $ordenServicioPago = OrdenServicioPago::where('idOrden', $IdOrden)->first();
        if ($ordenServicioPago) {
            $servicioPago = ServicioPago::find([
                $ordenServicioPago->idOrdenPago,
                $IdProducto,
            ]);

            if ($servicioPago) $servicioPago->delete();
            $ordenServicioPago->delete();
        }

        $servicioFinanciamiento = ServicioFinanciamiento::find([$IdOrden, $IdProducto, $IdTipoFinanciamiento]);
        if ($servicioFinanciamiento) {
            $x = ServicioFinanciamiento::where([
                'idOrden' => $IdOrden,
                'idProducto' => $IdProducto,
                'IdTipoFinanciamiento' => $IdTipoFinanciamiento,
            ])->delete();
        }
        return true;
    }

    public function calProductoAtencion(): ?CatalogoServicio
    {
        $producto = null;
        if ($this->IdTipoServicio == TipoServicio::CONSULTA_EXTERNA) {
            $producto =  $this->ServicioIngreso->Especialidad->EspecialidadCe->ProductoConsulta;
        } else if ($this->IdTipoServicio == TipoServicio::EMERGENCIA) {
            $parametro = Parametro::firstWhere(['Tipo' => 'Facturacion', 'codigo' => 'CONSULTA_EMERGENCIA']);
            $producto = $parametro ? CatalogoServicio::find($parametro->ValorInt) : null;
        } else {
            dd('calcular el servicio para otros tipos de servicio (emergencia, hospitalizacion)');
        }

        if ($producto) {
            $precio = $producto->precios()->where('IdTipoFinanciamiento', $this->IdTipoFinanciamiento)->first();
            if ($precio->PrecioUnitario == 0 && $precio->SeUsaSinPrecio == false) {
                $codigoNombre = $producto->Codigo . " " . $producto->Nombre;
                $errorMessage = "Tiene problemas con el ID SERVICIO: " . $codigoNombre . " para el tipo de financiamiento: " . $this->IdTipoFinanciamiento . ". Consulte al ADMINISTRADOR DEL SISTEMA.";
                throw new \Exception($errorMessage);
            }
            $producto->Precio = $precio->PrecioUnitario;
        }

        return $producto;
    }

    public function calPuntoCargaAtencion(): ?PuntoCarga
    {
        $puntoCarga = null;
        if ($this->IdTipoServicio == TipoServicio::CONSULTA_EXTERNA) {
            $puntoCarga =  PuntoCarga::find(PuntoCarga::ADMISION_CE);
        } else if ($this->IdTipoServicio == TipoServicio::HOSPITALIZACION) {
            dd('calcular el punto de carga para la admision en hospitalizacion');
            // $puntoCarga =  PuntoCarga::find(PuntoCarga::ADMISION_HOSP);
        } else if ($this->IdTipoServicio == TipoServicio::EMERGENCIA) {
            $puntoCarga =  PuntoCarga::find(PuntoCarga::ADMISION_EMER);
        }
        return $puntoCarga;
    }

    public function buildTramaRecibirCita(){

        $empleado = Empleado::find(userId());
        $ipressOrigen = Establecimiento::where('Codigo', param('DATOS_GENERALES.CODIGO'))->first();
        $empleadoMedico = $this->MedicoIngreso->Empleado;
        
        $trama = [
            'codUnicoDestino' => ltrim($ipressOrigen? $ipressOrigen->CodigoSusalud : null,'0'),
            'idReferencia' => $this->DatosAdicionales->IdReferenciaOrigen,
            'datosCita' => [
                'consultorio' => $this->ServicioIngreso->Nombre,
                'fecha' => $this->FechaIngreso->format('Ymd'),
                'hora' =>  Carbon::parse($this->HoraIngreso)->format('H:i:s'),
                'turno' => $this->HoraIngreso <= '13:59' ? 'M' : 'T'
            ],
            'datosMedico' =>[
                'nombres' => $empleadoMedico->Nombres,
                'apellidoMaterno' => $empleadoMedico->ApellidoMaterno,
                'apellidoPaterno' => $empleadoMedico->ApellidoPaterno,
                'fechaNacimiento' => $empleadoMedico->FechaNacimiento->format('Ymd'),
                'nroDocumento' => $empleadoMedico->NroDocumento,
                'sexo' => $empleadoMedico->IdTipoSexo==1? 'M': ($empleadoMedico->IdTipoSexo==2? 'F': null),
                'tipoDocumento' => $empleadoMedico->TipoDocumento->CodigoRefcon,
                'idcolegio' => $empleadoMedico->TipoEmpleado->ProfesionRefcon->CodigoColegio,
                'idprofesion' => $empleadoMedico->TipoEmpleado->ProfesionRefcon->Codigo,
            ],
            'personalRegistra' =>[
                'nombres' => $empleado->Nombres,
                'apellidoMaterno' => $empleado->ApellidoMaterno,
                'apellidoPaterno' => $empleado->ApellidoPaterno,
                'fechaNacimiento' => $empleado->FechaNacimiento->format('Ymd'),
                'nroDocumento' => $empleado->NroDocumento,
                'sexo' => $empleado->IdTipoSexo==1? 'M': ($empleado->IdTipoSexo==2? 'F': null),
                'tipoDocumento' => $empleado->TipoDocumento->CodigoRefcon,
                'idcolegio' => $empleado->TipoEmpleado->ProfesionRefcon->CodigoColegio,
                'idprofesion' => $empleado->TipoEmpleado->ProfesionRefcon->Codigo,
            ],
        ];

        return $trama;
    }
}
