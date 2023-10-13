<?php

namespace Modules\General\Models;

use App\Models\ModelSIGH;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DiagnosticoGrupo extends ModelSIGH {

    protected $table = 'DiagnosticosGrupos';

    protected $primaryKey = 'IdGrupo';

    protected $fillable = [
        'Descripcion',
        'IdCapitulo',
    ];

    protected $casts = [
        'IdCapitulo' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->OrderBy('Descripcion')->get()->transform(function ($item) {
            return [
                'value' => $item->IdGrupo,
                'text' => $item->Descripcion,
                'IdCapitulo' => $item->IdCapitulo,
            ];
        });
    }

    public function capitulo()
    {
        return $this->belongsTo(DiagnosticoCapitulo::class, 'IdCapitulo');
    }

    public function categorias()
    {
        return $this->hasMany(DiagnosticoCategoria::class, 'IdGrupo');
    }
}
