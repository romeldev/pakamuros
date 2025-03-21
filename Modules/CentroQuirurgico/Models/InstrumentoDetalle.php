<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class InstrumentoDetalle extends ModelBase
{

    protected $table = 'cqx_instrumento_detalles';

    protected $primaryKey = 'IdInstrumentoDetalle';

    public $timestamps = false;

    protected $fillable = [
        'IdProgramacion',
        'IdInstrumento',
        'IdTipoInstrumento',
        'Cantidad',
        'Observaciones',
        'FechaCreacion',
        'IdInstrumentoEnfermeria',
    ];

    protected $casts = [
        'IdProgramacion' => 'integer',
        'IdInstrumento' => 'integer',
        'IdTipoInstrumento' => 'integer',
        'IdInstrumentoEnfermeria' => 'integer',
        'FechaCreacion' => 'datetime',
    ];

    public function programacion()
    {
        return $this->belongsTo(Programacion::class, 'IdProgramacion', 'IdProgramacion');
    }
    public function instrumentos()
    {
        return $this->belongsTo(InstrumentosQuirurgicos::class, 'IdInstrumento', 'IdInstrumento');
    }
    public function tipos()
    {

        return $this->belongsTo(TipoIntrumentoQuirurgico::class, 'IdTipoInstrumento', 'IdTipoInstrumento');
    }
    public function instrumentosEnfermeria()
    {

        return $this->belongsTo(InstrumentoEnfermeria::class, 'IdInstrumentoEnfermeria', 'IdInstrumentoEnfermeria');
    }

    public function saveData($request)
    {
        $detallesGuardados = []; // Array para almacenar los objetos guardados

        // Guardar Instrumentos
        if (!empty($request->Instrumentos)) {
            foreach ($request->Instrumentos as $instrumento) {
                $detalle = new self(); // Crear una nueva instancia del modelo
                $detalle->IdProgramacion = $request->IdProgramacion;
                $detalle->FechaCreacion = now();
                $detalle->IdInstrumento = $instrumento['IdInstrumento']; // ID del instrumento
                $detalle->IdTipoInstrumento = $instrumento['IdTipoInstrumento'] ?? null; // Tipo si existe
                $detalle->Cantidad = $instrumento['Cantidad'];
                //  $detalle->Cantidad = $instrumento['Cantidad'] ?? 0; // Valor por defecto si no existe
                $detalle->Observaciones = $instrumento['Observaciones'] ?? 'Sin observaciones';
                $detalle->save(); // Guardar en la BD
                // Almacenar en el array de detalles guardados
                $detallesGuardados[] = $detalle;
            }
        }

        // Guardar Equipos
        if (!empty($request->Equipos)) {
            foreach ($request->Equipos as $equipo) {
                $detalle = new self(); // Crear una nueva instancia del modelo
                $detalle->IdProgramacion = $request->IdProgramacion;
                $detalle->FechaCreacion = now();
                $detalle->IdInstrumento = $equipo['IdInstrumento']; // ID del equipo
                $detalle->IdTipoInstrumento = $equipo['IdTipoInstrumento'] ?? null;
                //  $detalle->Cantidad = $equipo['Cantidad'];
                $detalle->Cantidad = $instrumento['Cantidad'] ?? 0; // Valor por defecto si no existe
                $detalle->Observaciones = $equipo['Observaciones'] ?? 'Sin observaciones';
                $detalle->save(); // Guardar en la BD
                // Almacenar en el array de detalles guardados
                $detallesGuardados[] = $detalle;
            }
        }

        $detalle->save();
        return $detalle;
    }


    public function deleteData()
    {
        return $this->delete();
    }
}
