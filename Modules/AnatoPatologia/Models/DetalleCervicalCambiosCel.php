<?php

namespace Modules\AnatoPatologia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;

class DetalleCervicalCambiosCel extends ModelSIGH
{
    // Especificar la tabla asociada a este modelo
    protected $table = 'SIGH.dbo.AnatoDetalleCervicalCambiosCel';

    // Especificar el nombre de la clave primaria si no es "id"
    protected $primaryKey = 'IdCervicalCambiosCel';

    // Desactivar las marcas de tiempo si no existen en la tabla
    public $timestamps = false;

    // Especificar los campos que se pueden asignar en masa
    protected $fillable = [
        'IdCervicalInforme',
        'IdAnatoCambiosCelulares',

    ];

    protected $casts = [
        'IdCervicalInforme' => 'integer',
        'IdAnatoCambiosCelulares' => 'integer',
    ];


    public function deleteData()
    {
        return $this->delete();
        return true;
    }
    public function detalleCervical()
    {
        return $this->belongsTo(DetalleCervicalInforme::class, 'IdCervicalInforme', 'IdCervicalInforme');
    }
    public function cambiosCelulares()
    {
        return $this->belongsTo(CambiosCelulares::class, 'IdAnatoCambiosCelulares', 'IdAnatoCambiosCelulares');
    }
}
