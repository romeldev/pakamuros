<?php

namespace Modules\Laboratorio\Models\v1;

use App\Models\ModelBase;

class Prueba extends ModelBase
{

    protected $table = 'Pruebas';
    protected $primaryKey = 'IdPrueba';
    public $timestamps = false;

    protected $fillable = [
        'IdPrueba',
        'Descripcion',
        'Orden',
        'Medida',
        'TieneValorReferencial',
        'EsPlantilla',
        'TipoValorReferencial',
        'MinimoValorReferencial',
        'MaximoValorReferencial',
        'Metodo',
        'TipoCampo',
        'DatosCombo',
        'clave_p',
        'tiene_val_ref_det',
        'val_ref_det',
        'adicional',
        'ClaveInterfazado',
        'CodigoInterno',
        'IdPlantilla',
    ];

    protected $casts = [
        'DatosCombo' => 'array',
        'TieneValorReferencial' => 'boolean',
        'EsPlantilla' => 'boolean',
        'MinimoValorReferencial' => 'double',
        'MaximoValorReferencial' => 'double',
        'tiene_val_ref_det' => 'boolean',
        'val_ref_det' => 'array',
    ];

    public function plantilla()
    {
        return $this->belongsTo(PruebaPlantilla::class, 'IdPlantilla');
    }

    public function examen(){
        return $this->belongsTo(Examen::class, 'IdExamen');
    }
}
