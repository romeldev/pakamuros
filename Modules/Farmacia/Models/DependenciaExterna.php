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
        $this->descripcion = $request->Descripcion;
        $this->codigoSISMED = $request->CodigoSISMED;
        $this->idTipoLocales = 'X';
        $this->idEstado = $request->IdEstado;
        if ($this->idAlmacen > 0) {
            //UPDATE
        } else{
            $this->idAlmacen = $this->max('idAlmacen') + 1;
        }
        $this->save();
        return $this;
    }
}
