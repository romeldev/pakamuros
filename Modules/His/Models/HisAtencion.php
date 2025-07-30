<?php

namespace Modules\His\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Cita;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\ConsultaExterna\AtencionCe;
use App\SIGH\Models\Maestra\Etnia;
use App\SIGH\Models\Maestra\Distrito;
use App\SIGH\Models\Maestra\Edad;
use App\SIGH\Models\Maestra\Establecimiento;
use App\SIGH\Models\Maestra\Pais;
use App\SIGH\Models\Maestra\Sexo;
use Carbon\Carbon;
use Modules\Common\Models\Empleado;
use Modules\Common\Models\UpsHis;
use Modules\His\Traits\HisBuilder;

class HisAtencion extends ModelBase
{
    use HisBuilder;
    protected $table = 'HisAtenciones';
    protected $primaryKey   = "Id";
    public $timestamps      = false;

    const TURNOS = [
            'Mañana' => ['Inicio' => '07:30', 'Fin' => '13:59', 'Codigo' => 'M'],
            'Tarde'  => ['Inicio' => '14:00', 'Fin' => '23:59', 'Codigo' => 'T'],
            //'Noche'  => ['inicio' => '22:00', 'fin' => '05:59'],
    ];

    const TC_NUEVO = 1;

    const TC_REINGRESANTE = 2;

    const TC_CONTINUADOR = 3;

    const GESTANTE = 1;
    const PUERPERA = 2;

    const ACCION_NUEVO = '1';
    const ACCION_ACTUALIZAR = '2';
    const ACCCION_ANULAR = '3'; // ACCION DA ERROR 9000 AL ENVIAR ::VERIFICAR
    
    const ACCION_ELIMINAR = '4'; // IDENTIFICAR LOS ENVIOS ELIMINADOS 

    protected $fillable = [
        "IdAtencion",
        "IdServicio",
        "IdMedico",
        "IdPaciente",
        "FechaIngreso",
        "HoraIngreso",
        "IdTipoServicio",
        "ApellidoPaterno",
        "ApellidoMaterno",
        "PrimerNombre",
        "SegundoNombre",
        "FechaNacimiento",
        "IdTipoDoc",
        "NroDocumento",
        "NroArchivo",
        "IdDistritoProcedencia",
        "IdCentroPobladoProcedencia",
        "IdFinanciamiento",
        "IdEtnia",
        "Edad",
        "IdEdad",
        "IdSexo",
        "Pc",
        "Pab",
        "Peso",
        "Talla",
        "Hb",
        "IdTipoCondicionAlServicio",
        "IdTipoCondicionALEstab",

        "NumeroAfiliacion",
        "EstadoRegistro",
        "IdUps",
        "IdEstablecimiento",
        "Fgdiag",
        "Componente",
        "FechaUltimaRegla",
        "IdCondicionGestante",
        "IdPais",
        "IdEstablecimientoPaciente",
        "IdFlag",
        
        "IdUsuarioCrea",
        //"IdUsuarioModifica",
        "FechaCrea",
        //"FechaModifica",
        "IdEstado",
        "IdCitaMinsa",
        "Observacion",

        "FechaModifica",
        "IdUsuarioModifica",
        "FechaEnvio",
        "IdUsuarioEnvio",
        "Accion",
        "IdPaquete",

        "FechaUltimoResultadoHb",
        "IdPrueba",
    ];

    public $casts = [
        'IdAtencion'        => 'integer',
        'IdUsuarioCrea'     => 'integer',
        'IdServicio'        => 'integer',
        'IdMedico'          => 'integer',
        'IdTipoServicio'    => 'intreger',
        'IdTipoDoc'         => 'integer',
        'NroArchivo'        => 'integer',
        'IdDistritoProcedencia' => 'integer',
        'IdCentroPobladoProcedencia' => 'integer',
        'IdFinanciamiento'  => 'integer',
        'IdEtnia'           => 'string',
        'IdEdad'            => 'integer',
        'IdSexo'            => 'integer',
        'IdTipoCondicionAlServicio' => 'integer',
        'IdTipoCondicionALEstab'    => 'integer',
        'FechaIngreso'     => 'date',
        'FechaNacimiento'   => 'date',
        'FechaCrea'         => 'datetime',
        'IdEstado' => 'integer',
        'IdCondicionGestante' => 'integer',
        'IdPais' => 'integer',
        'FechaUltimaRegla' => 'date',

        "FechaModifica" => 'datetime',
        "IdUsuarioModifica" => 'integer',
        "FechaEnvio" => 'datetime',
        "IdUsuarioEnvio" => 'integer',
        "FechaUltimoResultadoHb" => 'date',
        "IdPrueba" => 'integer',
        'IdUps' => 'integer',
    ];

