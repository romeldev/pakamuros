<?php

namespace Modules\His\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\ConsultaExterna\AtencionCe;
use App\SIGH\Models\Maestra\Etnia;
use App\SIGH\Models\Maestra\Distrito;
use App\SIGH\Models\Maestra\Edad;
use App\SIGH\Models\Maestra\Pais;
use App\SIGH\Models\Maestra\Sexo;
use Carbon\Carbon;
use Modules\Common\Models\Empleado;

class HisAtencion extends ModelBase
{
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
        'IdEtnia'           => 'integer',
        'IdEdad'            => 'integer',
        'IdSexo'            => 'integer',
        'IdTipoCondicionAlServicio' => 'integer',
        'IdTipoCondicionALEstab'    => 'integer',
        'FechaIngreso'     => 'date',
        'FechaNacimiento'   => 'date',
        //'IdUsuarioModifica' => 'integer',
        'FechaCrea'         => 'datetime',
        //'FechaModifica'     => 'datetime',
        'IdEstado' => 'integer',
        'IdCondicionGestante' => 'integer',
        'IdPais' => 'integer',
    ];

    public static function tiposCondicion()
    {
        return collect([
            (object)['value' => self::TC_NUEVO, 'text' => 'Nuevo', 'abrev' => 'N'],
            (object)['value' => self::TC_REINGRESANTE, 'text' => 'Reingresante', 'abrev' => 'R'],
            (object)['value' => self::TC_CONTINUADOR, 'text' => 'Continuador', 'abrev' => 'C'],
        ]);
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
        return $this->belongsTo(Etnia::class, 'IdEtnia', 'codetni')->withDefault();
    }

    public function estado()
    {
        return $this->belongsTo(HisEstado::class, 'IdEstado', 'Id');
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

    public function atencionCe()
    {
        return $this->hasOne(AtencionCe::class, 'idAtencion','IdAtencion');// revisar relacion; 
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion','IdAtencion'); 
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'IdServicio','IdServicio'); 
    }

    public function pais()
    {
        return $this->belongsTo(Pais::class, 'IdPais', 'IdPais');
    }

    /*public function getActividadesAttribute()
    {   
        //dd($this->procedimientos->toArray());
        return  array_merge($this->diagnosticos->toArray(), $this->procedimientos->toArray());
    }*/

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


    public function saveHis($request, $fill=false){
        //dd($request->all());
        //if(HisAtencion::where('IdAtencion',$request['IdAtencion'])->first()) return;
        if($fill) $request = $this->fillRequest($request);
        $this->IdAtencion       = $request->IdAtencion;
        $this->IdPaciente       = $request->IdPaciente;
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
        
        $this->IdEstado         = $request->IdEstado;

        $this->IdFlag = $request->IdPaciente; // identificador de aplicatico
        $this->FgDiag = $this->Id; //flag del sistema
        $this->EstadoRegistro = "A";

        $this->save();

        $this->saveActividades($request->Actividades);
        $this->savePersonalAtiendeRegistra($request->PersonalAtiende, $request->PersonalRegistra);
        //$this->saveDiagnosticos($request->Diagnosticos);
        //$this->saveProcedimientos($request->Procedimientos);

        return $this;
        
    }

    public function savePersonalAtiendeRegistra($personalAtiende, $personalRegistra){
        //dd($personalRegistra);
        //dd($this->Id);
        //dd($this->PersonalAtiendeRegistra);
        $this->PersonalAtiendeRegistra->IdHis = $this->Id;
        //dd($this->personalAtiendeRegistra->IdHis);
        
        $this->PersonalAtiendeRegistra->IdEmpleadoAt = $personalAtiende['IdEmpleado'];
        $this->PersonalAtiendeRegistra->IdTipoDocumentoAt = $personalAtiende['IdTipoDocumento'];
        $this->PersonalAtiendeRegistra->NroDocumentoAt = $personalAtiende['NumeroDocumento'];
        $this->PersonalAtiendeRegistra->IdPaisAt = $personalAtiende['IdPais'];
        $this->PersonalAtiendeRegistra->IdTipoEmpleadoAt = $personalAtiende['IdTipoEmpleado'];
        $this->PersonalAtiendeRegistra->IdCondicionAt = $personalAtiende['IdCondicion'];

        $this->PersonalAtiendeRegistra->IdEmpleadoReg = $personalRegistra['IdEmpleado'];
        $this->PersonalAtiendeRegistra->IdTipoDocumentoReg = $personalRegistra['IdTipoDocumento'];
        $this->PersonalAtiendeRegistra->NroDocumentoReg = $personalRegistra['NumeroDocumento'];
        $this->PersonalAtiendeRegistra->IdPaisReg = $personalRegistra['IdPais'];
        $this->PersonalAtiendeRegistra->IdTipoEmpleadoReg = $personalRegistra['IdTipoEmpleado'];
        $this->PersonalAtiendeRegistra->IdCondicionReg = $personalRegistra['IdCondicion'];

        //dd($this->PersonalAtiendeRegistra);

        $this->PersonalAtiendeRegistra->save();


    }

    public function saveActividades($data){

        $arCx = [];
        $arCp = [];
        foreach ($data as $key => $actividad) {
            
            if( in_array($actividad['TipoItem'], ['CX','EX'])){
                $cx['IdHis'] = $this->Id;
                $cx['Codigo'] = $actividad['Codigo'];
                //$cx['CodigoLote'] = $actividad['CodigoLote'];
                $cx['TipoDx'] = $actividad['TipoDx'];
                $cx['Orden'] = $key + 1;
                $cx['IdHisLab'] = $actividad['IdHisLab'];
                $cx['IdHisLab2'] = $actividad['IdHisLab2'];
                $cx['IdHisLab3'] = $actividad['IdHisLab3'];
                $cx['TipoItem'] = $actividad['TipoItem'];
                array_push($arCx, new HisDiagnostico($cx));
            }
            if(in_array($actividad['TipoItem'], ['CP','PL'])){
                $cp['IdHis'] = $this->Id;
                $cp['Codigo'] = $actividad['Codigo'];
                //$cp['CodigoLote'] = $actividad['CodigoLote'];
                $cp['TipoDx'] = $actividad['TipoDx'];
                $cp['Orden'] = $key + 1;
                $cp['IdHisLab'] = $actividad['IdHisLab'];
                $cp['IdHisLab2'] = $actividad['IdHisLab2'];
                $cp['IdHisLab3'] = $actividad['IdHisLab3'];
                $cp['TipoItem'] = $actividad['TipoItem'];
                array_push($arCp, new HisProcedimiento($cp));

            }
        }

        $this->diagnosticos()->delete();
        $this->diagnosticos()->saveMany($arCx);

        $this->procedimientos()->delete();
        $this->procedimientos()->saveMany($arCp);
    }

    /*public function saveDiagnosticos($data){
        $diagnosticos = collect($data)->map(function($dx, $key){
            $tipoDx = $dx['TipoP'] == 'X' ? 'P' : ($dx['TipoD'] == 'X' ? 'D' : 'R');
            $datos['IdHis'] = $this->Id;
            $datos['Codigo'] = $dx['Codigo'];
            $datos['IdSubclasificacionDx'] = $dx['IdSubclasificacionDx'];
            $datos['TipoDx'] = $tipoDx;
            $datos['Orden'] = $key+1;
            $datos['IdHisLab'] = $dx['IdLab1'];
            $datos['IdHisLab2'] = $dx['IdLab2'];
            $datos['IdHisLab3'] = $dx['IdLab3'];
            return new HisDiagnostico($datos);
        });
        $this->diagnosticos()->delete();
        $this->diagnosticos()->saveMany($diagnosticos);
    }

    public function saveProcedimientos($data){
        $procedimientos = collect($data)->map(function($dx, $key){
            $tipoDx = $dx['TipoP'] == 'X' ? 'P' : ($dx['TipoD'] == 'X' ? 'D' : 'R');
            $datos['IdHis'] = $this->Id;
            $datos['Codigo'] = $dx['Codigo'];
            $datos['IdSubclasificacionDx'] = $dx['IdSubclasificacionDx'];
            $datos['TipoDx'] = $tipoDx;
            $datos['Orden'] = $key+1;
            $datos['IdHisLab'] = $dx['IdLab1'];
            $datos['IdHisLab2'] = $dx['IdLab2'];
            $datos['IdHisLab3'] = $dx['IdLab3'];
            return new HisProcedimiento($datos);
        });
        $this->procedimientos()->delete();
        $this->procedimientos()->saveMany($procedimientos);
    }*/

    public function fillRequest($request){
        
        $detalle = collect($request['Detalles']);
        $dx = $detalle->filter(function($det){
            return $det['TipoAct'] == 'DX';
        });
        $proc = $detalle->filter(function($det){
            return $det['TipoAct'] == 'PRO';
        });
        
        return (Object)[
            'IdAtencion'       => $request['IdAtencion'],
            'IdPaciente'       => $request['IdPaciente'],
            'IdServicio'       => $request['IdServicioIngreso'],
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
            'Diagnosticos'    => $dx,
            'Procedimientos'  => $proc,
        ];

    }

}
