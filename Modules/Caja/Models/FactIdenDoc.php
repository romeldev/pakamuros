<?php

namespace Modules\Caja\Models;

use App\Models\ModelBase;

class FactIdenDoc extends ModelBase {

    protected $table = 'SISJAEN.dbo.fact_identity_docs';
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'name',
        'length',
        'exact_length',
        'type',
        'sigh_doc_id',
    ];

    protected $casts = [
        'length' => 'integer',
        'exact_length' => 'boolean',
        'sigh_doc_id' => 'integer',
    ];

    public function scopeDisplaySelect(){
        return $this->orderBy('name', 'ASC')->get()->transform( function($row) {
            return [
                'value' => $row->id,
                'text' => $row->name,
                'length' => $row->length,
                'lengExacto' => $row->exact_length,
                'type' => $row->type,
                'sigh_id' => $row->sigh_doc_id,
            ];
        });
    }
}
