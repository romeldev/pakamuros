<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\SIGH\Models\ConsultaExterna\ProgramacionMedica;
use App\SIGH\Models\Maestra\Especialidad;
use Carbon\Carbon;
use Modules\Facturacion\Models\CatalogoServicio;
use App\SIGH\Models\ConsultaExterna\AtencionCe;
use Modules\Refcon\Models\RecibirCita;

class Cita extends ModelSIGH {

    protected $table = 'Citas';

    protected $primaryKey = 'IdCita';

    protected $fillable = [
        'Fecha',
        'HoraInicio',
        'HoraFin',
        'IdPaciente',
        'IdEstadoCita',
        'IdAtencion',
        'IdMedico',
        'IdEspecialidad',
        'IdServicio',
        'IdProgramacion',
        'IdProducto',
        'FechaSolicitud',
        'HoraSolicitud',
        'EsCitaAdicional',
        'FechaReferencia',
        'IdEmpleadoPrueba',
        'NombreSolicitante',
        'Telefono',
    ];

    protected $casts = [
        'Fecha' => 'date',
        'FechaSolicitud' => 'date',

        'IdPaciente' => 'integer',
        'IdEstadoCita' => 'integer',
        'IdAtencion' => 'integer',
        'IdMedico' => 'integer',
        'IdEspecialidad' => 'integer',
        'IdEmpleadoPrueba' => 'integer',
        'IdServicio' => 'integer',
        'IdProgramacion' => 'integer',
        'IdProducto' => 'integer',
        'EsCitaAdicional' => 'boolean',
    ];

    public function getCupoAttribute()
    {
        // dd('aki');
        $cupos = $this->Programacion->Cupos;
        $index = 0;
        foreach($cupos as $key => $cupo)
        {
            if($cupo['FechaInicio'] == $this->FechaInicio->format('Y-m-d H:i') && $cupo['FechaFin'] == $this->FechaFin->format('Y-m-d H:i')){
                $index = $key;
                break;
            }
        }

        // encontrar el index del cupo dentro de la coleccion de cupos
        // $index = $cupos->search(function($cupo, $key){
        //     return $cupo['FechaInicio'] == $this->FechaInicio->format('Y-m-d H:i')
        //         && $cupo['FechaFin'] == $this->FechaFin->format('Y-m-d H:i') && false;
        // });

        return $index+1;
    }

