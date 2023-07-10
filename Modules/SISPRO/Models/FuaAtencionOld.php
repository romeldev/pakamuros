<?php

namespace Modules\SISPRO\Models;

use App\Models\ModelSISPRO;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\SisFiliacion;
use App\SIGH\Models\Maestra\Establecimiento;
use Modules\SIS\Models\Fua;
use Modules\SIS\Models\InstitucionEducativa;
use Modules\SISPRO\Models\Maestra\CategoriaEess;
use Modules\SISPRO\Models\Maestra\Etnia;
use Modules\SISPRO\Models\Maestra\Iiee;
use Modules\SISPRO\Models\Maestra\OrigenPersonal;
use Modules\SISPRO\Models\Maestra\TipoAtencion;
use Modules\SISPRO\Models\Maestra\TipoDocumento;
use Modules\SISPRO\Traits\FuaGenerateExcel;

class FuaAtencionOld extends ModelSISPRO {

    use FuaGenerateExcel;

    protected $table = 'fua_atenciones';

    protected $primaryKey =  'IdFuaAtencion';

    public $timestamps = false;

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
        'IdTurnoIE',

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

        'Observaciones',
    ];

    protected $casts = [
        //colegio
        'IdNivelIE' => 'integer',
        'IdGradoIE' => 'integer',
        'IdTurnoIE' => 'integer',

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

    public function iiee()
    {
        return $this->belongsTo(Iiee::class, 'CodigoIE', 'Codigo')->withDefault();
    }

    public function fuaResponsable()
    {
        return $this->hasOne(FuaResponsable::class, 'IdFuaAtencion', 'IdFuaAtencion')->withDefault();
    }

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
        return $this->belongsTo(SisFiliacion::class, 'IdSiasis', 'idSiasis');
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
        $this->fuaResponsable()->delete();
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
        if($this->CodigoIE) {
            $this->IdNivelIE = $request->IdNivelIE;
            $this->IdGradoIE = $request->IdGradoIE;
            $this->SeccionIE = $request->SeccionIE;
            $this->IdTurnoIE = $request->IdTurnoIE;
        }else{
            $this->IdNivelIE = null;
            $this->IdGradoIE = null;
            $this->SeccionIE = null;
            $this->IdTurnoIE = null;
        }

        // Personal que atiende
        $this->PersonalAtiende = $request->PersonalAtiende;
        if( $this->PersonalAtiende == OrigenPersonal::ORFERTA_FLEXIBLE){
            $this->CodigoOfertaFlexible = $request->CodigoOfertaFlexible;
        }else {
            $this->CodigoOfertaFlexible = null;
        }

        $this->IdLugarAtencion = $request->IdLugarAtencion;
        $this->IdTipoAtencion = $request->IdTipoAtencion;

        if( $this->IdTipoAtencion == TipoAtencion::REFERENCIA){
            $this->OrigenRefRenaes = $request->OrigenRefRenaes;
            $this->OrigenRefNumero = $request->OrigenRefNumero;
        }else{
            $this->OrigenRefRenaes = null;
            $this->OrigenRefNumero = null;
        }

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
        if(in_array($this->IdCondicionMaterna, [1, 2])){
            $this->FechaParto = $request->FechaParto;
        }else{
            $this->FechaParto = null;
        }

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
        $this->CodigoPrestacion = $request->CodigoPrestacion;
        if( in_array($this->IdModalidadAtencion, [2,3,6]) ){
            $this->CpAutorizacion = $request->CpAutorizacion;
            $this->CpMonto = $request->CpMonto;
        }else{
            $this->CpAutorizacion = null;
            $this->CpMonto = null;
        }

        // Hospitalizacion
        $this->FechaIngresoHos = $request->FechaIngresoHos;
        $this->FechaAltaHos = $request->FechaAltaHos;


        if( $this->IdDestinoAsegurado == 9 ){
            $this->FechaCorteAdmin = $request->FechaCorteAdmin;
        }else {
            $this->FechaCorteAdmin = null;
        }

        // Salida
        $this->IdDestinoAsegurado = $request->IdDestinoAsegurado;
        if( in_array($this->IdDestinoAsegurado, [3,4,5,6]) ){
            $this->DestinoRefRenaes = $request->DestinoRefRenaes;
            $this->DestinoRefNumero = $request->DestinoRefNumero;
        }else{
            $this->DestinoRefRenaes = null;
            $this->DestinoRefNumero = null;
        }

        $this->Observaciones = $request->Observaciones;

        $this->save();

        $this->saveAdicional($request);
        $this->saveFuaResponsable($request->Responsable);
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

    public function saveFuaResponsable($data)
    {
        $this->FuaResponsable->IdEmpleado = $data['IdEmpleado'];
        $this->FuaResponsable->IdTipoDocumento = $data['IdTipoDocumento'];
        $this->FuaResponsable->NumeroDocumento = $data['NumeroDocumento'];
        $this->FuaResponsable->IdTipoPersonal = $data['IdTipoPersonal'];
        $this->FuaResponsable->IdEspecialidad = $data['IdEspecialidad'];
        $this->FuaResponsable->EsEgresado = $data['EsEgresado'];
        $this->FuaResponsable->Colegiatura = $data['Colegiatura'];
        $this->FuaResponsable->Rne = $data['Rne'];
        $this->FuaResponsable->save();
        // dd('FuaResponsable', $this->FuaResponsable->toArray());
        return $this->FuaResponsable;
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
        $this->fuaAtencionDiagnosticos()->delete();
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
        $this->fuaAtencionMedicamentos()->delete();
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
        $this->fuaAtencionInsumos()->delete();
        $this->fuaAtencionInsumos()->saveMany($detalles);
        // dd('insumos', $detalles->toArray());
        return $detalles;
    }

    public function saveFuaAtencionProcedimientos($data)
    {
        $detalles = collect($data)->map(function($row){
            $row['NumeroDx'] = $this->fuaAtencionDiagnosticos->where('CodigoDx', $row['CodigoDx'])->first()->NumeroDx;
            return new FuaAtencionProcedimiento($row);
        });
        $this->fuaAtencionProcedimientos()->delete();
        $this->fuaAtencionProcedimientos()->saveMany($detalles);
        // dd('procedimientos', $detalles->toArray());
        return $detalles;
    }

    public function getTramaAttribute()
    {
        $codigoUdr = parametro(305);

        $categoriaEess = CategoriaEess::find(parametro(303));

        $puntoDigitacion = parametro(304);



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
        $trama[] = $this->sisFiliacion->AfiliacionNroIntegrante;

        // 20. Tipo de tabla del contrato del asegurado SIS
        $trama[] = $this->sisFiliacion->Codigo;

        // 21. Identificador del contrato del asegurado SIS
        $trama[] = $this->sisFiliacion->idSiasis;

        // 22. Plan de cobertura del asegurado
        $trama[] = $this->sisFiliacion->IdPlan;

        // 23. Grupo poblacional de asegurado
        $trama[] = null; // TODO: Si viene en la consulta pero no se guarda en db

        // 24. Tipo de documento de identidad del asegurado
        $trama[] = $this->sisFiliacion->DocumentoTipo;

        // 25. Número de documento de identidad del asegurado
        $trama[] = $this->sisFiliacion->DocumentoNumero;

        // 26. Apellido paterno del asegurado
        $trama[] = $this->sisFiliacion->Paterno;

        // 27. Apellido materno del asegurado
        $trama[] = $this->sisFiliacion->Materno;

        // 28. Primer nombre del asegurado
        $trama[] = $this->sisFiliacion->Pnombre;

        // 29. Otros nombres del asegurado
        $trama[] = $this->sisFiliacion->Onombres;

        // 30. Fecha de nacimiento
        $trama[] = $this->sisFiliacion->Fnacimiento->format('d/m/Y');

        // 31. Sexo del asegurado
        $trama[] = $this->sisFiliacion->Genero;

        // 32. Código del distrito del asegurado
        $trama[] = $this->sisFiliacion->IdDistritoDomicilio;

        // 33. Historia clínica del asegurado
        $trama[] = $this->NumeroHistoria;

        // 34. Tipo de atención
        $trama[] = $this->IdTipoAtencion;

        // 35. Condición materna del asegurado
        $trama[] = $this->IdCondicionMaterna;

        // 36. Modalidad de atención
        $trama[] = $this->IdModalidadAtencion;

        // 37. Número de autorización (Obligatorio si ate#36 es “2”, “3” o “6”)
        $trama[] = $this->CpAutorizacion;

        // 38. Monto autorizado por el concepto prestacional (Obligatorio si ate#36 es “2”, “3” o “6”)
        $trama[] = $this->CpMonto;

        // 39. Fecha y hora de la atención
        $trama[] = $this->FechaAtencion->format('d/m/Y H:i');

        // 40. RENAES de la IPRESS de referencia
        $trama[] = $this->OrigenRefRenaes;

        // 41. Número de hoja de referencia
        $trama[] = $this->OrigenRefNumero;

        // 42. Prestación principal de la atención
        $trama[] = $this->CodigoPrestacion;


        // 43. Personal que atiende
        $trama[] = $this->PersonalAtiende;

        // 44. Lugar de atención
        $trama[] = $this->IdLugarAtencion;

        // 45. Destino del asegurado
        $trama[] = $this->IdDestinoAsegurado;

        // 46. Fecha de ingreso a hospitalización
        $trama[] = null;

        // 47. Fecha de alta de la hospitalización
        $trama[] = null;

        // 48. RENAES de la IPRESS a la que se refiere/contrarefiere
        $trama[] = $this->DestinoRefRenaes;

        // 49. Número de hoja de referencia/contrareferencia
        $trama[] = $this->DestinoRefNumero;

        // 50. Fecha de parto o fecha probable de parto
        $trama[] = $this->FechaParto? $this->FechaParto->format('d/m/Y') : null;

        // 51. Grupo de riesgo vacuna HVB (Hepatitis Viral B)
        $trama[] = '00';

        // 52. Institución educativa
        $trama[] = $this->CodigoIE;

        // 53. Nivel educativo en el que cursa el asegurado de la institución educativa
        $trama[] = $this->IdNivelIE;

        // 54. Grado educativo en el que cursa el asegurado de la institución educativa
        $trama[] = $this->IdGradoIE;

        // 55. Sección educativa en el que cursa el asegurado de la institución educativa
        $trama[] = $this->SeccionIE;

        // 56. Turno educativo en el que cursa el asegurado de la institución educativa
        $trama[] = $this->IdTurnoIE;

        // 57. Indica si el asegurado está cursando como educación especial en la institución educativa
        $trama[] = null;

        // 58. Anexo de la institución educativa
        $trama[] = null;

        // 59. Fecha de fallecimiento del asegurado
        $trama[] = $this->FechaFallecimiento? $this->FechaFallecimiento->format('d/m/Y') : null;

        // 60. RENAES de la IPRESS de oferta flexible que atiende
        $trama[] = '?';

        // 61. Etnia
        $trama[] = $this->IdEtnia;

        // 62. Institución Administradora de Fondos de Aseguramiento en Salud (IAFAS)
        $trama[] = null;

        // 63. Seguro de la IAFAS
        $trama[] = null;

        // 64. Unidad de Prestación de Servicio (UPS)
        $trama[] = '?';

        // 65. Fecha de corte administrativo
        $trama[] = $this->FechaCorteAdmin? $this->FechaCorteAdmin->format('d/m/Y') : null;

        // 66. UDR de código autorización de reporte vinculado
        $trama[] = null;

        // 67. Lote de código autorización de reporte vinculado
        $trama[] = null;

        // 68. Secuencia de código autorización de reporte vinculado
        $trama[] = null;

        // 69. DISA o RENAES del FUA vinculado (de acuerdo a la numeración)
        $trama[] = null;

        // 70. Lote del FUA vinculado
        $trama[] = null;

        // 71. Número de FUA vinculado
        $trama[] = null;

        // 72. Tipo de documento del responsable de la atención
        $trama[] = $this->fuaResponsable->IdTipoDocumento;

        // 73. Número de documento del responsable de la atención
        $trama[] = $this->fuaResponsable->IdTipoDocumento;

        // 74. Tipo de personal de salud del responsable de la atención
        $trama[] = $this->fuaResponsable->IdTipoPersonal;

        // 75. Especialidad del responsable de la atención
        $trama[] = $this->fuaResponsable->IdEspecialidad;

        // 76. Indica si el responsable de la atención es egresado
        $trama[] = $this->fuaResponsable->EsEgresado;

        // 77. Colegiatura del responsable de la atención
        $trama[] = $this->fuaResponsable->Colegiatura;

        // 78. RNE del responsable de la atención
        $trama[] = $this->fuaResponsable->Rne;

        // 79. Período de producción
        $trama[] = $this->FechaAtencion->format('Y');

        // 80. Mes de producción
        $trama[] = $this->FechaAtencion->format('m');

        $digitador = Empleado::find(auth()->id());

        // 81. Tipo de documento del digitador que registra la atención
        $trama[] = $digitador->TipoDocumento->CodigoSIS;

        // 82. Número de documento del digitador que registra la atención
        $trama[] = trim($digitador->DNI);

        // 83. Fecha y hora de registro de la atención
        $trama[] = $this->FechaAtencion->format('d/m/Y H:i');

        // 84. Observación consignada para la atención
        $trama[] = $this->Observaciones;

        // 85. Versión del aplicativo con el que se registró la atención
        $trama[] = env('APP_VERSION', '1.0.0');

        // 86. Código de autorización emitido por el módulo SITEDS, asociado a este FUA
        $trama[] = null;

        return implode('|', $trama);
     }
}
