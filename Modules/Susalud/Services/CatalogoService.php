<?php

namespace Modules\Susalud\Services;
use Modules\Susalud\Models\Catalogo\ErrorSolicitud;
use Modules\Susalud\Models\Catalogo\Estado;
use Modules\Susalud\Models\Catalogo\EstadoCivil;
use Modules\Susalud\Models\Catalogo\Filiacion;
use Modules\Susalud\Models\Catalogo\Genero;
use Modules\Susalud\Models\Catalogo\Iafas;
use Modules\Susalud\Models\Catalogo\IndiRestric;
use Modules\Susalud\Models\Catalogo\Ipress;
use Modules\Susalud\Models\Catalogo\Producto;
use Modules\Susalud\Models\Catalogo\TipoAfiliacion;
use Modules\Susalud\Models\Catalogo\TipoDocumento;
use Modules\Susalud\Models\Catalogo\TipoMoneda;
use Modules\Susalud\Models\Catalogo\TipoPlan;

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

    public function getIpressByCodigo(string $codigo): ?Ipress
    {
        if( trim($codigo) === '' )  return null;
        return Ipress::where('CO_RENIPRESS', $codigo)->first();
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

    public function getTipoDocumentoByCodigo(string $codigo): ?TipoDocumento
    {
        if( trim($codigo) === '' )  return null;
        return TipoDocumento::where('CO_DNICODE', $codigo)->first();
    }

    public function getTipoPlanByCodigo(string $codigo): ?TipoPlan
    {
        if( trim($codigo) === '' )  return null;
        return TipoPlan::where('CO_TIPOPLAN', $codigo)->first();
    }

    public function getTipoMonedaByCodigo(string $codigo): ?TipoMoneda
    {
        if( trim($codigo) === '' )  return null;
        return TipoMoneda::where('CO_MONECODE', $codigo)->first();
    }

    public function getTipoAfiliacionByCodigo(string $codigo): ?TipoAfiliacion
    {
        if( trim($codigo) === '' )  return null;
        return TipoAfiliacion::where('CO_AFICODE', $codigo)->first();
    }

    public function getIndiRestricByCodigo(string $codigo): ?IndiRestric
    {
        if( trim($codigo) === '' )  return null;
        return IndiRestric::where('CO_INRESTRIC', $codigo)->first();
    }

    public function getErrorSolicitudByTipoAndCodigo(string $tipo, string $codigo): ?ErrorSolicitud
    {
        if( trim($codigo) === '' && trim($tipo) === '' )  return null;
        return ErrorSolicitud::where('CO_ERRORTIPO', $tipo)->where('CO_ERRORCODE', $codigo)->first();
    }

    public function getEstadoCivilByCodigo(string $codigo): ?EstadoCivil
    {
        if( trim($codigo) === '' )  return null;
        return EstadoCivil::where('CO_ESCIVIL', $codigo)->first();
    }
}