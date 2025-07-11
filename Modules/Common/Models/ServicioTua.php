<?php

namespace Modules\Common\Models;
use App\Models\ModelBase;

class ServicioTua extends ModelBase
{
    protected $table = 'ServicioTua';
    protected $primaryKey = 'IdServicio';

    protected $fillable = [
        'Nombre',
        'IdAgrupacionServicio',
        'Hora',
    ];
    
    protected $casts = [
        'IdServicio' => 'integer',
        'IdAgrupacionServicio' => 'integer',
        'Hora' => 'datetime',
    ];

    // Método para guardar (crear o actualizar)
    public function saveData($request)
    {
        $this->Nombre = $request->Nombre;
        $this->IdAgrupacionServicio = $request->IdAgrupacionServicio;
        $this->Hora = $request->Hora;
        $this->save();
        return $this;
    }

    // Método para eliminar
    public function deleteData()
    {
        $this->delete();
        return true;
    }

}
