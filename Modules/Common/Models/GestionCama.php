<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;
use Modules\Enfermeria\Models\CamaMovimiento;
use Modules\Enfermeria\Models\EstadoCama;
use Modules\Enfermeria\Models\TipoCama;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\Servicio;

class GestionCama extends ModelSIGH
{
    protected $table = 'SIGH.dbo.camas'; // Asegúrate de que el nombre de la tabla sea correcto

    protected $connection = 'sigh';
    protected $primaryKey = 'IdCama';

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
        "EsAislado",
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
        'EsAislado' => 'boolean',
    ];

    public $timestamps = false; // Si no estás usando timestamps

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdCama,
                'text'  => $item->Codigo,
            ];
        });
    }
    public function saveData($request)
    {
        // Asigna la descripción al modelo
        $this->Codigo = $request->Codigo;

        $this->IdServicioPropietario = $request->IdServicioPropietario;
        $this->IdServicioUbicacionActual = $request->IdServicioUbicacionActual;
        $this->IdTiposCama = $request->IdTiposCama;
        $this->IdCondicionOcupacion = $request->IdCondicionOcupacion;
        $this->IdEstadoCama = $request->IdEstadoCama;
        $this->IdPaciente = $request->IdPaciente;
        $this->X = $request->X;
        $this->Y = $request->Y;
        $this->CodigoFisico = $request->CodigoFisico;
        $this->EsVirtual = $request->EsVirtual;
        $this->Estado = $request->Estado;
        $this->EsAislado = $request->EsAislado;

        // Guarda el modelo (esto maneja tanto la creación como la actualización)
        $this->save();

        return $this;
    }
    public function deleteData(){
        return $this->delete();
    }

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
    public function servicioCamasProp()
    {
        return $this->belongsTo(Servicio::class, 'IdServicioPropietario', 'IdServicio');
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
            ->where('IdTipoServicio', 2)
            ->orderBy('IdAtencion', 'desc')
            ->first();
        return ($atencion) ? Servicio::find($atencion->IdServicioEgreso)->Nombre : '';
    }
}
