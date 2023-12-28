<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use Carbon\Carbon;
use Modules\Facturacion\Models\CatalogoServicio;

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
    ];

    protected $casts = [
        'Fecha' => 'date',
        'FechaSolicitud' => 'date',

        'IdPaciente' => 'integer',
        'IdEstadoCita' => 'integer',
        'IdAtencion' => 'integer',
        'IdMedico' => 'integer',
        'IdEspecialidad' => 'integer',
        'IdServicio' => 'integer',
        'IdProgramacion' => 'integer',
        'IdProducto' => 'integer',
        'EsCitaAdicional' => 'boolean',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function medico()
    {
        return $this->belongsTo(Medico::class, 'IdMedico', 'IdMedico');
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'IdServicio', 'IdServicio');
    }

    public function paciente(){
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente');
    }

    public function producto(){
        return $this->belongsTo(CatalogoServicio::class, 'IdProducto', 'IdProducto');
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

}
