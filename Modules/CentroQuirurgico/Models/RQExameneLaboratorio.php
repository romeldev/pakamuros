<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class RQExameneLaboratorio extends ModelBase
{
    protected $table = 'CqxRQExamenesLaboratorio';
    public $primaryKey = 'IdExamenLab';

    protected $fillable = [
        'Hemoglobina',
        'Hematocrito',
        'Plaquetas',
        'GrupoSanguineo',
        'FactorRH',
        'TiempoProtrombina',
        'TiempoTromboplastina',
        'INR',
        'Glucosa',
        'Urea',
        'Creatinina',
        'Sodio',
        'Potasio',
        'Cloro',
        'VIH',
        'HepatitisB',
        'Sifilis',
        'Otros'
    ];

    protected $casts = [
        'Hemoglobina' => 'object',
        'Hematocrito' => 'object',
        'Plaquetas' => 'object',
        'GrupoSanguineo' => 'object',
        'FactorRH' => 'object',
        'TiempoProtrombina' => 'object',
        'TiempoTromboplastina' => 'object',
        'INR' => 'object',
        'Glucosa' => 'object',
        'Urea' => 'object',
        'Creatinina' => 'object',
        'Sodio' => 'object',
        'Potasio' => 'object',
        'Cloro' => 'object',
        'VIH' => 'object',
        'HepatitisB' => 'object',
        'Sifilis' => 'object',
        'Otros' => 'object'
    ];

    public function setHemoglobinaAttribute($value)
    {
        $this->attributes['Hemoglobina'] = is_null($value) ? null : json_encode($value);
    }

    public function setHematocritoAttribute($value)
    {
        $this->attributes['Hematocrito'] = is_null($value) ? null : json_encode($value);
    }

    public function setPlaquetasAttribute($value)
    {
        $this->attributes['Plaquetas'] = is_null($value) ? null : json_encode($value);
    }

    public function setGrupoSanguineoAttribute($value)
    {
        $this->attributes['GrupoSanguineo'] = is_null($value) ? null : json_encode($value);
    }

    public function setFactorRHAttribute($value)
    {
        $this->attributes['FactorRH'] = is_null($value) ? null : json_encode($value);
    }

    public function setTiempoProtrombinaAttribute($value)
    {
        $this->attributes['TiempoProtrombina'] = is_null($value) ? null : json_encode($value);
    }

    public function setTiempoTromboplastinaAttribute($value)
    {
        $this->attributes['TiempoTromboplastina'] = is_null($value) ? null : json_encode($value);
    }

    public function setINRAttribute($value)
    {
        $this->attributes['INR'] = is_null($value) ? null : json_encode($value);
    }

    public function setGlucosaAttribute($value)
    {
        $this->attributes['Glucosa'] = is_null($value) ? null : json_encode($value);
    }

    public function setUreaAttribute($value)
    {
        $this->attributes['Urea'] = is_null($value) ? null : json_encode($value);
    }

    public function setCreatininaAttribute($value)
    {
        $this->attributes['Creatinina'] = is_null($value) ? null : json_encode($value);
    }

    public function setSodioAttribute($value)
    {
        $this->attributes['Sodio'] = is_null($value) ? null : json_encode($value);
    }

    public function setPotasioAttribute($value)
    {
        $this->attributes['Potasio'] = is_null($value) ? null : json_encode($value);
    }

    public function setCloroAttribute($value)
    {
        $this->attributes['Cloro'] = is_null($value) ? null : json_encode($value);
    }

    public function setVIHAttribute($value)
    {
        $this->attributes['VIH'] = is_null($value) ? null : json_encode($value);
    }

    public function setHepatitisBAttribute($value)
    {
        $this->attributes['HepatitisB'] = is_null($value) ? null : json_encode($value);
    }

    public function setSifilisAttribute($value)
    {
        $this->attributes['Sifilis'] = is_null($value) ? null : json_encode($value);
    }

    public function setOtrosAttribute($value)
    {
        $this->attributes['Otros'] = is_null($value) ? null : json_encode($value);
    }
}
