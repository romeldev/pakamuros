<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diagnostico extends Model
{
    public $timestamps = false;
    protected $table = 'Diagnosticos';
    protected $primaryKey = 'IdDiagnostico';
    protected $connection = 'sqlsrv_sigh';



    public function scopeDisplaySelect($builder)
    {
        return $builder->OrderBy('Descripcion')->get()->transform(function ($item) {
            return [
                'value' => $item->IdDiagnostico,
                'text' => $item->Descripcion,
                'CodigoCIE10'  => $item->CodigoCIE10
            ];
        });
    }

    public function getTextAttribute()
    {
        return '(' . trim($this->CodigoCIE10) . ') ' . $this->Descripcion;
    }
}
