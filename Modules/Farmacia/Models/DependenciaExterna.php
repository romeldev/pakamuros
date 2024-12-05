<?php

namespace Modules\Farmacia\Models;

class DependenciaExterna  extends Almacen
{
    protected static function booted()
    {
        static::addGlobalScope('DependenciaExterna', function ($query) {
            $query->where('idTipoLocales', 'X')
                ->where('IdAlmacen', '>', 0);
        });
    }

    public function saveData($request)
    {
        $request->IdTipoLocales = 'X';
        $request->EsFarmacia = 0;
        parent::saveData($request);
        return $this;
    }
}
