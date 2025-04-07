<?php

namespace Modules\AnatoPatologia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;

class DetalleCervicalInforme extends ModelSIGH
{
    // Especificar la tabla asociada a este modelo
    protected $table = 'SIGH.dbo.AnatoDetalleCervicalInforme';

    // Especificar el nombre de la clave primaria si no es "id"
    protected $primaryKey = 'IdCervicalInforme';

    // Desactivar las marcas de tiempo si no existen en la tabla
    public $timestamps = true;

    // Especificar los campos que se pueden asignar en masa
    protected $fillable = [
        'IdInforme',
        'IdAnatoMetodoEvaluacion',
        'IdAnatoOrigenMuestra',
        'CalidadMuestra',
        'MotivoSatis',
        'ComponenteEndo',
        'Negativo',
        'IdAnatoAnormalidades',
        'OtrosHallazgos',

        'IdUsuario',
        'FechaRegistro',

    ];

    protected $casts = [
        'IdInforme' => 'integer',
        'IdAnatoMetodoEvaluacion' => 'integer',
        'IdAnatoAnormalidades' => 'integer',
        'IdAnatoOrigenMuestra' => 'integer',
        'Negativo' => 'boolean',
        'IdInforme' => 'integer',
        'CalidadMuestra' => 'integer',
        'ComponenteEndo' => 'integer',
        'FechaRegistro' => 'datetime',
    ];


    public function deleteData()
    {
        return $this->delete();
        return true;
    }
    public function informeCervi()
    {
        return $this->belongsTo(Informes::class, 'IdInforme', 'IdInforme');
    }
    public function evaluacion()
    {
        return $this->belongsTo(MetodoEvaluacion::class, 'IdAnatoMetodoEvaluacion', 'IdAnatoMetodoEvaluacion');
    }
    public function origenMuestra()
    {
        return $this->belongsTo(OrigenMuestra::class, 'IdAnatoOrigenMuestra', 'IdAnatoOrigenMuestra');
    }
    public function anormalidad()
    {
        return $this->belongsTo(Anormalidades::class, 'IdAnatoAnormalidades', 'IdAnatoAnormalidades');
    }
    public function usuarioCervico()
    {
        return $this->belongsTo(Empleado::class, 'IdUsuario', 'IdEmpleado');  // Relación con el modelo Empleado
    }

    public function detalleOrganismos()
    {
        return $this->hasMany(DetalleCervicalOrganismo::class, 'IdCervicalInforme');  // Relación con el modelo Empleado
    }
    public function detallesCambiosCel()
    {
        return $this->hasMany(DetalleCervicalCambiosCel::class, 'IdCervicalInforme');  // Relación con el modelo Empleado
    }
}
