<?php

namespace Modules\Common\Models;
use App\Models\ModelBase;

class AutorizaCatalogoServicio extends ModelBase
{
    protected $table = 'SIGH.dbo.LogAutorizaCatalogoServicio';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'IdUsuario',
        'IdUsuarioAutoriza',
        'IdCatalogoServicio',
        'action',
        'Comentario',
    ];

    protected $casts = [
        'IdUsuario' => 'integer',
        'IdCatalogoServicio' => 'integer',
    ];


    // Método para guardar (crear o actualizar)
    public function saveData($request)
    {
        $this->IdUsuario = $request->IdUsuario;
        $this->IdUsuarioAutoriza = $request->IdUsuarioAutoriza;
        $this->IdCatalogoServicio = $request->IdCatalogoServicio;
        $this->action = $request->action;
        $this->Comentario = $request->Comentario;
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
