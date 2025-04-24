<?php

namespace Modules\Facturacion\Models;

use App\Models\Farmacia\FarmTipoConcepto;
use App\Models\ModelSIGH;
use App\SIGH\Models\Common\TipoFinanciador;
use App\SIGH\Models\Maestra\AreaTramitaSeguro;
use Modules\His\Models\HisFinanciador;

class FuenteFinanciamiento extends ModelSIGH {

    protected $table = 'FuentesFinanciamiento';

    protected $primaryKey = 'IdFuenteFinanciamiento';

    const SIS = 3;
    const SOAT = 4;
    
    const UTILIZADOEN = [
        ['value'    => 1,   'text'=>'CONSULTORIO EXTERNOS'],
        ['value'    => 2,   'text'=> 'Hospitalización/Emergencia'],
        ['value'    => 3,   'text'=> 'Ambos'],
    ];

    protected $fillable = [
        'IdFuenteFinanciamiento',
        'Descripcion',
        'IdTipoFinanciamiento',
        'idTipoConceptoFarmacia',
        'UtilizadoEn',
        'CodigoFuenteFinanciamientoSEM',
        'idAreaTramitaSeguros',
        'EsUsadoEnCaja',
        'CodigoHIS',
        'idTipoFinanciador',
        'codigo',
        'esActivo',
    ];

    protected $casts = [
        'IdFuenteFinanciamiento' => 'integer',
        'IdTipoFinanciamiento' => 'integer',
        'idTipoConceptoFarmacia' => 'integer',
        'UtilizadoEn' => 'integer',
        'idAreaTramitaSeguros' => 'integer',
        'EsUsadoEnCaja' => 'integer',
        'idTipoFinanciador' => 'integer',
        'esActivo' => 'boolean',
        'CodigoHIS' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdFuenteFinanciamiento,
                'text'  => $item->Descripcion,
                'tarifas' => $item->tarifas->map(function($tarifa) {
                    return [
                        'value' => $tarifa->idTipoFinanciamiento,
                        'text' => $tarifa->tipoFinanciamiento->Descripcion,
                    ];
                }),
            ];
        });
    }

    public function scopeDisplaySelectEstadoCuenta($builder) //all
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdFuenteFinanciamiento,
                'text'  => $item->Descripcion,
                'tarifas' => $item->tarifasFinanciaminetoActivo->map(function($tarifa) {
                    return [
                        'value' => $tarifa->idTipoFinanciamiento,
                        'text' => $tarifa->tipoFinanciamiento->Descripcion,
                    ];
                }),
            ];
        });
    }

    public function tipoFinanciamiento()
    {
        return $this->belongsTo(TipoFinanciamiento::class, 'IdTipoFinanciamiento', 'IdTipoFinanciamiento');
    }

    public function tarifas()
    {
        return $this->hasMany(Tarifa::class, 'idFuenteFinanciamiento', 'IdFuenteFinanciamiento');
    }

    public function tarifasFinanciaminetoActivo() // all
    {
        return $this->hasMany(Tarifa::class, 'idFuenteFinanciamiento', 'IdFuenteFinanciamiento')
                    ->whereHas('fuenteFinanciamiento', function ($query) {
                        $query->where('esActivo', 1);
                    });
    }

    public function tipoFinanciador(){
        return $this->belongsTo(TipoFinanciador::class, 'idTipoFinanciador','idTipoFinanciador');
    }

    public function tipoConceptoFarmacia(){
        return $this->belongsTo(FarmTipoConcepto::class, 'idTipoConceptoFarmacia', 'idTipoConcepto');
    }

    public function areaTramitaSeguros(){
        return $this->belongsTo(AreaTramitaSeguro::class, 'idAreaTramitaSeguros', 'idAreaTramitaSeguros'); //todas
    }
    public function tarifario(){
        return $this->hasMany(Tarifa::class, 'idFuenteFinanciamiento', 'IdFuenteFinanciamiento');
    }

    public function fiananciadorHis()
    {
        return $this->belongsTo(HisFinanciador::class, 'CodigoHIS', 'IdCodigoFinancHis');
    }

    public function saveData($request)
    {   
        
        $this->IdFuenteFinanciamiento       = $request->IdFuenteFinanciamiento;
        $this->Descripcion                  = $request->Descripcion;
        $this->IdTipoFinanciamiento         = $request->IdTipoFinanciamiento;
        $this->idTipoConceptoFarmacia       = $request->idTipoConceptoFarmacia;
        $this->UtilizadoEn                  = $request->UtilizadoEn;
        $this->CodigoFuenteFinanciamientoSEM= $request->CodigoFuenteFinanciamientoSEM;
        $this->idAreaTramitaSeguros         = $request->idAreaTramitaSeguros;
        $this->EsUsadoEnCaja                = $request->EsUsadoEnCaja;
        $this->CodigoHIS                    = $request->CodigoHIS;
        $this->idTipoFinanciador            = $request->idTipoFinanciador;
        $this->codigo                       = $request->codigo;
        $this->esActivo                     = $request->esActivo ?? true;
        $this->save();

        return $this;
    }
}
