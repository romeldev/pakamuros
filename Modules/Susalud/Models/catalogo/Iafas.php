<?php

namespace Modules\Susalud\Models\Catalogo;

use Modules\Susalud\Models\ModelSusalud;

class Iafas extends ModelSusalud {

    protected $table = 'SUSALUD_SSTM_IAFAS';

    protected $fillable = [
        'VA_FLAGFOTOS',
        'CO_SITEDSCODE',
        'CO_IAFASCODE',
        'NO_SHORTNAME',
        'NO_IAFASNAME',
        'DE_IAFASDIR1',
        'DE_HOSTNAME',
        'DE_IAFASRUCS',
        'NU_PORFCODE',
        'CO_APLCCODE',
        'DE_HOSTCONTI',
        'CO_STATEASOC',
        'CO_IAFASESPEC',
        'CO_DIASPLAZO',
        'CO_GRUPCIE10',
        'DE_HOSTFTP',
        'CO_TECNOLOGIA',
        'VA_FLAGSEG',
        'HAY_CONVENIO',
    ];

    protected $casts = [
        'HAY_CONVENIO' => 'boolean',
    ];

    public function saveData($request)
    {
        $this->CO_IAFASCODE = $request->codigo;
        $this->DE_IAFASRUCS = $request->ruc;
        $this->NO_IAFASNAME = $request->nombre;
        $this->NO_SHORTNAME = $request->nombreAbreviado;
        $this->DE_IAFASDIR1 = $request->direccion;
        $this->DE_HOSTNAME = $request->host;
        $this->DE_HOSTCONTI = $request->hostContingencia;
        $this->HAY_CONVENIO = $request->convenio == true;
        $this->save();
        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
    }

}
