<?php

namespace Modules\Laboratorio\Models\old;

use App\Models\Auditoria;
use Modules\Laboratorio\Models\v1\ExamenPlantilla;
use Modules\Laboratorio\Models\v1\ExamenPlantillaPrueba;
use Modules\Laboratorio\Models\v1\Prueba;

class PruebaPlantillaDeprecated extends Prueba
{
    protected static function booted()
    {
        static::addGlobalScope('LabPruebaPlantilla', function ($query) {
            $query->where('EsPlantilla', 1);
        });
    }

    public function scopeHaveExamenPlantilla($query)
    {
        return $query->whereHas('examenesPlantillas', function ($query) {
            $query->where('Estado', 'Activo');
        });
    }

    public function examenesPlantillas(){
        return $this->hasManyThrough(ExamenPlantilla::class, ExamenPlantillaPrueba::class, 'IdPrueba', 'IdExamenPlantilla', 'IdPrueba', 'IdExamenPlantilla');
    }

    public function pruebas()
    {
        return $this->hasMany(Prueba::class, 'clave_p', 'IdPrueba');
    }

    public function scopeDisplaySelect()
    {
        return $this->get()->map(function ($item) {
            return [
                'value' => $item->IdPrueba,
                'text' => $item->Descripcion
            ];
        });
    }

    public function setDatosComboAttribute($value)
    {
        //check if the value is already an array
        if (is_array($value)) {
            $this->attributes['DatosCombo'] = json_encode($value);
            return;
        } else {
            //check if the value is a json string
            if (is_string($value)) {
                $items = explode(',', $value);
                $items = array_map('trim', $items);
                $this->attributes['DatosCombo'] = json_encode($items);
                return;
            }
        }
    }

    public function getTipoCampoTextAttribute()
    {
        switch ($this->TipoCampo) {
            case 'combo':
                return 'Opciones';
            case 'string':
                return 'Texto Corto';
            case 'text':
                return 'Texto Largo';
            case 'number':
                return 'Número';
            default:
                return 'Desconocido';
        };
    }

    public function saveData($data)
    {
        $this->Descripcion = $data['Descripcion'];
        $this->Orden = $data['Orden'];
        $this->Medida = $data['Medida'];
        $this->TieneValorReferencial = $data['TieneValorReferencial'];
        $this->EsPlantilla = true;
        $this->TipoValorReferencial = $data['TipoValorReferencial'];
        $this->MinimoValorReferencial = $data['MinimoValorReferencial'];
        $this->MaximoValorReferencial = $data['MaximoValorReferencial'];
        $this->Metodo = $data['Metodo'];
        $this->TipoCampo = $data['TipoCampo'];
        $this->DatosCombo = $data['DatosCombo'];
        $this->clave_p = $data['ClaveP'];
        $this->tiene_val_ref_det = $data['TieneValRefDet'];
        $this->val_ref_det = $data['ValRefDet'];
        $this->ClaveInterfazado = $data['ClaveInterfazado'];
        $this->CodigoInterno = $data['CodigoInterno'];
        $action = 'Registrar';
        if ($this->IdPrueba) {
            $action = 'Actualizar';
        }

        $this->save();
        Auditoria::Registrar(auth()->id(), 'Pruebas', $action, $this->IdPrueba, 'Plantilla');
        return $this;
    }
}
