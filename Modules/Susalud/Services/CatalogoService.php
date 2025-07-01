<?php

namespace Modules\Susalud\Services;

use Modules\Susalud\Models\Catalogo\Estado;
use Modules\Susalud\Models\Catalogo\Filiacion;
use Modules\Susalud\Models\Catalogo\Genero;
use Modules\Susalud\Models\Catalogo\Iafas;
use Modules\Susalud\Models\Catalogo\Producto;

class CatalogoService
{

    public static function new(): CatalogoService
    {
        return new self();
    }

    public function getIafasByCodigo(string $codigo): ?Iafas
    {
        if( trim($codigo) === '' )  return null;
        return Iafas::where('CO_IAFASCODE', $codigo)->first();
    }
    
    public function getProductoByCodigoAndIafasCodigo(string $codigo, string $iafasCodigo): ?Producto
    {
        if( trim($codigo) === '' || trim($iafasCodigo) === '' )  return null;
        return Producto::where('CO_IAFACODE', $iafasCodigo)->where('CO_PRODCODE', $codigo)->first();
    }

    public function getFiliacionByCodigo(string $codigo): ?Filiacion
    {
        if( trim($codigo) === '' )  return null;
        return Filiacion::where('CO_FILIACIONCODE', $codigo)->first();
    }

    public function getGeneroByCodigo(string $codigo): ?Genero
    {
        if( trim($codigo) === '' )  return null;
        return Genero::where('CO_GECODE', $codigo)->first();
    }

    public function getEstadoByCodigo(string $codigo): ?Estado
    {
        if( trim($codigo) === '' )  return null;
        return Estado::where('CO_ESTACODE', $codigo)->first();
    }
}