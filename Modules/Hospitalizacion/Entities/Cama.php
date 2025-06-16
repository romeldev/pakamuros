<?php

namespace Modules\Hospitalizacion\Entities;

use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\Servicio;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Models\EvolucionActual;
use Modules\Enfermeria\Models\TipoCama;

class Cama extends Model
{
    protected $connection = 'sqlsrv_sigh';
    protected $table = "Camas";
    protected $primaryKey = "IdCama";
    public $timestamps = false;
    public $incrementing = true;
    protected $with = ['estado_cama', 'paciente', 'cama_movimientos'];
    protected $appends = ['servicio_paciente_actual'];
    protected $fillable = [
        "Codigo",
        "IdServicioPropietario",
        "IdServicioUbicacionActual",
        "IdTiposCama",
        "IdCondicionOcupacion",
        "IdEstadoCama",
        "IdPaciente",
        "X",
        "Y",
        "CodigoFisico",
        "EsVirtual",
        "Estado"
    ];

    protected $casts = [
        'IdServicioPropietario' => 'integer',
        'IdServicioUbicacionActual' => 'integer',
        'EsVirtual' => 'boolean',
        'IdCondicionOcupacion' => 'integer',
        'IdPaciente' => 'integer',
        'IdEstadoCama' => 'integer',
        'IdTiposCama' => 'integer',
        'Estado' => 'boolean',
    ];


    public function estado_cama()
    {
        return $this->hasOne(EstadoCama::class, 'IdEstadoCama', 'IdEstadoCama');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente');
    }
    
    public function pacienteCamas()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente');
    }
    public function servicioCamas()
    {
        return $this->belongsTo(Servicio::class, 'IdServicioUbicacionActual', 'IdServicio');
    }
    public function tipocama()
    {
        return $this->belongsTo(TipoCama::class, 'IdTiposCama', 'IdTipoCama');
    }

    public function cama_movimientos()
    {
        return $this->hasMany(CamaMovimiento::class, 'idCama', 'IdCama')->orderBy('idMovimiento', 'desc');
    }

    public function getServicioPacienteActualAttribute()
    {
        $atencion = Atencion::where('IdPaciente', $this->IdPaciente)
            ->where('IdTipoServicio', 3)
            ->orderBy('IdAtencion', 'desc')
            ->first();
        return ($atencion) ? Servicio::find($atencion->IdServicioEgreso)->Nombre : '';
    }

    public static function registrar($data)
    {
        try {
            DB::beginTransaction();
            $cama = Cama::create($data);
            $dataMovimiento = [
                "idCama" => $cama->IdCama,
                "idServicio" => $cama->IdServicioUbicacionActual,
                "FechaIngreso" => Carbon::now(),
                "FechaSalida" => null
            ];
            $camaMovimiento = CamaMovimiento::registrar($dataMovimiento);
            DB::commit();
            return $cama;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public static function modificar($data, $id)
    {
        try {
            DB::beginTransaction();
            $cama = Cama::find($id);
            if($data["IdServicioNuevo"] && ($cama->IdServicioUbicacionActual != $data["IdServicioNuevo"]))

            {
                $horaActualizacion = Carbon::now();
                $camaMovimientoAnterior = $cama->cama_movimientos->first();
                $camaMovimientoAnterior->update(["FechaSalida" => $horaActualizacion]);

                $dataMovimiento = [
                    "idCama" => $cama->IdCama,
                    "idServicio" => $data["IdServicioNuevo"],
                    "FechaIngreso" => $horaActualizacion,
                    "FechaSalida" => null
                ];
                $camaMovimiento = CamaMovimiento::registrar($dataMovimiento);
                $data["IdServicioUbicacionActual"] = $data["IdServicioNuevo"];
            }
            $cama->update($data);
            DB::commit();
            return $cama;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public static function baja($id)
    {
        try {
            DB::beginTransaction();
            $cama = Cama::find($id);
            if ($cama->IdEstadoCama != 1) {
                throw new \Exception("La cama debe encontrarse en estado 'Disponible'");
            }
            $cama->Estado = false;
            $cama->save();
            DB::commit();
            return $cama;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
