<?php

namespace Modules\Laboratorio\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Laboratorio\Models\v1\ExamenPlantilla;
use Modules\Laboratorio\Models\v1\PruebaPlantilla;

class CargaFua extends Model
{
    protected $table = 'CargaFua';
    protected $primaryKey = 'IdCargaFua';
    public $timestamps = false;

    protected $fillable = [
        'IdExamenPlantilla',
        'IdPrueba',
        'OrdenFua',
        'MuestraResultado',
        'Estado',
        'IdPruebaPlantilla'
    ];

    protected $casts = [
        'IdCargaFua' => 'integer',
        'IdExamenPlantilla'=>'integer',
        'IdPrueba'=>'string',
        'OrdenFua'=>'integer',
        'Estado' => 'boolean',
        'MuestraResultado' => 'boolean',
        'IdPruebaPlantilla'=>'integer'
    ];

    public function ExamenPlantilla(){
        return $this->hasOne(ExamenPlantilla::class,'IdExamenPlantilla','IdExamenPlantilla')->withDefault();
    }

    public function PruebaPlantilla(){
        return $this->belongsTo(PruebaPlantilla::class,'IdPruebaPlantilla','IdPruebaPlantilla');
    }

    // public function VPruebas(){
    //     return $this->hasOne(VPruebas::class,'IdPrueba','IdPrueba')->withDefault();
    // }

    public function saveData($request){

        $this->IdExamenPlantilla=$request->IdExamenPlantilla;
        $this->IdPrueba=$request->IdPrueba;
        $this->IdPruebaPlantilla=$request->IdPruebaPlantilla;
        $this->OrdenFua=$request->OrdenFua;
        $this->MuestraResultado=$request->MuestraResultado;
        $this->Estado=$request->Estado;

        $this->save();
        return $this;
    }

    public function deleteData(){
        return $this->delete();
    }

}
