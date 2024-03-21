<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoSubsector extends ModelSIGH {

    protected $table = 'TiposSubsector';
    protected $primaryKey = 'IdTipoSubsector';

    protected $fillable = [
        'IdTipoSubsector',
        'Descripcion',
      
    ];
    protected $casts = [
        'IdTipoSubsector' => 'integer',        
    ];
    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoSubsector,
                'text'  => $item->Descripcion,
               
            ];
        });
    }
  

}
