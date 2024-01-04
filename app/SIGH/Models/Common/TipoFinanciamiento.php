<?php

namespace App\SIGH\Models\Common;

use App\Models\Farmacia\FarmTipoConcepto;
use App\Models\ModelSIGH;
use Modules\Almacen\Models\TipoConcepto;
use Modules\Caja\Models\TipoComprobante;

class TipoFinanciamiento extends ModelSIGH {

    protected $table = 'TiposFinanciamiento';

    protected $primaryKey = 'IdTipoFinanciamiento';

    CONST SIS = 2;
    CONST TIPOVENTA = [
        ['value' => "D", 'text'=>'Venta Directa (con IAFA)'],
        ['value' => "N", 'text'=>'Venta Directa (sin IAFA)'],
        ['value' => "P", 'text'=>'PreVenta']
    ];
    CONST GENERAPAGO = [
        ['value' => 0, 'text'=>'Ninguno'],
        ['value' => 1, 'text'=>'Trabaja sólo Particulares'],
        ['value' => 2, 'text'=>'Trabaja sólo Seguro SIS'],
        ['value' => 3, 'text'=>'Trabaja sólo Seguro SOAT'],
        ['value' => 4, 'text'=>'Trabaja sólo Seguros Convenios'],
    ];

    protected $fillable = [
        'IdTipoFinanciamiento',
        'Descripcion',
        'esOficina',
        'esSalida',
        'SeIngresPrecios',
        'EsFarmacia',
        'idCajaTiposComprobante',
        'tipoVenta',
        'SeImprimeComprobante',
        'esFuenteFinanciamiento',
        'GeneraPago',
        'idTipoConcepto',
        'PorcPrecio',

    ];

    protected $casts = [
        'IdTipoFinanciamiento'      => 'integer',
        'esOficina'                 => 'boolean',
        'esSalida'                  => 'boolean',
        'SeIngresPrecios'           => 'boolean',
        'EsFarmacia'                => 'boolean',
        'idCajaTiposComprobante'    => 'integer',
        'SeImprimeComprobante'      => 'boolean',
        'esFuenteFinanciamiento'    => 'boolean',
        'GeneraPago'                => 'integer',
        'idTipoConcepto'            => 'integer',
        'activo'                    => 'boolean',
    ];

    public function getGeneraReciboPagoAttribute()
    {
        return $this->GeneraPago==1;
    }

    public function tarifas()
    {
        return $this->hasMany(Tarifa::class, 'idTipoFinanciamiento', 'IdTipoFinanciamiento');
    }

    public function tipoConcepto(){
        return $this->belongsTo(FarmTipoConcepto::class,'idTipoConcepto','idTipoConcepto');
    }

    public function cajaTipoComprobante(){
        return $this->belongsTo(TipoComprobante::class, 'idCajaTiposComprobante','IdTipoComprobante');
    }

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoFinanciamiento,
                'text'  => $item->Descripcion
            ];
        });
    }

    public function saveData($request){                  
        $this->IdTipoFinanciamiento     = $request->IdTipoFinanciamiento;   
        $this->Descripcion              = $request->Descripcion;
        $this->esOficina                = $request->esOficina == null? false : true ;                     
        $this->esSalida                 = $request->esSalida == null? false : true;
        $this->SeIngresPrecios          = $request->SeIngresPrecios == null? false : true;
        $this->EsFarmacia               = $request->EsFarmacia == null? false : true;
        $this->idCajaTiposComprobante   = $request->idCajaTiposComprobante;
        $this->tipoVenta                = $request->tipoVenta ==null ? NULL: $request->tipoVenta;
        $this->SeImprimeComprobante     = $request->SeImprimeComprobante;
        $this->esFuenteFinanciamiento   = $request->esFuenteFinanciamiento == null? false : true;
        $this->GeneraPago               = $request->GeneraPago;
        $this->idTipoConcepto           = $request->idTipoConcepto;       
        $this->save();   
        return $this;
    } 
}
