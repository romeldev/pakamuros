<?php

namespace Modules\SISPRO\Models;

use App\Models\ModelSISPRO;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\SisFiliacion;
use App\SIGH\Models\Maestra\Establecimiento;
use Modules\SIS\Models\Fua;
use Modules\SISPRO\Models\Maestra\CategoriaEess;
use Modules\SISPRO\Models\Maestra\Etnia;
use Modules\SISPRO\Models\Maestra\TipoDocumento;
use Modules\SISPRO\Traits\FuaGenerateExcel;

class FuaAtencion extends ModelSISPRO {

    use FuaGenerateExcel;

    protected $table = 'fua_atenciones';

    protected $primaryKey =  'IdFuaAtencion';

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
        'IdSiasis',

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
        'IdEtnia' => 'string',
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

    public function ipress()
    {
        return $this->belongsTo(Establecimiento::class, 'IpressRenaes', 'Codigo')->withDefault();
    }

    public function etnia()
    {
        return $this->belongsTo(Etnia::class, 'IdEtnia', 'IdEtnia')->withDefault();
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }

    public function adicional()
    {
        return $this->hasOne(FuaAtencionAdicional::class, 'IdFuaAtencion', 'IdFuaAtencion')->withDefault();
    }

    public function tipoDocumento()
    {
        return $this->belongsTo(TipoDocumento::class, 'IdTipoDocumento', 'IdTipoDocumento');
    }

    public function fuaAtencionDiagnosticos()
    {
        return $this->hasMany(FuaAtencionDiagnostico::class, 'IdFuaAtencion', 'IdFuaAtencion');
    }

    public function fuaAtencionMedicamentos()
    {
        return $this->hasMany(FuaAtencionMedicamento::class, 'IdFuaAtencion', 'IdFuaAtencion');
    }

    public function fuaAtencionInsumos()
    {
        return $this->hasMany(FuaAtencionInsumo::class, 'IdFuaAtencion', 'IdFuaAtencion');
    }

    public function fuaAtencionProcedimientos()
    {
        return $this->hasMany(FuaAtencionProcedimiento::class, 'IdFuaAtencion', 'IdFuaAtencion');
    }

    public function sisFiliacion()
    {
        // return $this->hasMany(SisFiliacion::class, 'IdSiasis', 'idSiasis');
        return $this->belongsTo(SisFiliacion::class, 'IdSiasis', 'idSiasis');
    }

    public static function personalAtiendeOptions()
    {
        return collect([
            (object) [ 'value' => self::PA_IPRESS, 'text' => 'DE LA IPRESS' ],
            (object) [ 'value' => self::PA_ITINERANTE, 'text' => 'ITINERANTE' ],
            (object) [ 'value' => self::PA_OFERTAFLEX, 'text' => 'OFERTA FLEXIBLE' ],
        ]);
    }

    public function getNroFormatoAttribute()
    {
        return implode('-', [
            $this->FuaDisa,
            $this->FuaLote,
            $this->FuaNumero,
        ]);
    }

    public function deleteData()
    {
        $this->fuaAtencionDiagnosticos()->delete();
        $this->fuaAtencionMedicamentos()->delete();
        $this->fuaAtencionInsumos()->delete();
        $this->fuaAtencionProcedimientos()->delete();
        $this->adicional()->delete();
        return $this->delete();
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
        $this->IdSiasis = $request->IdSiasis;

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

        // Salida
        $this->IdDestinoAsegurado = $request->IdDestinoAsegurado;
        $this->DestinoRefRenaes = $request->DestinoRefRenaes;
        $this->DestinoRefNumero = $request->DestinoRefNumero;

        $this->save();

        $this->saveAdicional($request);
        $this->saveFuaAtencionDiagnosticos($request->Diagnosticos);
        $this->saveFuaAtencionMedicamentos($request->Medicamentos);
        $this->saveFuaAtencionInsumos($request->Insumos);
        $this->saveFuaAtencionProcedimientos($request->Procedimientos);


        $this->load([
            'FuaAtencionDiagnosticos.Diagnostico',
            'FuaAtencionMedicamentos.Producto',
            'FuaAtencionInsumos.Producto',
            'FuaAtencionProcedimientos.Producto',
        ]);

        // dd('fueAtencion', $this->toArray());

        // $this->generateExcel();

        // dd('FuaAtencion', $this->toArray());
        return $this;
    }

