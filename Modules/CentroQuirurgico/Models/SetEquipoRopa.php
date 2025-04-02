<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class SetEquipoRopa extends ModelBase
{

    protected $table = 'cqx_SetEquipoRopa';

    protected $primaryKey = 'IdSetEquipoRopa';

    public $timestamps = false;

    protected $fillable = [
        'Nombre',
        'IdProcedencia',
        'Estado',
        'Conteniddo',
        'TotalPiezas',
    ];

    protected $casts = [
        'IdProcedencia' => 'integer',

       
    ];
    public function detalles() // Relación de uno a muchos
    {
        return $this->hasMany(SetDetalleEquipoRopa::class, 'IdSetEquipoRopa', 'IdSetEquipoRopa');
    }



}
