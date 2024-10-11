<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Cama;

class KardexRegistro extends ModelBase {

    use \Awobaz\Compoships\Compoships;
    protected $table = 'EnfKardexRegistros';
    protected $primaryKey = 'IdRegistro';
    public $timestamps = false;

    protected $fillable = [
        'IdKardex',
        'Piso',
        'Edad',
        'IdTipoEdad',
        'Peso',
        'IdFuenteFinanciamiento',
        'IdTipoFinanciamiento',
        'CodigoAsegurado',
        'Diagnosticos',
        'IdGradoDependencia',
        'Dieta',
    ];

    protected $casts = [
        'IdKardex' => 'integer',
        'Edad' => 'integer',
        'IdTipoEdad' => 'integer',
        'IdFuenteFinanciamiento' => 'integer',
        'IdTipoFinanciamiento' => 'integer',
        'IdGradoDependencia' => 'integer',
    ];

    public function kardex()
    {
        return $this->belongsTo(Kardex::class, 'IdKardex')->withDefault();
    }

    public function cama()
    {
        return $this->belongsTo(Cama::class, 'IdCama')->withDefault();
    }

    public function saveData($data)
    {
        $this->IdKardex = $data['IdKardex'];
        $this->Edad = $data['Edad'];
        $this->IdTipoEdad = $data['IdTipoEdad'];
        $this->Peso = $data['Peso'];
        $this->IdFuenteFinanciamiento = $data['IdFuenteFinanciamiento'];
        $this->IdTipoFinanciamiento = $data['IdTipoFinanciamiento'];
        $this->CodigoAsegurado = $data['CodigoAsegurado'];
        $this->Diagnosticos = $data['Diagnosticos'] ?? null;
        $this->IdGradoDependencia = $data['IdGradoDependencia'] ?? null;
        $this->Dieta = $data['Dieta'] ?? null;
        $this->Piso = $data['Piso'] ?? null;
        $this->save();
        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
    }
}

