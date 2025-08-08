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
        'Detalle',
    ];

    protected $casts = [
        'IdUsuario' => 'integer',
        'IdCatalogoServicio' => 'integer',
    ];


}
