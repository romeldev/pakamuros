<?php

namespace App\SIGH\Models\Facturacion;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Servicio;
use Modules\Common\Models\Ups;
use Modules\Facturacion\Models\PuntoCargaHL7Type;
use Modules\Programacion\Models\Consultorio;

class PuntoCarga extends ModelSIGH {

    protected $table = 'FactPuntosCarga';

    protected $primaryKey = 'IdPuntoCarga';
    public $incrementing = false;

    const CONSUMO_EN_SERVICIO = 1;
    const ADMISION_CE = 6;
    const ADMISION_EMER = 10;
    const SERVICIOS_HOSP_EMER = 8;

    protected $fillable = [
        'IdPuntoCarga',
        'Descripcion',
        'TipoPunto',
        'IdUPS',
        'idServicio',
        'GeneraOrdenMedica', // (new)
        'HL7DefaultType', // (new)
    ];

    protected $casts = [
        'IdPuntoCarga' => 'integer',
        'IdUPS' => 'integer',
        'idServicio' => 'integer',
        'GeneraOrdenMedica' => 'boolean',
    ];

    public $appends = [
        'Descripcion'
    ];

    const FARMACIA = 5;

    public static function puntosRecetasProcedimientos(): array
    {
        return [
            'rayos' => 21,
            'ecografiaO' => 23,
            'ecografiaG' => 20,
            'tomografia' => 22,
            // 'anatomia' => 3,
            'patologia' => 2,
            'banco' => 11,
            'procedimiento' => 2040,
        ];
    }

   public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdPuntoCarga,
                'text'  => $item->Descripcion
            ];
        });
    }

    public function scopeRecetasProcedimientos($query)
    {
        return $query->whereIn('IdPuntoCarga', array_values(self::puntosRecetasProcedimientos()) );
    }

    //------------------------------------------------------------------------------------ SIN USO POR AHORA
    public static function puntoCargaDisp(): array
    {
        return [
            'Patologia Clinica' => 2,
            'Anatomia Patologica' => 3,
            'Farmacia' => 5,
            'Banco de Sangre' => 11,
            'Ecografia General' => 20,
            'Rayos X' => 21,
            'Tomografia' => 22,
            'Ecografia Obestetrica' => 23,
            'Procedimientos' => 2040,
        ];
    }

    public function scopePuntosCargaDisp($query)
    {
        return $query->whereIn('IdPuntoCarga', array_values(self::puntoCargaDisp()) );
    }
    //------------------------------------------------------------------------------------

    public function servicio()
                                             // de esta tabla -- de la otra tabla
    {
        return $this->belongsTo(Servicio::class, 'idServicio', 'IdServicio');
    }
    public function servicioP(){
        return $this->belongsTo(Consultorio::class, 'idServicio','IdServicio')->withDefault();
    }
    public function ups(){
        return $this->belongsTo(Ups::class, 'IdUPS','IdUps');
    }

    public function catalogoPaquetes()
    {
        return $this->hasMany(CatalogoPaquete::class, 'IdPuntoCarga', 'IdPuntoCarga');
    }

    public function hl7Types(){
        return $this->hasMany(PuntoCargaHL7Type::class, 'IdPuntoCarga', 'IdPuntoCarga');
    }

    public function catalogoSrv(){
        return $this->belongsToMany(
            \App\SIGH\Models\Facturacion\CatalogoServicio::class,
            'Fact\App\SIGH\Models\Facturacion\sPtos',
            'IdProducto', 'IdPuntoCarga',
            'idProducto', 'idPuntoCarga',
        );
    }

    public function getDescripcionAttribute()
    {
        return trim($this->attributes['Descripcion']);
    }
    public function getDescripcionPuntoAttribute()
    {
        return 'Descripcion';
    }
    public function saveData($request){
        $this->GeneraOrdenMedica = $request->GeneraOrdenMedica?? false;
        $this->IdPuntoCarga = $request->IdPuntoCarga;
        $this->Descripcion=$request->Descripcion;
        $this->TipoPunto=$request->TipoPunto;
        $this->IdUPS=$request->IdUPS;
        $this->idServicio = $request->idServicio;
        $this->save();
        return $this;
    }
}
