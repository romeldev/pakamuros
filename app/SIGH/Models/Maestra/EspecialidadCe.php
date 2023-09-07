<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\FactCatalogoServicio;

class EspecialidadCe extends ModelSIGH {

    protected $table = 'EspecialidadCE';

    protected $primaryKey = 'IdEspecialidadCE';

    protected $fillable = [
        'IdEspecialidad',
        'TiempoPromedioAtencion',
        'IdProductoConsulta',
        'IdProductoInterconsulta',
    ];

    protected $casts = [
        'IdEspecialidad' => 'integer',
        'TiempoPromedioAtencion' => 'integer',
        'IdProductoConsulta' => 'integer',
        'IdProductoInterconsulta' => 'integer',
    ];


    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class, 'IdEspecialidad', 'IdEspecialidad')->withDefault();
    }

    public function productoConsulta()
    {
        return $this->belongsTo(FactCatalogoServicio::class, 'IdProductoConsulta', 'IdProducto')->withDefault();
    }

}
