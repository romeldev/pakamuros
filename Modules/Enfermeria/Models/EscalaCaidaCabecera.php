<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;
use Modules\Enfermeria\Models\EscalaCrud;

// Tabla 01. Inputs de codigo y descripcion de paquete
class EscalaCaidaCabecera extends ModelBase
{
    // Especificar la tabla asociada a este modelo
    protected $table = 'EscalaCaida';

    // Especificar el nombre de la clave primaria si no es "id"
    protected $primaryKey = 'IdEscalaCaida';

    public $timestamps = false;
    // Especificar los campos que se pueden asignar en masa
    protected $fillable = [
        'IdAtencion',
        'IdUsuario',
        // 'idEstado',
        'FechaRegistro',
        'IdEscala',

    ];
    protected $casts = [
        'IdAtencion' => 'integer',
        'IdEscala' => 'integer', //nECESARIO PARA CARAGAR METADATOS
        'FechaRegistro' => 'datetime',
    ];
    // protected $dates = ['FechaCreacion'];

    public function saveData($request)
    {
        $this->IdAtencion = $request->IdAtencion;
        $this->IdEscala = $request->IdEscala;
        // $this->FechaRegistro = now()->format('Y-m-d H:i');
        // $this->IdUsuario = auth()->id();
        $this->save();

        $this->escalaCaidaDetalle()->delete(); // Limpiar detalles previos si es una actualización

        $detalles = [];
        foreach ($request->DetallesCaidas as $detalle) {
            $detalles[] = new EscalaCaidaDetalle(array_merge($detalle, [
                'IdEscalaCaida' => $this->IdEscalaCaida
            ]));
        }
        $this->escalaCaidaDetalle()->saveMany($detalles);

        return $this;
    }

    public function escalaList()
    {
        return $this->belongsTo(EscalaCrud::class, 'IdEscala', 'Id');
    }
    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function escalaCaidaDetalle()
    {
        return $this->hasMany(EscalaCaidaDetalle::class, 'IdEscalaCaida', 'IdEscalaCaida');
    }

    public function usuario()
    {
        return $this->belongsTo(Empleado::class, 'IdUsuario', 'IdEmpleado');  // Relación con el modelo Empleado
    }

}
