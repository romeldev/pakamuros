<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class EscalaCrud extends ModelBase {

    protected $table = 'EnfEscala';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'Codigo',
        'Descripcion',
    ];

    protected $casts = [];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value'  => $item->Id,
                'text'   => $item->Descripcion
            ];
        });
    }

    public function saveData($request){

        $this->Codigo = $request->Codigo;
        $this->Descripcion = $request->Descripcion;
        $this->save();
        return $this;
    }

    public function deleteData(){
        return $this->delete();
    }

}

