<?php

namespace Modules\SISPRO\Models;

use App\Models\ModelSISPRO;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use Modules\SISPRO\Models\Maestra\Diagnostico;

class FuaProcedimiento extends ModelSISPRO {

    protected $table = 'fuas_procedimientos';

    protected $primaryKey =  null;

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'IdFua',
        'Codigo', // codigoCpt
        'CantidadPrescrita',
        'CantidadEjecutada',
        'PrecioUnitario',
        'NumeroDx',
        'CodigoDx',

        // (new)
        'CodigoCPMS', //obligatorio
        'Resultado',
        'IdTipoDocProf',
        'NroDocProf',

        // (new)
        'IdTipoPersonal',
        'IdEspecialidad',
    ];

    protected $casts = [
        'IdFua' => 'integer',
    ];

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'CodigoDx', 'Codigo')->withDefault();
    }

    public function producto()
    {
        return $this->belongsTo(CatalogoServicio::class, 'Codigo', 'CodigoCpt')->withDefault();
        // return $this->belongsTo(CatalogoServicio::class, 'CodigoCPMS', 'Codigo')->withDefault();
    }

    public function getTramaAttribute()
    {
        $trama = new GeneradorTrama('Procedimientos');

        // 1. Id de la atención a la que pertenece
        $trama->setValue(1, $this->IdFua);

        // 2. Código CPT del procedimiento
        $trama->setValue(2, $this->Codigo);

        // 3. Código CPMS del procedimiento
        $trama->setValue(3, $this->CodigoCPMS);

        // 4. Correlativo del diagnóstico al que pertenece
        $trama->setValue(4, $this->NumeroDx);

        // 5. Cantidad prescrita
        $trama->setValue(5, $this->CantidadPrescrita);

        // 6. Cantidad entregada
        $trama->setValue(6, $this->CantidadEjecutada);

        // 7. Resultado del procedimiento
        $trama->setValue(7, $this->Resultado);

        // 8. Tipo de documento del profesional que realiza el procedimiento
        $trama->setValue(8, $this->IdTipoDocProf);

        // 9. Numero de documento del profesional que realiza el procedimiento
        $trama->setValue(9, $this->NroDocProf);

        // 10. Tipo de personal del salud
        $trama->setValue(10, str_pad($this->IdTipoPersonal, 2, '0', STR_PAD_LEFT));

        // 11. Especialidad del profesional
        $trama->setValue(11, $this->IdEspecialidad);

        $parts = $trama->getParts();

        return implode('|', $parts);
    }

    public function getTrama()
    {
        // 1. Id de la atención a la que pertenece
        $parts[] = $this->IdFua;
        // 2. Código CPT del procedimiento
        $parts[] = $this->Codigo;
        // 3. Código CPMS del procedimiento
        $parts[] = $this->CodigoCPMS;
        // 4. Correlativo del diagnóstico al que pertenece
        $parts[] = $this->NumeroDx;
        // 5. Cantidad prescrita
        $parts[] = $this->CantidadPrescrita;
        // 6. Cantidad entregada
        $parts[] = $this->CantidadEjecutada;
        // 7. Resultado del procedimiento
        $parts[] = $this->Resultado;
        // 8. Tipo de documento del profesional que realiza el procedimiento
        $parts[] = $this->IdTipoDocProf;
        // 9. Numero de documento del profesional que realiza el procedimiento
        $parts[] = $this->NroDocProf;
        // 10. Tipo de personal del salud
        $parts[] = str_pad($this->IdTipoPersonal, 2, '0', STR_PAD_LEFT);
        // 11. Especialidad del profesional
        $parts[] = $this->IdEspecialidad;

        return implode('|', $parts);
    }
}
