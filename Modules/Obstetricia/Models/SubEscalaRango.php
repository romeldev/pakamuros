<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class SubEscalaRango extends ModelBase {

    protected $table = 'EnfRangoSubEscala';
    protected $primaryKey = 'IdRango';
    public $timestamps = false;

    protected $fillable = [
        'IdSubescala',
        'Descripcion',
        'Menor',
        'Mayor',
        'Color'
    ];

    protected $casts = [
        'IdSubescala' => 'integer',
        'Menor' => 'float',
        'Mayor' => 'float',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value'  => $item->IdRango,
                'text'   => $item->Descripcion
            ];
        });
    }

    public function saveData($request){

        $this->IdSubescala = $request->IdSubescala;
        $this->Descripcion = $request->Descripcion;
        $this->Menor = $request->Menor;
        $this->Mayor = $request->Mayor;
        $this->Color = $request->Color;
        $this->save();
        return $this;
    }

    public function deleteData(){
        return $this->delete();
    }
    public function subescala()
    {
        return $this->belongsTo(SubEscala::class, 'IdSubescala', 'IdSubescala');
    }
}

