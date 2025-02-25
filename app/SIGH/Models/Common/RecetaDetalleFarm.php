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

    public function kardexRegistros()
    {
        return $this->hasMany(KardexRegistro::class,
            ['IdRecurso', 'IdItem'],
            ['idReceta', 'idItem'],
        )->where('TipoRecurso', 'RecetaDetalleFarm');
    }

    public function getIndicacionAttribute() // usa denominacion del producto
    {
        $indicacion = null;
        if($this->TipoProducto == 0){
            $item = $this->Item;
            $plural = $this->DosisUnitaria > 0 ? 'S' : 'S';
            $frecuencia = $this->observaciones;
            $indicacion = $item->Denominacion;
            $indicacion .= " en dosis de {$this->DosisUnitaria} {$this->UnidadMedida}{$plural}";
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

    public function getIndicacion2Attribute() // usa nombre del producto
    {
        $indicacion = null;
        if($this->TipoProducto == 0){
            $item = $this->Item;
            $plural = $this->DosisUnitaria > 0 ? 'S' : 'S';
            $frecuencia = $this->observaciones;
            // $indicacion = $item->Denominacion;
            $indicacion = trim($item->Nombre).', ';

            $indicacion .= " en dosis de {$this->DosisUnitaria} {$this->UnidadMedida}{$plural}";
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

    public function getIndicacionEvoAttribute() // para autocompletado inbdicaciones emergencia
    {
        $indicacion = null;
        $receta = $this->Receta;
        if($receta->TipoProducto == 0){
            $item = $this->Item;
            if ($receta->IdTipoRecetaAtencion <> Receta::RECETA_INTERNA) {
                $frecuencia = $this->observaciones;
                $plural = $this->DosisUnitaria > 0 ? 'S' : 'S';
                $indicacion = $item->Nombre;
                $indicacion .= " en dosis de {$this->DosisUnitaria} {$this->UnidadMedida}{$plural}";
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
