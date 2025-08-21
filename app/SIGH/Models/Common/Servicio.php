<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use App\SIGH\Models\Facturacion\PuntoCarga;
use App\SIGH\Models\Maestra\Edad;
use App\SIGH\Models\Maestra\Especialidad;
use App\SIGH\Models\Maestra\TipoServicio;
use App\SIGH\Models\Maestra\UpsRenaes;
use App\SIGH\Models\ConsultaExterna\ProgramacionMedica;

class Servicio extends ModelSIGH {

    protected $table = 'SIGH.dbo.Servicios';

    protected $primaryKey = 'IdServicio';

    const TIPO_EMER_ADULTO = 1;
    const TIPO_EMER_MADRE_NINO = 2;

    const ESTADO_HABILITADO = 1;
    const ESTADO_DESACTIVADO = 0;

    const RUPTURA_ACTIVA = 0;
    const RUPTURA_INACTIVA = 1;

    protected $fillable = [
        'Nombre',
        'IdEspecialidad',
        'IdTipoServicio',
        'Codigo',
        'SVG',
        'IdProducto',
        'soloTipoSexo',
        'maximaEdad',
        'codigoServicioSEM',
        'ubicacionSEM',
        'codigoServicioHIS',
        'CostoCeroCE',
        'MinimaEdad',
        'idEstado',
        'Triaje',
        'EsObservacionEmergencia',
        'UsaModuloNinoSano',
        'UsaModuloMaterno',
        'UsaModuloOdontologico',
        'UsaGalenHos',
        'TipoEdad',
        'UsaFUA',
        'codigoServicioSuSalud',
        'codigoServicioFUA',
        'FuaTipoAnexo2015',
        'codigoServicioRenaes',
        'usaNacimiento',
        'MaxCuposCitasHoySIS',
        'MaxCuposCitasAdelandatasSIS',
        'MaxCuposCitasAdelantadas',
        'MaxCuposAdicionales',
        'emergenciaCorrelativo',
        'NoUsaMensajeTexto',

        'RupturaAdscripcion',

        // (new)
        'EsTriaje',
        'NoUsaMensajeTexto',
        'TipoEmergencia',
        'UsaGalenHos',
        'SincronizaLab',
        'RegistraCondicionMaterna',
        'UsaModuloOdontologico',
        'GeneraFuaEnBuzon',
        'EsTopico',
        'GeneraOrden',
        'HisProgramas',
        'TopicoAmbulatorio',
        'VigenciaReceta',
        'EsProcedimiento',
        'GeneraCitaRefcon',
        'EsTerapia'
    ];

    protected $casts = [
        'IdEspecialidad' => 'integer',
        'IdTipoServicio' => 'integer',
        'IdProducto' => 'integer',
        'idEstado' => 'integer',
        'EsObservacionEmergencia' => 'boolean',
        'UsaFUA' => 'boolean',
        'UsaGalenHos' => 'boolean',
        'UsaModuloMaterno' => 'boolean',
        'UsaModuloOdontologico' => 'boolean',
        'RegistraCondicionMaterna' => 'boolean',
        'Triaje' => 'boolean',

        'EsTriaje' => 'boolean',
        'TipoEmergencia' => 'integer',
        'GeneraFuaEnBuzon' => 'boolean',
        'GeneraOrden' => 'boolean',
        'EsTopico' => 'boolean',
        'HisProgramas' => 'boolean',
        'TopicoAmbulatorio' => 'boolean',
        'VigenciaReceta' => 'integer',
        'EsProcedimiento' => 'boolean',
        'GeneraCitaRefcon' => 'boolean',
        'EsTerapia' => 'boolean'
    ];

    public static function serviciosQueSonPuntosCarga($IdTipoServicio)
    {
        $data = \DB::connection('sigh')->select("exec DevuelveServiciosQueSonPuntosCarga '($IdTipoServicio) and  dbo.Servicios.idEstado=1 ORDER BY dbo.TiposServicio.Descripcion,dbo.Servicios.Nombre'");
        return collect($data)->map(function($item) {
            return [
                'IdServicio' => (int) $item->IdServicio,
                'IdPuntoCarga' => (int) $item->IdPuntoCarga,
                'DservicioHosp' => $item->DservicioHosp,
            ];
        });
    }

