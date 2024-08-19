<?php

namespace Modules\ArchivoClinico\Models;

use App\Models\HistoriaClinica\MotivoMovimientoHistoria;
use App\Models\ModelSIGH;
use App\Models\Paciente;
use App\Models\Atencion;
use App\Models\Parametros;
use App\SIGH\Models\Common\Cita;
use App\User;
use Illuminate\Support\Facades\DB;
use Modules\Programacion\Models\Consultorio;

class MovimientoHistoria extends ModelSIGH
{
    protected $table = 'MovimientosHistoriaClinica';

    protected $primaryKey = 'IdMovimiento';

    protected $fillable = [
        'IdPaciente',
        'FechaMovimiento',
        'IdMotivo',
        'Observacion',
        'IdServicioOrigen',
        'IdServicioDestino',
        'NroFolios',
        'IdEmpleadoArchivo',
        'IdEmpleadoTransporte',
        'IdEmpleadoRecepcion',
        'IdGrupoMovimiento',
        'IdAtencion',
    ];

    protected $casts = [
        'IdPaciente' => 'integer',
        'FechaMovimiento' => 'datetime',
        'IdMotivo' => 'integer',
        'IdServicioOrigen' => 'integer',
        'IdServicioDestino' => 'integer',
        'NroFolios' => 'integer',
        'IdEmpleadoArchivo' => 'integer',
        'IdEmpleadoTransporte' => 'integer',
        'IdEmpleadoRecepcion' => 'integer',
        'IdGrupoMovimiento' => 'integer',
        'IdAtencion' => 'integer',
    ];
    public function motivo()
    {
        return $this->belongsTo(MotivoMovimientoHistoria::class, 'IdMotivo');
    }
    public function cita(){
        return $this->belongsTo(Cita::class, 'IdAtencion','IdAtencion');//->withDefault();
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente');
    }

    public function origen()
    {
        return $this->belongsTo(Consultorio::class, 'IdServicioOrigen');
    }

    public function destino()
    {
        return $this->belongsTo(Consultorio::class, 'IdServicioDestino');
    }

    public function empleadoArchivo()
    {
        return $this->belongsTo(User::class, 'IdEmpleadoArchivo','IdEmpleado');
    }
    public function empleadoTransporte()
    {
        return $this->belongsTo(User::class, 'IdEmpleadoTransporte','IdEmpleado');
    }
    public function empleadoRecepcion()
    {
        return $this->belongsTo(User::class, 'IdEmpleadoRecepcion','IdEmpleado');
    }
    public function atencion(){
        return $this->belongsTo(Atencion::class,'IdAtencion');
    }

    public function ultimoMovimiento(){
        return $this->hasOne(MovimientoHistoria::class, 'IdPaciente', 'IdPaciente')->latest('IdMovimiento');
    }


    public function saveData($request){
        //dd($request->IdPaciente);
        $this->IdPaciente = $request->IdPaciente;
        $this->FechaMovimiento = now();
        $this->IdMotivo = $request->IdMotivo;
        $this->Observacion = $request->Observacion;
        $this->IdServicioOrigen = $request->IdServicioOrigen;
        $this->IdServicioDestino = $request->IdServicioDestino;
        $this->IdEmpleadoArchivo = userId();
        $this->IdEmpleadoTransporte = $request->IdEmpleadoTransporte;
        $this->IdEmpleadoRecepcion = $request->IdEmpleadoRecepcion;
        $this->IdGrupoMovimiento =  $this->parametroGrupoMovimiento();
        $this->IdAtencion   = $request->IdAtencion;
        $this->NroFolios = $request->NroFolios ?? null;
        $this->save();
        return $this;

    }

    public function parametroGrupoMovimiento(){
        $parametro = Parametros::where('Tipo','Correlativo')
                    ->where('Codigo','AGRUP_MOV_HC')
                    ->first();

        $grupoMovimiento = $parametro->ValorInt +1;
        DB::connection('sigh')->table('Parametros')
                            ->where('IdParametro',$parametro->IdParametro)
                            ->update(['ValorInt' => $grupoMovimiento]);
        
        return $grupoMovimiento;
    }
}
