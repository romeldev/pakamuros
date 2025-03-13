<?php

namespace Modules\Docencia\Models;

use App\Models\ModelBase;

class TipoConsentimiento extends ModelBase {

    protected $table = 'DcTiposConsentimiento';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    protected $fillable = [
        'Descripcion',
        'Abreviatura',
        'Activo',

    ];

    protected $casts = [
        'Activo' => 'boolean',

    ];

    CONST DOCENCIA = 1;
    CONST INFORMACION_GENERAL = 2;


    public function scopeDisplaySelect($builder){
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->Id,
                'text'  => $item->Descripcion,
                'abreviatura' => $item->Abreviatura,
            ];
        });
    }


    public function saveData($request){
        $this->Descripcion = $request->Descripcion;
        $this->Abreviatura = $request->Abreviatura;
        $this->Activo = $request->Activo;
        $this->save();
        return $this;
    }


}