    public function saveAdicional($request)
    {
        $this->Adicional->Peso = $request->Peso;
        $this->Adicional->Talla = $request->Talla;
        $this->Adicional->Presion = $request->Presion;
        // de la gestante
        $this->Adicional->GesCpn = $request->GesCpn;
        $this->Adicional->GesEdadGestacional = $request->GesEdadGestacional;
        $this->Adicional->GesAlturaUterina = $request->GesAlturaUterina;
        $this->Adicional->GesPartoVertical = $request->GesPartoVertical;
        $this->Adicional->GesNroCtrlPuerperio = $request->GesNroCtrlPuerperio;
        // Del recien nacido
        $this->Adicional->RnEdadGestacional = $request->RnEdadGestacional;
        $this->Adicional->RnApgar1 = $request->RnApgar1;
        $this->Adicional->RnApgar5 = $request->RnApgar5;
        $this->Adicional->RnCorteTardioCordon = $request->RnCorteTardioCordon;
        // Todos
        $this->Adicional->TodosNroCred = $request->TodosNroCred;
        $this->Adicional->TodosRnPrematuro = $request->TodosRnPrematuro;
        $this->Adicional->TodosBajoPesoNacer = $request->TodosBajoPesoNacer;
        $this->Adicional->TodosEnfCongenita = $request->TodosEnfCongenita;
        $this->Adicional->TodosNroFamiliaresGest = $request->TodosNroFamiliaresGest;
        $this->Adicional->TodosPab = $request->TodosPab;
        $this->Adicional->TodosTabEedpTepsi = $request->TodosTabEedpTepsi;
        $this->Adicional->TodosConsejeriaNutricional = $request->TodosConsejeriaNutricional;
        $this->Adicional->TodosConsejeriaIntegral = $request->TodosConsejeriaIntegral;
        $this->Adicional->TodosImc = $request->TodosImc;

        // Joven y adulto
        $this->Adicional->JoadEvaluacionIntegral = $request->JoadEvaluacionIntegral;
        // Adulto mayor
        $this->Adicional->AdmaVacam = $request->AdmaVacam;
        $this->Adicional->AdmaTamizajeSaludMental = $request->AdmaTamizajeSaludMental;

        // Vacunas
        $this->Adicional->VacunaBcg = $request->VacunaBcg;
        $this->Adicional->VacunaDtp = $request->VacunaDtp;
        $this->Adicional->VacunaApo = $request->VacunaApo;
        $this->Adicional->VacunaAsa = $request->VacunaAsa;
        $this->Adicional->VacunaSpr = $request->VacunaSpr;
        $this->Adicional->VacunaSr = $request->VacunaSr;
        $this->Adicional->VacunaHvb = $request->VacunaHvb;
        $this->Adicional->VacunaInfluenza = $request->VacunaInfluenza;
        $this->Adicional->VacunaParotid = $request->VacunaParotid;
        $this->Adicional->VacunaRubeola = $request->VacunaRubeola;
        $this->Adicional->VacunaRotavirus = $request->VacunaRotavirus;
        $this->Adicional->VacunaDtAdulto = $request->VacunaDtAdulto;
        $this->Adicional->VacunaIpv = $request->VacunaIpv;
        $this->Adicional->VacunaPentaval = $request->VacunaPentaval;
        $this->Adicional->VacunaAntiamarilica = $request->VacunaAntiamarilica;
        $this->Adicional->VacunaAntineumoc = $request->VacunaAntineumoc;
        $this->Adicional->VacunaAntitetanica = $request->VacunaAntitetanica;
        $this->Adicional->VacunaCompletasEdad = $request->VacunaCompletasEdad;
        $this->Adicional->VacunaVph = $request->VacunaVph;
        $this->Adicional->VacunaOtraVacuna = $request->VacunaOtraVacuna;
        $this->Adicional->VacunaGruposRiesgoHvb = $request->VacunaGruposRiesgoHvb;
        $this->Adicional->save();
        // dd('Adicional', $this->Adicional->toArray());
        return $this->Adicional;
    }

