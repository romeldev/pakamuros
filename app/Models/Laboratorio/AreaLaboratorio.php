<?php

namespace App\Models\Laboratorio;

use App\Models\Examen;
use Illuminate\Database\Eloquent\Model;

class AreaLaboratorio extends Model
{
    public $timestamps = false;
    protected $table = 'AreasLaboratorio';
    protected $primaryKey = 'IdAreaLaboratorio';
    protected $connection = 'sqlsrv';

    protected $hidden = [
        'pivot',
    ];

    protected $fillable = [
        'IdAreaLaboratorio',
        'Nombre',
        'Estado',
        'Detalle'
    ];


    public function examenes()
    {
        return $this->hasMany(Examen::class,  'IdAreaLaboratorio');
    }

    public function examenesPlantilla()
    {
        return $this->hasMany(ExamenPlantilla::class,  'IdAreaLaboratorio');
    }
}
