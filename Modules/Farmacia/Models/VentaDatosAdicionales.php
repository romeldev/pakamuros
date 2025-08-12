<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\RecetaFarm;

class VentaDatosAdicionales extends ModelSIGH {

    protected $table = 'VentaDatosAdicionales';

    protected $primaryKey = 'Id';

    public $incrementing = false;

    protected $fillable = [
        'IdReceta',
        'MovNumero',
        'IdPreventa',
        'IdTipoDocumento',
        'NroDocumento',
        'ApellidosNombre',
        'Direccion'
    ];

    protected $casts = [
        'IdReceta' => 'integer',
        'MovNumero' => 'integer',
        'IdPreventa' => 'integer',
        'IdTipoDocumento' => 'integer',
    ];

    public function receta()
    {
        return $this->belongsTo(RecetaFarm::class, 'IdReceta', 'idReceta');
    }

    public function saveData($request){
        $recibe = $request->Recibe;
        $this->IdReceta = $request['IdReceta'];
        $this->IdTipoDocumento = $recibe['IdTipoDocumento'];
        $this->NroDocumento = $recibe['NroDocumento'];
        $this->ApellidosNombre = $recibe['ApellidosNombre'];
        $this->Direccion = $recibe['Direccion'];
        $this->save();

    }

}
