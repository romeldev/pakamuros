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
        'Menor',
        'Mayor',
        'IdEdadMenor',
        'IdEdadMayor'
    ];

    protected $casts = [
        'Menor' => 'integer',
        'Mayor' => 'integer',
        'IdEdadMenor' => 'integer',
        'IdEdadMayor' => 'integer'
    ];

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
        $this->Menor = $request->Menor;
        $this->Mayor = $request->Mayor;
        $this->IdEdadMenor = $request->IdEdadMenor;
        $this->IdEdadMayor = $request->IdEdadMayor;
        $this->save();
        return $this;
    }

    public function deleteData(){
        return $this->delete();
    }

    public function tipoEdadMenor()
    {
        return $this->belongsTo(EscalaTipoEdad::class, 'IdEdadMenor');
    }
    public function tipoEdadMayor()
    {
        return $this->belongsTo(EscalaTipoEdad::class, 'IdEdadMayor');
    }
}

