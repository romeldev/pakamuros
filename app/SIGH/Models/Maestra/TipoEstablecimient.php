<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoEstablecimient extends ModelSIGH {

    protected $table = 'TipoEstablecimiento';
    protected $primaryKey = 'idtipo';

    protected $fillable = [
        'idtipo',
        'Nombre',
      
    ];
    protected $casts = [
        'idtipo' => 'integer',        
    ];
    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->idtipo,
                'text'  => $item->Nombre,
               
            ];
        });
    }
  

}