    public function programacion()
    {
        return $this->belongsTo(ProgramacionMedica::class, 'IdProgramacion', 'IdProgramacion')->withDefault();
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function atencionCe()
    {
        return $this->hasOne(AtencionCe::class, 'idAtencion', 'IdAtencion')->withDefault();
    }

    public function cuenta(){
        return $this->hasOneThrough(
            CuentaAtencion::class,
            Atencion::class,
            'IdAtencion',
            'IdCuentaAtencion',
            'IdAtencion',
            'IdCuentaAtencion');
    }

    public function medico()
    {
        return $this->belongsTo(Medico::class, 'IdMedico', 'IdMedico');
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'IdServicio', 'IdServicio');
    }

    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class, 'IdEspecialidad', 'IdEspecialidad');
    }

    public function paciente(){
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente');
    }

    public function producto(){
        return $this->belongsTo(CatalogoServicio::class, 'IdProducto', 'IdProducto');
    }

    public function citaRefcon()
    {
        return $this->belongsTo(RecibirCita::class, 'IdAtencion', 'IdAtencion');
    }

    public function getFechaReferenciaAttribute()
    {
        $fecha = $this->attributes['FechaReferencia'];

        if(trim($fecha)!==''){
            return Carbon::createFromFormat('d/m/Y', $fecha);
        }else {
            return null;
        }
    }

    public function getFechaInicioAttribute()
    {
        return Carbon::parse($this->Fecha->format('Y-m-d').' '.$this->HoraInicio);
    }

    public function getFechaFinAttribute()
    {
        if($this->HoraInicio > $this->HoraFin) {
            return Carbon::parse($this->Fecha->format('d-m-Y').' '.$this->HoraFin)->addDay();
        }else {
            return Carbon::parse($this->Fecha->format('Y-m-d').' '.$this->HoraFin);
        }
    }

    public function saveData($request)
    {
        $this->Atencion->saveIngreso(
            $request->IdPaciente,
            $request->IdTipoServicio,
            $request->IdOrigenAtencion,
            $request->IdServicio,
            $request->IdMedico,
            null, // IdCamaIngreso
            $request->Fecha,
            $request->HoraInicio,
            $request->Edad,
            $request->IdTipoEdad,
            $request->IdFuenteFinanciamiento,
            $request->IdTipoFinanciamiento,
            $request->IdSiaSis,
            null,  // IdTipoGravedad
            $request->IdTipoReferenciaOrigen,
            $request->NroReferenciaOrigen,
            $request->IdEstablecimientoOrigen,
            $request->HoraInicio,
            $request->HoraFin
        );

        // dd('aqui', $this->Atencion->toArray());

        if($this->IdCita==null) {
            $this->FechaSolicitud = now()->format('Y-m-d');
            $this->HoraSolicitud = now()->format('H:i');
        }

        $this->IdAtencion = $this->Atencion->IdAtencion;
        $this->Fecha = $request->Fecha;
        $this->HoraInicio = $request->HoraInicio;
        $this->HoraFin = $request->HoraFin;
        $this->IdPaciente = $request->IdPaciente;
        $this->IdEstadoCita = $request->IdEstadoCita;
        $this->IdMedico = $request->IdMedico;
        $this->IdServicio = $request->IdServicio;
        $this->IdEspecialidad = $this->Servicio->IdEspecialidad;
        $this->IdProgramacion = $request->IdProgramacion;
        $this->IdProducto = $request->IdProducto;
        $this->EsCitaAdicional = $request->EsCitaAdicional?? false;
        $this->FechaReferencia = $request->FechaReferencia? Carbon::create($request->FechaReferencia)->format('d/m/Y') : null;
        $this->NombreSolicitante = $request->NombreSolicitante;
        $this->Telefono = $request->Telefono;
        $this->save();
        // dd('cita', $this->toArray([
        //     'FechaSolicitud',
        //     'HoraSolicitud',
        //     'IdAtencion',
        //     'Fecha',
        //     'HoraInicio',
        //     'HoraFin',
        //     'IdPaciente',
        //     'IdEstadoCita',
        //     'IdMedico',
        //     'IdServicio',
        //     'IdEspecialidad',
        //     'IdProgramacion',
        //     'IdProducto',
        //     'EsCitaAdicional',
        //     'FechaReferencia',
        // ]));
        return $this;
    }

    public function deleteData()
    {
        $this->Atencion->deleteIngreso();
        $this->delete();
    }

    public function updateCitaTransferencia($cupo){

        $fecha = Carbon::parse($cupo['Fecha']);
        
        $this->IdProgramacion = $cupo['IdProgramacion'];
        $this->Fecha        = $cupo['Fecha'];
        $this->HoraInicio   = $cupo['HoraInicio'];
        $this->HoraFin      = $cupo['HoraFin'];
        $this->IdMedico     = $cupo['IdMedico'];
        $this->IdEspecialidad = $cupo['IdEspecialidad'];
        $this->IdServicio   = $cupo['IdServicio'];
        $this->EsCitaAdicional = 0;

        $this->atencion->FechaIngreso = $cupo['Fecha'];
        $this->atencion->HoraIngreso  = $cupo['HoraInicio'];
        $this->atencion->IdMedicoIngreso  = $cupo['IdMedico'];
        $this->atencion->IdEspecialidadMedico  = $cupo['IdEspecialidad'];
        $this->atencion->IdServicioIngreso  = $cupo['IdServicio'];

        $this->atencion->solicitudHistoria->FechaRequerida = $cupo['Fecha'];
        $this->atencion->solicitudHistoria->HoraRequerida = $cupo['HoraInicio'];
        $this->atencion->solicitudHistoria->IdServicio = $cupo['IdServicio'];
        $this->atencion->solicitudHistoria->Observacion = "CITA CE: Ubicar historia clinica - Fecha: {$fecha->format('d/m/Y')} ({$cupo['HoraInicio']} - {$cupo['HoraFin']})";
        
        $this->atencion->solicitudHistoria->save();
        $this->atencion->save();
        $this->save();
        return $this;
    }

}
