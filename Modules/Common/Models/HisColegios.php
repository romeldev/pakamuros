<?php

namespace Modules\Common\Models;
use App\Models\ModelBase;



class HisColegios extends ModelBase
{
    protected $table = 'HisColegios';
    protected $primaryKey = 'IdColegio';
    public $timestamps = false;

    protected $fillable = [
        'Descripcion',
        'CodigoRefcon'
    ];

    protected $casts = [
        'IdColegio' => 'integer',
    ];

    // Método para guardar (crear o actualizar)
    public function saveData($request)
    {
        $this->Descripcion = $request->Descripcion;
        $this->CodigoRefcon = $request->CodigoRefcon;
        $this->save();

        return $this;
    }

    // Método para eliminar
    public function deleteData()
    {
        $this->delete();
        return true;
    }
}
