<?php

namespace Modules\SIS\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\DocIdentidad;
use App\SIGH\Models\Maestra\Establecimiento;
use App\SIGH\Models\Maestra\Etnia;

class FuaAtencion extends ModelBase {

    protected $table = 'fua_atenciones';

    protected $primaryKey =  null;

    public $incrementing = false;

    public $timestamps = false;

    const PA_IPRESS = 1;
    const PA_ITINERANTE = 2;
    const PA_OFERTAFLEX = 3;

    protected $fillable = [
        'FuaDisa',
        'FuaLote',
        'FuaNumero',

        'IdAtencion',
        'IpressRenaes',

        // Colegio
        'CodigoIE',
        'IdNivelIE',
        'IdGradoIE',
        'SeccionIE',

        // Personal que atiende
        'PersonalAtiende',
        'CodigoOfertaFlexible',
        'IdLugarAtencion',
        'IdTipoAtencion',
        'OrigenRefRenaes',
        'OrigenRefNumero',

        // Datos del asegurado/Usuario
        'IdTipoDocumento',
        'NumeroDocumento',
        'NumeroHistoria',
        'ApellidoPaterno',
        'ApellidoMaterno',
        'PrimerNombre',
        'OtrosNombres',
        'IdSexo',
        'IdEtnia',
        'IdEdad',
        'Edad',
        'IdCondicionMaterna',
        'FechaParto',
        'FechaNacimiento',
        'FechaFallecimiento',
        'AfiliacionDisa',
        'AfiliacionTipoFormato',
        'AfiliacionNroFormato',

        // Datos de la atencion
        'FechaAtencion',
        'CodigoUps',
        'CodigoAutorizacion',
        'NroFuaVincular',

        // Concepto Prestacional
        'IdModalidadAtencion',
        'CpAutorizacion',
        'CpMonto',
        'CodigoPrestacion',

        // Hospitalizacion
        'FechaIngresoHos',
        'FechaAltaHos',
        'FechaCorteAdmin',

        // Salida
        'IdDestinoAsegurado',
        'DestinoRefRenaes',
        'DestinoRefNumero',
    ];

    protected $casts = [
        // Personal que atiende
        'PersonalAtiende' => 'integer',
        'IdLugarAtencion' => 'integer',
        'IdTipoAtencion' => 'integer',

        // Datos del asegurado/Usuario
        'IdTipoDocumento' => 'integer',
        'IdSexo' => 'integer',
        'IdEtnia' => 'integer',
        'IdEdad' => 'integer',
        'Edad' => 'integer',
        'IdCondicionMaterna' => 'integer',
        'FechaParto' => 'date',
        'FechaNacimiento' => 'date',
        'FechaFallecimiento' => 'date',

        // Datos de la atencion
        'IdAtencion' => 'integer',
        'FechaAtencion' => 'datetime',

        // Concepto Prestacional
        'IdModalidadAtencion' => 'integer',

        // Hospitalizacion
        'FechaIngresoHos' => 'date',
        'FechaAltaHos' => 'date',
        'FechaCorteAdmin' => 'date',

        // Otros datos de salida
        'IdDestinoAsegurado' => 'integer',
    ];

    public function establecimientoOrigen()
    {
        return $this->belongsTo(Establecimiento::class, 'OrigenRefRenaes', 'Codigo')->withDefault();
    }

    public function etnia()
    {
        return $this->belongsTo(Etnia::class, 'IdEtnia', 'codetni')->withDefault();
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }

    public function tipoDocumento()
    {
        return $this->belongsTo(DocIdentidad::class, 'IdTipoDocumento', 'IdDocIdentidad');
    }

    public function fuaAtencionDiagnosticos()
    {
        return $this->hasMany(FuaAtencionDiagnostico::class, 'IdAtencion', 'IdAtencion');
    }

    public function fuaAtencionMedicamentos()
    {
        return $this->hasMany(FuaAtencionMedicamento::class, 'IdAtencion', 'IdAtencion');
    }

    public function fuaAtencionProcedimientos()
    {
        return $this->hasMany(FuaAtencionProcedimiento::class, 'IdAtencion', 'IdAtencion');
    }

    public static function personalAtiendeOptions()
    {
        return collect([
            (object) [ 'value' => self::PA_IPRESS, 'text' => 'DE LA IPRESS' ],
            (object) [ 'value' => self::PA_ITINERANTE, 'text' => 'ITINERANTE' ],
            (object) [ 'value' => self::PA_OFERTAFLEX, 'text' => 'OFERTA FLEXIBLE' ],
        ]);
    }

