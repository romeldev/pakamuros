<?php

namespace Modules\AnatoPatologia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;

class DetalleCervicalOrganismo extends ModelSIGH
{
    // Especificar la tabla asociada a este modelo
    protected $table = 'SIGH.dbo.AnatoDetalleCervicalOrganismo';

    // Especificar el nombre de la clave primaria si no es "id"
    protected $primaryKey = 'IdCervicalOrganismo';

    // Desactivar las marcas de tiempo si no existen en la tabla
    public $timestamps = false;

    // Especificar los campos que se pueden asignar en masa
    protected $fillable = [
        'IdCervicalInforme',
        'IdAnatoOrganismos',

    ];

    protected $casts = [
        'IdCervicalInforme' => 'integer',
        'IdAnatoOrganismos' => 'integer',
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
    public function organismos()
    {
        return $this->belongsTo(Organismos::class, 'IdAnatoOrganismos', 'IdAnatoOrganismos');
    }
}
