<?php

namespace Modules\SISPRO\Models\Rc;

use App\Models\ModelSISPRO;
use Modules\SISPRO\Models\Maestra\Servicio;

class Rc77 extends ModelSISPRO {

    protected $table = 'rc_77';

    protected $primaryKey =  'Id';

    public $timestamps = false;

    protected $fillable = [
        'Codigo',
        'CodigoPreventivo',
        'Activo',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->CodigoPreventivo,
                'text'  => $item->CodigoPreventivo .' - '.$item->CodigoPrestacional->Descripcion,
                'codigoRc77' => $item->Codigo,
            ];
        });
    }

    public function codigoPrestacional()
    {
        return $this->belongsTo(Servicio::class, 'CodigoPreventivo', 'IdServicio');
    }


}
