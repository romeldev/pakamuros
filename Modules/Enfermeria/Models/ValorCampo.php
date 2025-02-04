<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class ValorCampo extends ModelBase {

    protected $table = 'EnfValorCampo';
    protected $primaryKey = 'IdValorCampo';
    public $timestamps = false;

    protected $fillable = [
        'IdCampo',
        'Descripcion',
        'Valor'
    ];

    protected $casts = [
        'IdCampo' => 'integer',
        'Valor' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value'  => $item->IdValorCampo,
                'text'   => $item->Descripcion
            ];
        });
    }

    public function saveData($request){

        $this->IdCampo = $request->IdCampo;
        $this->Descripcion = $request->Descripcion;
        $this->Valor = $request->Valor;
        $this->save();
        return $this;
    }

    public function deleteData(){
        return $this->delete();
    }

    public function relaConCampo()
    {
        return $this->belongsTo(CampoSubEscala::class, 'IdCampo');
    }

    public function campo()
    {
        return $this->belongsTo(CampoSubEscala::class, 'IdCampo');
    }

}

