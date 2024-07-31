<?php

namespace Modules\His\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\ConsultaExterna\AtencionCe;
use App\SIGH\Models\Maestra\Etnia;
use App\SIGH\Models\Maestra\Distrito;
use App\SIGH\Models\Maestra\Edad;
use App\SIGH\Models\Maestra\Sexo;
use Modules\Common\Models\Empleado;

class HisAtencion extends ModelBase
{
    protected $table = 'HisAtenciones';
    protected $primaryKey   = "Id";
    public $timestamps      = false;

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
        
        
        "IdUsuarioCrea",
        //"IdUsuarioModifica",
        "FechaCrea",
        //"FechaModifica",
        "Estado"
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
    ];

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

    public function usuarioCrea()
    {
        return $this->belongsTo(Empleado::class, 'IdUsuarioCrea','IdEmpleado');
    }

    public function atencionCe()
    {
        return $this->hasOne(AtencionCe::class, 'idAtencion','IdAtencion');// revisar relacion; 
    }


    public function saveHis($request){

        if(HisAtencion::where('IdAtencion',$request['IdAtencion'])->first()) return;

        $this->IdAtencion       = $request['IdAtencion'];
        $this->IdPaciente       = $request['IdPaciente'];
        $this->IdServicio       = $request['IdServicioIngreso'];
        $this->IdMedico         = $request['IdMedicoIngreso'];
        $this->IdTipoServicio   = $request['IdTipoServicio'];
        $this->ApellidoPaterno  = $request['Paciente']['ApellidoPaterno'];
        $this->ApellidoMaterno  = $request['Paciente']['ApellidoMaterno'];
        $this->PrimerNombre     = $request['Paciente']['PrimerNombre'];
        $this->SegundoNombre    = $request['Paciente']['SegundoNombre'];
        $this->FechaNacimiento  = $request['Paciente']['FechaNacimiento'];
        $this->IdTipoDoc        = $request['Paciente']['IdDocIdentidad'];
        $this->NroDocumento     = $request['Paciente']['NroDocumento'];
        $this->NroArchivo       = $request['Paciente']['NroHistoriaClinica'];
        $this->IdDistritoProcedencia = $request['Paciente']['IdDistritoProcedencia'];
        $this->IdCentroPobladoProcedencia = $request['Paciente']['IdCentroPobladoProcedencia'];
        $this->IdFinanciamiento = $request['IdFinanciamiento'];
        $this->IdEtnia          = $request['Paciente']['IdEtnia'];//
        $this->Edad             = $request['Edad'];
        $this->IdEdad           = $request['IdEdad'];
        $this->IdSexo           = $request['Paciente']['IdTipoSexo'];
        $this->Pc               = $request['Pc'] ?? null;
        $this->Pab              = $request['Pab'] ?? null;
        $this->Peso             = $request['Peso'] ?? null;
        $this->Talla            = $request['Talla'] ?? null;
        $this->Hb               = $request['Hb'] ?? null;
        $this->IdTipoCondicionAlServicio= $request['IdTipoCondicionAlServicio'];
        $this->IdTipoCondicionALEstab   = $request['IdTipoCondicionALEstab'];
        $this->FechaIngreso     = $request['FechaIngreso'];
        $this->HoraIngreso      = $request['HoraIngreso'];
        

        $this->IdUsuarioCrea    = auth()->id();
        $this->FechaCrea        = now();
        $this->save();

        foreach ($request['Detalles'] as $key => $detalle) {
            $tipoDx = $detalle['TipoP'] == 'X' ? 'P' : ($detalle['TipoD'] == 'X' ? 'D' : 'R');
            if ($detalle['TipoAct'] == 'DX') {
                HisDiagnostico::create([
                    'IdHis'     => $this->Id,
                    'Codigo'    => $detalle['Codigo'],
                    'IdSubclasificacionDx' => $detalle['IdSubclasificacionDx'],
                    'TipoDx'    => trim($tipoDx),
                    'Orden'     => $key+1,
                    'IdHisLab'  => $detalle['IdLab1'],
                    'IdHisLab2' => $detalle['IdLab2'],
                    'IdHisLab3' => $detalle['IdLab3'],
                ]);

            }
            if ($detalle['TipoAct'] == 'PRO') {
                HisProcedimiento::create([
                    'IdHis'     => $this->Id,
                    'Codigo'    => $detalle['Codigo'],
                    'IdSubclasificacionDx' => $detalle['IdSubclasificacionDx'],
                    'TipoDx'    => trim($tipoDx),
                    'Orden'     => $key+1,
                    'IdHisLab'  => $detalle['IdLab1'],
                    'IdHisLab2' => $detalle['IdLab2'],
                    'IdHisLab3' => $detalle['IdLab3'],

                ]);

            }
        }
    }

}