    public function saveData($request)
    {
        $fua = Fua::first();

        $this->FuaDisa = $fua->FuaDisa;
        $this->FuaLote = $fua->FuaLote;
        $this->FuaNumero = $fua->NextNumber;
        // $fua->updateNextNumber();

        $this->IpressRenaes = $request->IpressRenaes;

        // Colegio
        $this->CodigoIE = $request->CodigoIE;
        $this->IdNivelIE = $request->IdNivelIE;
        $this->IdGradoIE = $request->IdGradoIE;
        $this->SeccionIE = $request->SeccionIE;

        // Personal que atiende
        $this->PersonalAtiende = $request->PersonalAtiende;
        $this->CodigoOfertaFlexible = $request->CodigoOfertaFlexible;
        $this->IdLugarAtencion = $request->IdLugarAtencion;
        $this->IdTipoAtencion = $request->IdTipoAtencion;
        $this->OrigenRefRenaes = $request->OrigenRefRenaes;
        $this->OrigenRefNumero = $request->OrigenRefNumero;

        // Datos del asegurado/Usuario
        $this->IdTipoDocumento = $request->IdTipoDocumento;
        $this->NumeroDocumento = $request->NumeroDocumento;
        $this->NumeroHistoria = $request->NumeroHistoria;
        $this->ApellidoPaterno = $request->ApellidoPaterno;
        $this->ApellidoMaterno = $request->ApellidoMaterno;
        $this->PrimerNombre = $request->PrimerNombre;
        $this->OtrosNombres = $request->OtrosNombres;
        $this->IdSexo = $request->IdSexo;
        $this->IdEtnia = $request->IdEtnia;
        $this->IdEdad = $request->IdEdad;
        $this->Edad = $request->Edad;
        $this->IdCondicionMaterna = $request->IdCondicionMaterna;
        $this->FechaParto = $request->FechaParto;
        $this->FechaNacimiento = $request->FechaNacimiento;
        $this->FechaFallecimiento = $request->FechaFallecimiento;

        $this->AfiliacionDisa = $request->AfiliacionDisa;
        $this->AfiliacionTipoFormato = $request->AfiliacionTipoFormato;
        $this->AfiliacionNroFormato = $request->AfiliacionNroFormato;

        // Datos de la atencion
        $this->IdAtencion = $request->IdAtencion;
        $this->FechaAtencion = $request->FechaAtencion;
        $this->CodigoUps = $request->CodigoUps;
        $this->CodigoAutorizacion = $request->CodigoAutorizacion;
        $this->NroFuaVincular = $request->NroFuaVincular;

        // Concepto Prestacional
        $this->IdModalidadAtencion = $request->IdModalidadAtencion;
        $this->CpAutorizacion = $request->CpAutorizacion;
        $this->CpMonto = $request->CpMonto;
        $this->CodigoPrestacion = $request->CodigoPrestacion;

         // Hospitalizacion
        $this->FechaIngresoHos = $request->FechaIngresoHos;
        $this->FechaAltaHos = $request->FechaAltaHos;
        $this->FechaCorteAdmin = $request->FechaCorteAdmin;

        $this->saveFuaAtencionDiagnosticos($request->Diagnosticos);
        $this->saveFuaAtencionMedicamentos($request->Medicamentos);
        $this->saveFuaAtencionProcedimientos($request->Procedimientos);

        $this->save();

        $this->load([
            'FuaAtencionDiagnosticos',
            'FuaAtencionMedicamentos',
            'FuaAtencionProcedimientos',
        ]);

        // dd('FuaAtencion', $this->toArray());
        return $this;
    }

    public function saveFuaAtencionDiagnosticos($data)
    {
        $diagnosticos = collect($data)->map(function($row){
            return new FuaAtencionDiagnostico($row);
        });
        $this->fuaAtencionDiagnosticos()->saveMany($diagnosticos);
        return $diagnosticos;
    }

    public function saveFuaAtencionMedicamentos($data)
    {
        $medicamentos = collect($data)->map(function($row){
            return new FuaAtencionMedicamento($row);
        });
        $this->fuaAtencionMedicamentos()->saveMany($medicamentos);
        return $medicamentos;
    }

    public function saveFuaAtencionProcedimientos($data)
    {
        $procedimientos = collect($data)->map(function($row){
            return new FuaAtencionProcedimiento($row);
        });
        $this->fuaAtencionProcedimientos()->saveMany($procedimientos);
        return $procedimientos;
    }
}
