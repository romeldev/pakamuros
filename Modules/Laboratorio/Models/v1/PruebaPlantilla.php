<?php

namespace Modules\Laboratorio\Models\v1;

use App\Models\Auditoria;
use App\Models\ModelBase;

class PruebaPlantilla extends  ModelBase
{

    protected $table = 'LabPruebaPlantillas';
    protected $primaryKey = 'IdPruebaPlantilla';

    protected $fillable = [
        'Descripcion',
        'Orden',
        'Medida',
        'TieneValorReferencial',
        'EsPlantilla',
        'TipoValorReferencial',
        'MinimoValorReferencial',
        'MaximoValorReferencial',
        'Metodo',
        'Estado',
        'TipoCampo',
        'DatosCombo',
        'TieneValRefDet',
        'ValRefDet',
        'Adicional',
        'ClaveInterfazado',
        'CodigoInterno',
        // 'IdPruebaMigrada', --solo en la migración
    ];

    protected $casts = [
        'DatosCombo' => 'array',
        'TieneValorReferencial' => 'boolean',
        'EsPlantilla' => 'boolean',
        'MinimoValorReferencial' => 'double',
        'MaximoValorReferencial' => 'double',
        'TieneValRefDet' => 'boolean',
        'Estado' => 'boolean',
        'ValRefDet' => 'array',
    ];

    public function scopeHaveExamenPlantilla($query)
    {
        return $query->whereHas('examenesPlantillas', function ($query) {
            $query->where('Estado', 'Activo');
        });
    }

    public function scopeWhereDescripcion($query, $description)
    {
        return $query->whereRaw("Descripcion COLLATE Latin1_General_CI_AI LIKE ?", ["$description"]);
    }

    public function examenesPlantillas()
    {
        return $this->belongsToMany(ExamenPlantilla::class, 'LabExamenPlantillaPruebaPlantilla', 'IdPruebaPlantilla', 'IdExamenPlantilla');
    }

    public function pruebas()
    {
        return $this->hasMany(Prueba::class, 'clave_p', 'IdPrueba');
    }

    public function scopeDisplaySelect()
    {
        return $this->orderBy('Descripcion')->get()->map(function ($item) {
            return [
                'value' => $item->IdPruebaPlantilla,
                'text' => $item->Descripcion,
                'disabled' => !$item->Estado,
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
        $this->TipoValorReferencial = $data['TipoValorReferencial'];
        $this->MinimoValorReferencial = $data['MinimoValorReferencial'];
        $this->MaximoValorReferencial = $data['MaximoValorReferencial'];
        $this->Metodo = $data['Metodo'];
        $this->TipoCampo = $data['TipoCampo'];
        $this->DatosCombo = $data['DatosCombo'];
        $this->TieneValRefDet = $data['TieneValRefDet'] ?? false;
        $this->ValRefDet = $data['ValRefDet'];
        $this->Estado = $data['Estado'];
        $this->ClaveInterfazado = $data['ClaveInterfazado'];
        $this->CodigoInterno = $data['CodigoInterno'];
        $action = 'Registrar';
        if ($this->IdPruebaPlantilla) {
            $action = 'Actualizar';
        }

        $this->save();
        Auditoria::Registrar(auth()->id(), 'Pruebas', $action, $this->IdPruebaPlantilla, 'Plantilla');
        return $this;
    }
}