    public static function tiposCondicion()
    {
        return collect([
            (object)['value' => self::TC_NUEVO, 'text' => 'Nuevo', 'abrev' => 'N'],
            (object)['value' => self::TC_REINGRESANTE, 'text' => 'Reingresante', 'abrev' => 'R'],
            (object)['value' => self::TC_CONTINUADOR, 'text' => 'Continuador', 'abrev' => 'C'],
        ]);
    }

    public static function CondicionesGestante(){
        return collect([
            (object)['value' => self::GESTANTE, 'text' => 'Gestante' ],
            (object)['value' => self::PUERPERA, 'text' => 'Puérpera' ],
        ]);
    }

    public function getIsSentAttribute(){
        return !!$this->IdCitaMinsa;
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

    public function getNombresAttribute()
    {
        return trim(implode(" ", [
            $this->PrimerNombre,
            $this->SegundoNombre,
            //$this->TercerNombre,
        ]));
    }

    public function getApellidosNombresAttribute()
    {
        return trim(implode(" ", [$this->ApellidoPaterno, $this->ApellidoMaterno,  $this->PrimerNombre, $this->SegundoNombre]));
    }

    public function diagnosticos()
    {
        return $this->hasMany(HisDiagnostico::class, 'IdHis', 'Id');
    }

    public function procedimientos()
    {
        return $this->hasMany(HisProcedimiento::class, 'IdHis', 'Id');
    }

    public function etnia()
    {
        return $this->belongsTo(Etnia::class, 'IdEtnia', 'IdEtniaSis')->withDefault();
    }

    public function ups(){
        return $this->belongsTo(UpsHis::class, 'IdUps', 'Id');
    }

    public function estado()
    {
        return $this->belongsTo(HisEstado::class, 'IdEstado', 'Id')->withDefault();
    }

    public function distritoProcedencia()
    {
        return $this->belongsTo(Distrito::class, 'IdDistritoProcedencia', 'IdDistrito')->withDefault();
    }

    public function tipoEdad()
    {
        return $this->belongsTo(Edad::class, 'IdEdad', 'IdTipoEdad');
    }

    public function sexo()
    {
        return $this->belongsTo(Sexo::class,'IdSexo', 'IdTipoSexo');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente')->withDefault();
    }

    public function medico()
    {
        return $this->belongsTo(Medico::class, 'IdMedico', 'IdMedico');
    }

    public function personalAtiendeRegistra()
    {
        return $this->hasOne(HisPersonalAtiendeRegistra::class, 'IdHis','Id')->withDefault();
    }

    public function usuarioCrea()
    {
        return $this->belongsTo(Empleado::class, 'IdUsuarioCrea','IdEmpleado');
    }

    public function usuarioEnvia()
    {
        return $this->belongsTo(Empleado::class, 'IdUsuarioEnvio','IdEmpleado');
    }

    public function atencionCe()
    {
        return $this->hasOne(AtencionCe::class, 'idAtencion','IdAtencion');
    }

    public function atencion()
    {
        return $this->belongsTo(AtencionHis::class, 'IdAtencion','IdAtencion'); 
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'IdServicio','IdServicio'); 
    }

    public function pais()
    {
        return $this->belongsTo(Pais::class, 'IdPais', 'IdPais');
    }

    public function fiananciador()
    {
        return $this->belongsTo(HisFinanciador::class,'IdFinanciamiento','IdCodigoFinancHis');
    }

    public function tipoDocumento()
    {
        return $this->belongsTo(HisTipoDocumento::class,'IdTipoDoc','IdDocHis');
    }

    public function cita()
    {
        return $this->belongsTo(Cita::class, 'IdAtencion', 'IdAtencion');
    }

