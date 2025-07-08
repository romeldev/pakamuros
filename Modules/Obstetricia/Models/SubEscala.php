<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class SubEscala extends ModelBase {

    protected $table = 'EnfSubEscala';
    protected $primaryKey = 'IdSubescala';
    public $timestamps = false;

    protected $fillable = [
        'IdEscala',
        'Descripcion',
    ];

    protected $casts = [
        'IdEscala' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value'  => $item->IdSubescala,
                'text'   => $item->Descripcion
            ];
        });
    }

    public function saveData($request){

        $this->IdEscala = $request->IdEscala;
        $this->Descripcion = $request->Descripcion;
        $this->save();
        return $this;
    }

    public function deleteData(){
        return $this->delete();
    }
    public function escala()
    {
        return $this->belongsTo(EscalaCrud::class, 'IdEscala', 'Id');
    }
    public function campos()
    {
        return $this->hasMany(CampoSubEscala::class, 'IdSubEscala', 'IdCampo');
    }
    // Relación con los rangos
    public function rangos()
    {
        return $this->hasMany(SubEscalaRango::class, 'IdSubescala');
    }

}

