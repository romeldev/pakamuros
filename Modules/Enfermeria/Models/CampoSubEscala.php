<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class CampoSubEscala extends ModelBase {

    protected $table = 'EnfCampoSubEscala';
    protected $primaryKey = 'IdCampo';
    public $timestamps = false;

    protected $fillable = [
        'Idsubescala',
        'Descripcion',
    ];

    protected $casts = [
        'Idsubescala' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->with('subescalaCampo')
            ->orderBy('Descripcion', 'asc') // Ordenar alfabéticamente
            ->get()
            ->transform(function ($item) {
                return [
                    'value' => $item->IdCampo,
                    'text'  => $item->Descripcion . ' - ' . ($item->subescalaCampo->Descripcion ?? '')
                    // 'text'  => $item->Descripcion . ' - ' . ($item->subescala->Descripcion ?? '')
                ];
            });
    }

    public function saveData($request){

        $this->Idsubescala = $request->Idsubescala;
        $this->Descripcion = $request->Descripcion;
        $this->save();
        return $this;
    }

    public function deleteData(){
        return $this->delete();
    }
    public function subescalaCampo()
    {
        return $this->belongsTo(SubEscala::class, 'Idsubescala');
    }
    public function subescala()
    {
        return $this->belongsTo(SubEscala::class, 'IdCampo', 'Idsubescala');
    }
    public function valoresCampo()
    {
        return $this->hasMany(ValorCampo::class, 'IdCampo');
    }
}

