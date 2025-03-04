<?php

namespace App\SIGH\Models\Common;

use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\SIGH\Models\Maestra\RecetaDosis;
use App\SIGH\Models\Maestra\RecetaFrecuencia;
use App\SIGH\Models\Maestra\RecetaVia;
use Modules\Enfermeria\Models\KardexDetalle;
use Modules\Enfermeria\Models\KardexRegistro;

class RecetaDetalleFarm extends RecetaDetalle {

    public function getFrecuenciaAttribute()
    {
        return $this->observaciones;
    }

    public function setFrecuenciaAttribute($value)
    {
        return $this->attributes['observaciones'] = $value;
    }

    public function receta()
    {
        return $this->belongsTo(RecetaFarm::class, 'idReceta', 'idReceta');
    }

    public function item()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'idItem', 'IdProducto');
    }

    public function via()
    {
        return $this->belongsTo(RecetaVia::class, 'IdViaAdministracion', 'IdViaAdministracion')->withDefault();
    }

    public function dosis()
    {
        return $this->belongsTo(RecetaDosis::class, 'idDosisRecetada', 'idDosis')->withDefault();
    }

    public function frecuencia()
    {
        return $this->belongsTo(RecetaFrecuencia::class, 'IdFrecuencia', 'IdFrecuencia')->withDefault();
    }

    public function frecuenciaModel()
    {
        return $this->belongsTo(RecetaFrecuencia::class, 'IdFrecuencia', 'IdFrecuencia')->withDefault();
    }
    //se agrego
    public function dosisDetalle()
{
    return $this->hasMany(DetalleDosis::class, 'idItem', 'idItem');
}

    public function kardexRegistros()
    {
        return $this->hasMany(KardexRegistro::class,
            ['IdRecurso', 'IdItem'],
            ['idReceta', 'idItem'],
        )->where('TipoRecurso', 'RecetaDetalleFarm');
    }

    public function getIndicacionAttribute()
    {
        $indicacion = null;
        if($this->TipoProducto == 0){
            $item = $this->Item;
            $frecuencia = $this->observaciones;
            $indicacion = $item->Denominacion;
            $indicacion .= " en dosis de {$this->DosisUnitaria} {$this->UnidadMedida}";
            $indicacion .= " {$frecuencia}";

            if($this->IdViaAdministracion){
                $indicacion .= ", vía {$this->Via->Descripcion}";
            }

            if($this->DuracionTratamiento){
                $indicacion .= " por {$this->DuracionTratamiento}";
            }
        }

        return $indicacion;
    }

    public function getIndicacion2Attribute()
    {
        $indicacion = null;
        if($this->TipoProducto == 0){
            $item = $this->Item;
            $frecuencia = $this->observaciones;
            // $indicacion = $item->Denominacion;
            $indicacion = trim($item->Nombre).', ';

            $indicacion .= " en dosis de {$this->DosisUnitaria} {$this->UnidadMedida}";
            $indicacion .= " {$frecuencia}";

            if($this->IdViaAdministracion){
                $indicacion .= ", vía {$this->Via->Descripcion}";
            }

            if($this->DuracionTratamiento){
                $indicacion .= " por {$this->DuracionTratamiento}";
            }
        }

        return $indicacion;
    }

    public function getIndicacionEvoAttribute()
    {
        $indicacion = null;
        $receta = $this->Receta;
        if($receta->TipoProducto == 0){
            $item = $this->Item;
            if (!$receta->RecetaInterna) {
                $frecuencia = $this->observaciones;
                $indicacion = $item->Nombre;
                $indicacion .= " en dosis de {$this->DosisUnitaria} {$this->UnidadMedida}";
                $indicacion .= " {$frecuencia}";

                if($this->IdViaAdministracion){
                    $indicacion .= ", vía {$this->Via->Descripcion}";
                }

                if($this->DuracionTratamiento){
                    $indicacion .= " por {$this->DuracionTratamiento}";
                }
            }else {
                $indicacion = $item->Nombre.': ';
            }
        }

        return $indicacion;
    }
}
