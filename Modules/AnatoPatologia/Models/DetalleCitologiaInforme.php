<?php

namespace Modules\AnatoPatologia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;

class DetalleCitologiaInforme extends ModelSIGH
{
    // Especificar la tabla asociada a este modelo
    protected $table = 'SIGH.dbo.AnatoDetalleCitologiaInforme';

    // Especificar el nombre de la clave primaria si no es "id"
    protected $primaryKey = 'IdCitologiaInforme';

    // Desactivar las marcas de tiempo si no existen en la tabla
    public $timestamps = false;

    // Especificar los campos que se pueden asignar en masa
    protected $fillable = [
        'IdInforme',
        'DiagnosticoInf',
        'DescripcionMicro',
        'DescripcionMacro',

    ];

    protected $casts = [
        'IdInforme' => 'integer',
    ];


    public function deleteData()
    {
        return $this->delete();
        return true;
    }
    public function informeCito()
    {
        return $this->belongsTo(Informes::class, 'IdInforme', 'IdInforme');
    }
    public function diagnosticosInf()
    {
        return $this->hasMany(DetalleDiagnosticoInf::class, 'IdCitologiaInforme', 'IdCitologiaInforme');
    }
}
