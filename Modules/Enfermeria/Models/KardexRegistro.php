<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\TipoFinanciamiento;
use App\SIGH\Models\Maestra\Edad;
use App\SIGH\Models\Maestra\FuenteFinanciamiento;

class KardexRegistro extends ModelBase {

    use \Awobaz\Compoships\Compoships;
    protected $table = 'EnfKardexRegistros';
    protected $primaryKey = 'IdRegistro';
    public $timestamps = false;

    protected $fillable = [
        'IdKardex',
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


    public function tipoFinanciamiento()
    {
        return $this->belongsTo(TipoFinanciamiento::class, 'IdTipoFinanciamiento')->withDefault();
    }

    public function fuenteFinanciamiento()
    {
        return $this->belongsTo(FuenteFinanciamiento::class, 'IdFuenteFinanciamiento')->withDefault();
    }

    public function tipoEdad()
    {
        return $this->belongsTo(Edad::class, 'IdTipoEdad')->withDefault();
    }

    public function gradoDependencia()
    {
        return $this->belongsTo(GradoDependencia::class, 'IdGradoDependencia')->withDefault();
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
        $this->save();
        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
    }
}