    public function puntoCarga()
    {
        return $this->hasOne(PuntoCarga::class, 'idServicio', 'IdServicio')->withDefault();
    }

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdServicio,
                'text'  => $item->Nombre,
                'EsObservacionEmergencia' => $item->EsObservacionEmergencia,
            ];
        });
    }

    public function getGeneraFuaEnCitaAttribute()
    {
        return !!$this->UsaGalenHos;
    }    public function codigosPrestacionales()
    {
        return $this->hasMany(ServicioCodPrestacional::class, 'idservicio', 'IdServicio');
    }


    public function codigoPrestacional()
    {
        return $this->hasOne(ServicioCodPrestacional::class, 'idservicio', 'IdServicio')->withDefault();
        // return $this->hasOne(ServicioCodPrestacional::class, 'idservicio', 'IdServicio')->withDefault();
    }

    public function upsRenaes()
    {
        return $this->belongsTo(UpsRenaes::class, 'codigoServicioRenaes', 'UPS')->withDefault();
    }

    public function tipoServicio()
    {
        return $this->belongsTo(TipoServicio::class, 'IdTipoServicio', 'IdTipoServicio')->withDefault();
    }

    public function tipoEdadd()
    {
        return $this->belongsTo(Edad::class, 'TipoEdad', 'IdTipoEdad');
    }

    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class, 'IdEspecialidad', 'IdEspecialidad')->withDefault();
    }

    public function producto()
    {
        return $this->belongsTo(CatalogoServicio::class, 'IdProducto', 'IdProducto');
    }

    public function camas()
    {
        return $this->hasMany(Cama::class, 'IdServicioPropietario', 'IdServicio');
    }
    public function camasDisp()
    {
        return $this->hasMany(Cama::class, 'IdServicioUbicacionActual', 'IdServicio');
    }

    public function programaciones()
    {
        return $this->hasMany(ProgramacionMedica::class, 'IdServicio', 'IdServicio');
    }

    public function medicosProgramados()
    {
        return $this->hasManyThrough(Medico::class, ProgramacionMedica::class, 'IdServicio', 'IdMedico', 'IdServicio', 'IdMedico');
    }

    public function validarSexoYEdad($IdTipoSexo, $IdTipoEdad, $Edad)
    {
        $errors = null;
        $edadEnDias = Edad::convertToDays($IdTipoEdad, $Edad);

        if( trim($this->soloTipoSexo)!='' && $this->soloTipoSexo!=3 ){
            if($this->soloTipoSexo != $IdTipoSexo) {
                $errors[] = "El Sexo del paciente no aplica en este servicio";
            }
        }

        if($this->MinimaEdad && $edadEnDias < $this->MinimaEdad) {
            $errors[] = "La edad(-) del paciente no aplica en este servicio";
        }
        if($this->maximaEdad && $edadEnDias > $this->maximaEdad) {
            $errors[] = "La edad(+) del paciente no aplica en este servicio";
        }

        return $errors;
    }

    public function validarSexo($IdTipoSexo)
    {
        $errors = null;

        if( trim($this->soloTipoSexo)!='' && $this->soloTipoSexo!=3 ){
            if($this->soloTipoSexo != $IdTipoSexo) {
                $errors[] = "El Sexo del paciente no aplica en este servicio";
            }
        }

        return $errors;
    }

    public function validarEdad($IdTipoEdad, $Edad)
    {
        $errors = null;
        $edadEnDias = Edad::convertToDays($IdTipoEdad, $Edad);

        if($this->MinimaEdad && $edadEnDias < $this->MinimaEdad) {
            $errors[] = "La edad(-) del paciente no aplica en este servicio";
        }
        if($this->maximaEdad && $edadEnDias > $this->maximaEdad) {
            $errors[] = "La edad(+) del paciente no aplica en este servicio";
        }

        return $errors;
    }

    public function getCodigoPrestacionalFuaAttribute(){

        $codigos = $this->codigosPrestacionales->toArray();
        if(count($codigos) == 1) return $codigos[0]['FuaCodigoPrestacion'];
        else return null;

    }
}
