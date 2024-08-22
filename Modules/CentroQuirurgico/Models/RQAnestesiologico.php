<?php

namespace Modules\CentroQuirurgico\Models;

class RQAnestesiologico extends RQSeguimiento
{

    protected static function booted()
    {
        static::addGlobalScope('RQAnestesiologico', function ($query) {
            $query->where('IdTipo', 2);
        });
    }

    public function clinico(){
        return $this->hasOne(RQExamenClinico::class, 'IdSeguimiento', 'IdSeguimiento')->withDefault();
    }

    public function saveData($data)
    {
        parent::saveData($data);
        //clinico
        $this->Clinico->AperturaBucal = $data['Clinico']['AperturaBucal'];
        $this->Clinico->ProfusionMandibular = $data['Clinico']['ProfusionMandibular'];
        $this->Clinico->DistanciaTiromentoniana = $data['Clinico']['DistanciaTiromentoniana'];
        $this->Clinico->Retrognatia = $data['Clinico']['Retrognatia'];
        $this->Clinico->MovilidadCervical = $data['Clinico']['MovilidadCervical'];
        $this->Clinico->Mallampati = $data['Clinico']['Mallampati'];
        $this->Clinico->save();
    }
}