    public function saveFuaAtencionDiagnosticos($data)
    {
        $detalles = collect($data)->map(function($row, $key){
            $row['NumeroDx'] = $key +1;
            return new FuaAtencionDiagnostico($row);
        });
        $this->fuaAtencionDiagnosticos()->saveMany($detalles);
        // dd('diagnosticos', $this->fuaAtencionDiagnosticos->toArray());
        return $detalles;
    }

    public function saveFuaAtencionMedicamentos($data)
    {
        $detalles = collect($data)->map(function($row){
            $row['NumeroDx'] = $this->fuaAtencionDiagnosticos->where('CodigoDx', $row['CodigoDx'])->first()->NumeroDx;
            return new FuaAtencionMedicamento($row);
        });
        $this->fuaAtencionMedicamentos()->saveMany($detalles);
        // dd('medicamentos', $detalles->toArray());
        return $detalles;
    }

    public function saveFuaAtencionInsumos($data)
    {
        $detalles = collect($data)->map(function($row){
            $row['NumeroDx'] = $this->fuaAtencionDiagnosticos->where('CodigoDx', $row['CodigoDx'])->first()->NumeroDx;
            return new FuaAtencionInsumo($row);
        });
        $this->fuaAtencionMedicamentos()->saveMany($detalles);
        // dd('insumos', $detalles->toArray());
        return $detalles;
    }


    public function saveFuaAtencionProcedimientos($data)
    {
        $detalles = collect($data)->map(function($row){
            $row['NumeroDx'] = $this->fuaAtencionDiagnosticos->where('CodigoDx', $row['CodigoDx'])->first()->NumeroDx;
            return new FuaAtencionProcedimiento($row);
        });
        $this->fuaAtencionProcedimientos()->saveMany($detalles);
        // dd('procedimientos', $detalles->toArray());
        return $detalles;
    }

    public function getTramaAttribute()
    {
        $codigoUdr = parametro(305);

        $categoriaEess = CategoriaEess::find(parametro(303));

        $puntoDigitacion = parametro(304);

        dd();



        // dd($afiliacion->toArray());


        // 1. Identificador unico de la atencion
        $trama[] = $this->IdFuaAtencion;

        // 2. DISA del FUA de la Atencion
        $trama[] = $this->FuaDisa;

        // 3. Lote del FUA de la atencion
        $trama[] = $this->FuaLote;

        // 4. Numero del formato del FUA de la atencion
        $trama[] = $this->FuaNumero;

        // 5. Unidad Desconcentrada Regional (parametro: 305)
        $trama[] = $codigoUdr;

        // 6. IPRESS que realiza la atencion
        $trama[] = $this->IpressRenaes;

        // 7. Categoria de la IPRESS que realiza la atencion
        $trama[] = $categoriaEess->IdCategoriaEess;

        // 8. Nivel de IPRESS que realiza la atencion
        $trama[] = $categoriaEess->Nivel;

        // 9. Punto de digitación
        $trama[] = $puntoDigitacion;

        // 10. Indica si el FUA es por reconsideración
        $trama[] = 'N';

        // 11. DISA del FUA de reconsideración
        $trama[] = null;

        // 12. Lote del FUA de reconsideración
        $trama[] = null;

        // 13. Número de formato del FUA a reconsiderar
        $trama[] = null;

        // 14. Identificador del Convenio (0 en caso de no existir)
        $trama[] = 0; //TODO

        // 15. Componente del asegurado
        $trama[] = 1; //TODO

        // 16. DISA del formato del asegurado SIS
        $trama[] = $this->sisFiliacion->AfiliacionDisa;

        // 17. Lote del formato del asegurado SIS
        $trama[] = $this->sisFiliacion->AfiliacionTipoFormato;

        // 18. Número del formato del asegurado SIS
        $trama[] = $this->sisFiliacion->AfiliacionNroFormato;

        // 19. Correlativo del integrante del asegurado y secuencia para las inscripciones
        $trama[] = null;

        // 20. Tipo de tabla del contrato del asegurado SIS

        // 21. Identificador del contrato del asegurado SIS

        // 22. Plan de cobertura del asegurado

        // 23. Grupo poblacional de asegurado

        // 24. Tipo de documento de identidad del asegurado






        dd($trama);
     }
}