    public function getActividadesAttribute()
    {   
        return $this->Diagnosticos->map(function($dx){
            return (Object)[
                'Orden'         => $dx->Orden,
                'Descripcion'   => optional($dx->ActividadHis)->Descripcion,
                'TipoDx'        => $dx->TipoDx,
                'IdHisLab'      => $dx->IdHisLab,
                'IdHisLab2'     => $dx->IdHisLab2,
                'IdHisLab3'     => $dx->IdHisLab3,
                'Lab1'          => AtencionHis::Lab($dx->HisLab, $dx->LabsNumericos[0] ?? null),
                'Lab2'          => AtencionHis::Lab($dx->HisLab2, $dx->LabsNumericos[1] ?? null),
                'Lab3'          => AtencionHis::Lab($dx->HisLab3, $dx->LabsNumericos[2] ?? null),
                'Codigo'        => $dx->Codigo,
                'TipoItem'      => $dx->TipoItem,
                'CodigoLote'    => $dx->CodigoLote,
                'LabsNumericos' => $dx->LabsNumericos,
                'ValorNumericoLabs' => $dx->ValorNumericoLabs,
                'TipoAct'       => 'DX',
            ];
        })->concat($this->Procedimientos->map(function($procedimiento){
            return (Object)[
                'Orden' => $procedimiento->Orden,
                'Descripcion'   => optional($procedimiento->ActividadHis)->Descripcion,
                'TipoDx'        => $procedimiento->TipoDx,
                'IdHisLab'      => $procedimiento->IdHisLab,
                'IdHisLab2'     => $procedimiento->IdHisLab2,
                'IdHisLab3'     => $procedimiento->IdHisLab3,
                'Lab1'          => AtencionHis::Lab($procedimiento->HisLab, $procedimiento->LabsNumericos[0] ?? null),
                'Lab2'          => AtencionHis::Lab($procedimiento->HisLab2, $procedimiento->LabsNumericos[1] ?? null),
                'Lab3'          => AtencionHis::Lab($procedimiento->HisLab3, $procedimiento->LabsNumericos[2] ?? null),
                'Codigo'        => $procedimiento->Codigo,
                'TipoItem'      => $procedimiento->TipoItem,
                'CodigoLote'    => $procedimiento->CodigoLote,
                'LabsNumericos' => $procedimiento->LabsNumericos,
                'ValorNumericoLabs' => $procedimiento->ValorNumericoLabs,
                'TipoAct'       => 'PRO',
            ];
        }))
        ->sortBy('Orden')
        ->values();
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

    public function getEdadDescripcionAttribute()
    {
        $edad = Edad::find($this->IdTipoEdad);
        return $edad->Codigo . '-' . $edad->Descripcion;
    }


    public function getIdTipoEdadAttribute()
    {
        if (!$this->FechaNacimiento) return null;
        $years = $this->FechaNacimiento->diff(now())->format('%y');
        if ($years > 0) {
            return Edad::YEARS;
        } else {
            $months = $this->FechaNacimiento->diff(now())->format('%m');
            if ($months > 0) {
                return Edad::MONTHS;
            } else {
                $days = $this->FechaNacimiento->diff(now())->format('%d');
                if ($days > 0) {
                    return Edad::DAYS;
                } else {
                    return Edad::HOURS;
                }
            }
        }
    }

    public function getEdadAttribute()
    {
        if (!$this->FechaNacimiento) return null;

        $IdTipoEdad = $this->IdTipoEdad;

        if ($IdTipoEdad == Edad::YEARS) {
            return $this->FechaNacimiento->diff(now())->format('%y');
        } else if ($IdTipoEdad == Edad::MONTHS) {
            return $this->FechaNacimiento->diff(now())->format('%m');
        } else if ($IdTipoEdad == Edad::DAYS) {
            return $this->FechaNacimiento->diff(now())->format('%d');
        } else if ($IdTipoEdad == Edad::HOURS) {
            return $this->FechaNacimiento->diff(now())->format('%h');
        }

        return null;
    }

    public function getEdadPorTipo($tipoEad){
        if (!$this->FechaNacimiento) return null;

        $IdTipoEdad = $tipoEad;

        if ($IdTipoEdad == Edad::YEARS) {
            return $this->FechaNacimiento->diff(now())->format('%y');
        } else if ($IdTipoEdad == Edad::MONTHS) {
            return $this->FechaNacimiento->diffInMonths(now());
        } else if ($IdTipoEdad == Edad::DAYS) {
            return $this->FechaNacimiento->diffInDays(now());
        } else if ($IdTipoEdad == Edad::HOURS) {
            return $this->FechaNacimiento->diffInHours(now());;
        }

        return null;

    }

    public function getTurnoAttribute(){

        $hora = Carbon::createFromFormat('H:i', $this->HoraIngreso);
        foreach ( HisAtencion::TURNOS as $nombreTurno => $turno) {
            $inicio =  Carbon::createFromFormat('H:i', $turno['Inicio']);
            $fin =  Carbon::createFromFormat('H:i', $turno['Fin']);

            if($hora->between($inicio, $fin)){
                return (Object)[
                    'Nombre' => $nombreTurno,
                    'Codigo' => $turno['Codigo']    
                ];
            }
        }
    }

    public function getEstablecimientoAttribute(){
        return Establecimiento::firstWhere('Codigo', param('DATOS_GENERALES.CODIGO'));
    }


    public function saveHis($request/*, $fill=false*/){

        $this->IdAtencion       = $request->IdAtencion;
        $this->IdPaciente       = $request->IdPaciente;
        $this->NumeroAfiliacion = $request->NumeroAfiliacion;
        $this->IdServicio       = $request->IdServicio;
        $this->IdMedico         = $request->IdMedico;
        $this->IdTipoServicio   = $request->IdTipoServicio;
        $this->ApellidoPaterno  = $request->ApellidoPaterno;
        $this->ApellidoMaterno  = $request->ApellidoMaterno;
        $this->PrimerNombre     = $request->PrimerNombre;
        $this->SegundoNombre    = $request->SegundoNombre;
        $this->FechaNacimiento  = $request->FechaNacimiento;
        $this->IdTipoDoc        = $request->IdTipoDoc;
        $this->NroDocumento     = $request->NroDocumento;
        $this->NroArchivo       = $request->NroArchivo;
        $this->IdDistritoProcedencia = $request->IdDistritoProcedencia;
        $this->IdCentroPobladoProcedencia = $request->IdCentroPobladoProcedencia;
        $this->IdFinanciamiento = $request->IdFinanciamiento;
        $this->IdEtnia          = $request->IdEtnia;
        $this->Edad             = $request->Edad;
        $this->IdEdad           = $request->IdEdad;
        $this->IdSexo           = $request->IdSexo;
        $this->Pc               = $request->Pc;
        $this->Pab              = $request->Pab;
        $this->Peso             = $request->Peso;
        $this->Talla            = $request->Talla;
        $this->Hb               = $request->Hb;
        $this->IdTipoCondicionAlServicio= $request->IdTipoCondicionAlServicio;
        $this->IdTipoCondicionALEstab   = $request->IdTipoCondicionALEstab;
        $this->FechaIngreso     = $request->FechaIngreso;
        $this->HoraIngreso      = $request->HoraIngreso;
        $this->IdPais           = $request->IdPais;

        if(!$this->Id){
            $this->IdUsuarioCrea    = auth()->id();
            $this->FechaCrea        = now();
        }

        $this->FechaModifica = now();
        $this->IdUsuarioModifica = userId();
        $this->Accion = $request->Accion ?? '1';

        
        $this->IdEstado         = $request->IdEstado == HisEstado::ENVIADO ? $this->IdEstado : $request->IdEstado;

        $this->IdFlag = $request->IdPaciente; // identificador de aplicatico
        $this->FgDiag = $this->Id; //flag del sistema
        $this->EstadoRegistro = "A";
        $this->IdEstablecimiento = $this->Establecimiento->IdEstablecimiento;
        $this->IdEstablecimientoPaciente = $this->Establecimiento->IdEstablecimiento;
        $this->IdUps    = $request->IdUps;
        $this->Observacion = $request->Observacion ?? null;

        $this->FechaUltimoResultadoHb = $request->FechaUltimoResultadoHb;
        $this->IdPrueba = $request->IdPrueba;

        $this->IdCondicionGestante = $this->IdSexo == Sexo::FEMENINO ? $request->IdCondicionGestante : null;
        $this->FechaUltimaRegla = $this->IdCondicionGestante == self::GESTANTE ? $request->FechaUltimaRegla : null;
        $this->save();

        $this->saveActividades($request->Actividades);
        $this->savePersonalAtiendeRegistra($request->PersonalAtiende);
        
        if(!$this->FgDiag){
            $this->FgDiag = $this->Id;
            $this->save();
        }


        return $this;
        
    }

    public function savePersonalAtiendeRegistra($personalAtiende){

        $this->PersonalAtiendeRegistra->IdEmpleadoAt = $personalAtiende['IdEmpleado'];
        $this->PersonalAtiendeRegistra->IdTipoDocumentoAt = $personalAtiende['IdTipoDocumento'];
        $this->PersonalAtiendeRegistra->NroDocumentoAt = $personalAtiende['NumeroDocumento'];
        $this->PersonalAtiendeRegistra->IdPaisAt = $personalAtiende['IdPais'];
        $this->PersonalAtiendeRegistra->IdProfesionAt = $personalAtiende['IdProfesion'];
        $this->PersonalAtiendeRegistra->IdCondicionAt = $personalAtiende['IdCondicion'];

        $empleado = Empleado::find(auth()->id());
        $this->PersonalAtiendeRegistra->IdEmpleadoReg = $empleado->IdEmpleado;
        $this->PersonalAtiendeRegistra->IdTipoDocumentoReg = $empleado->TipoDocumento->CodigoHIS;
        $this->PersonalAtiendeRegistra->NroDocumentoReg = $empleado->NroDocumento;
        $this->PersonalAtiendeRegistra->IdPaisReg = $empleado->pais;
        $this->PersonalAtiendeRegistra->IdProfesionReg = $empleado->TipoEmpleado->TipoEmpleadoHIS;
        $this->PersonalAtiendeRegistra->IdCondicionReg = $empleado->CondicionEmpleado->IdCondicionHis;

        $this->PersonalAtiendeRegistra->save();
    }

    public function savePersonalRegistra(){

        $empleado = Empleado::find(auth()->id());
        //$this->PersonalAtiendeRegistra->IdHis = $this->Id;
        $this->PersonalAtiendeRegistra->IdEmpleadoReg = $empleado->IdEmpleado;
        $this->PersonalAtiendeRegistra->IdTipoDocumentoReg = $empleado->TipoDocumento->CodigoHIS;
        $this->PersonalAtiendeRegistra->NroDocumentoReg = $empleado->NroDocumento;
        $this->PersonalAtiendeRegistra->IdPaisReg = $empleado->pais;
        $this->PersonalAtiendeRegistra->IdProfesionReg = $empleado->TipoEmpleado->TipoEmpleadoHIS;
        $this->PersonalAtiendeRegistra->IdCondicionReg = $empleado->CondicionEmpleado->IdCondicionHis;

        $this->PersonalAtiendeRegistra->save();
    }

    public function saveActividades($data){

        $arCx = [];
        $arCp = [];
        foreach ($data as $key => $actividad) {
            $tipo = $actividad['TipoAct'] ?? 'X';
            if($tipo =='DX'){
                $cx['IdHis'] = $this->Id;
                $cx['Codigo'] = $actividad['Codigo'];
                //$cx['CodigoLote'] = $actividad['CodigoLote'];
                $cx['TipoDx'] = $actividad['TipoDx'];
                $cx['Orden'] = $key + 1;
                $cx['IdHisLab'] = $actividad['IdHisLab'];
                $cx['IdHisLab2'] = $actividad['IdHisLab2'];
                $cx['IdHisLab3'] = $actividad['IdHisLab3'];
                $cx['TipoItem'] = $actividad['TipoItem'];
                $cx['ValorNumericoLabs'] = $actividad['ValorNumericoLabs'];
                array_push($arCx, new HisDiagnostico($cx));
            }
            if($tipo == 'PRO'){
                $cp['IdHis'] = $this->Id;
                $cp['Codigo'] = $actividad['Codigo'];
                //$cp['CodigoLote'] = $actividad['CodigoLote'];
                $cp['TipoDx'] = $actividad['TipoDx'];
                $cp['Orden'] = $key + 1;
                $cp['IdHisLab'] = $actividad['IdHisLab'];
                $cp['IdHisLab2'] = $actividad['IdHisLab2'];
                $cp['IdHisLab3'] = $actividad['IdHisLab3'];
                $cp['TipoItem'] = $actividad['TipoItem'];
                $cp['ValorNumericoLabs'] = $actividad['ValorNumericoLabs'];
                array_push($arCp, new HisProcedimiento($cp));

            }
        }
        
        $this->Diagnosticos()->delete();
        $this->Diagnosticos()->saveMany($arCx);

        $this->Procedimientos()->delete();
        $this->Procedimientos()->saveMany($arCp);
    }

    public function fillRequest($request, $IdUps=null){

        return (Object)[
            'IdAtencion'       => $request['IdAtencion'],
            'IdPaciente'       => $request['IdPaciente'],
            'NumeroAfiliacion' => $request['NumeroAfiliacion'],
            'IdServicio'       => $request['IdServicioIngreso'],
            'IdUps'            => $IdUps, 
            'IdMedico'         => $request['IdMedicoIngreso'],
            'IdTipoServicio'   => $request['IdTipoServicio'],
            'ApellidoPaterno'  => $request['Paciente']['ApellidoPaterno'],
            'ApellidoMaterno'  => $request['Paciente']['ApellidoMaterno'],
            'PrimerNombre'     => $request['Paciente']['PrimerNombre'],
            'SegundoNombre'    => $request['Paciente']['SegundoNombre'],
            'FechaNacimiento'  => $request['Paciente']['FechaNacimiento'],
            'IdTipoDoc'        => $request['Paciente']['IdDocIdentidad'],
            'NroDocumento'     => $request['Paciente']['NroDocumento'],
            'NroArchivo'       => $request['Paciente']['NroHistoriaClinica'],
            'IdDistritoProcedencia' => $request['Paciente']['IdDistritoProcedencia'],
            'IdCentroPobladoProcedencia' => $request['Paciente']['IdCentroPobladoProcedencia'],
            'FechaUltimaRegla' => $request['Paciente']['FechaUltimaRegla'],
            'IdCondicionGestante' => $request['Paciente']['IdCondicionGestante'],
            'IdFinanciamiento' => $request['IdFinanciamiento'],
            'IdEtnia'         => $request['Paciente']['IdEtnia'],
            'Edad'             => $request['Edad'],
            'IdEdad'           => $request['IdEdad'],
            'IdSexo'           => $request['Paciente']['IdTipoSexo'],
            'Pc'               => $request['Pc'] ?? null,
            'Pab'              => $request['Pab'] ?? null,
            'Peso'             => $request['Peso'] ?? null,
            'Talla'            => $request['Talla'] ?? null,
            'Hb'               => $request['Hb'] ?? null,
            'IdTipoCondicionAlServicio'=> $request['IdTipoCondicionAlServicio'],
            'IdTipoCondicionALEstab'   => $request['IdTipoCondicionALEstab'],
            'FechaIngreso'     => $request['FechaIngreso'],
            'HoraIngreso'      => $request['HoraIngreso'],
            'IdPais'           => $request['Paciente']['IdPaisDomicilio'],
            'IdEstado'         => HisEstado::ABIERTO,
            'IdFlag'           => $request['Paciente']['IdPaciente'],
            'Actividades'      => $request['Actividades'],
            'PersonalAtiende'  => $request['PersonalAtiende'] ?? $this->getPersonalAtiende($request['IdMedicoIngreso']),
            'PersonalRegistra' => $request['PersonalRegistra'] ?? $this->getPersonalAtiende($request['IdMedicoIngreso']),
        ];

    }

    public function getPersonalAtiende($IdMedico){
        $this->IdMedico = $IdMedico;
        $empleado = $this->Medico->Empleado;
        return [
            'IdEmpleado' => $empleado->IdEmpleado,
            'NumeroDocumento' => $empleado->NroDocumento,
            'IdTipoDocumento' => $empleado->TipoDocumento->CodigoHIS,
            'IdPais' => $empleado->pais,
            'IdProfesion' => $empleado->TipoEmpleado->TipoEmpleadoHIS,
            'IdCondicion' => $empleado->CondicionEmpleado->IdCondicionHis,
        ];
    }

}
