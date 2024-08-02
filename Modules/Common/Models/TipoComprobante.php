<?php

namespace Modules\Common\Models;

use Illuminate\Database\Eloquent\Model;

class TipoComprobante extends Model
{
    protected $table = 'caja_tipo_comprobante'; // Asegúrate de que el nombre de la tabla sea correcto

    protected $primaryKey = 'id';

    protected $fillable = ['descripcion'];



    public $timestamps = false; // Si no estás usando timestamps

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->id,
                'text'  => $item->descripcion,


            ];
        });
    }
    public function saveData($request)
    {
       // $this->IdServicio = $request->IdServicio;
        // $this->IdTipoServicio = $this->Servicio->IdTipoServicio;

        $this->descripcion = $request->descripcion;

        $this->save();

      //  $this->savePuntoCarga($request);
        // dd('consultorio', $this->load(['PuntoCarga', 'ServiciosSis'])->toArray());
        return $this;
    }
    public function deleteData(){
        return $this->delete();
    }

    public function cajaCaja()
    {
        return $this->hasMany(CajaCaja::class, 'IdTipoComprobante', 'id');
    }

    public function numeroDocumento()
    {
        return $this->hasMany(NumeroDocumento::class, 'IdTipoComprobante', 'id');
    }

}
