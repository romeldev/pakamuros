<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Emergencia\RelacionAgresorVictima;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use App\SIGH\Models\Maestra\RecetaEstadoDetalle;
use Awobaz\Compoships\Compoships;
use Modules\CentroQuirurgico\Models\Programacion;

class RecetaGeneral extends ModelBase {

    use Compoships;

    protected $table = 'cqx_RecetasGeneral';

    protected $primaryKey = 'IdRecetaGeneral';
    public $timestamps = false;

   
    protected $fillable = [
           
        'IdAtencion',       
        'FechaRegistro',
        
        
    ];

    protected $casts = [
        'IdRecetaGeneral' => 'integer',
        'IdAtencion' => 'integer',
       
        
    ];
    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdCuentaAtencion')->withDefault();
    }
        public function cabecerasReceta()
    {
        return $this->hasMany(RecetaCabeceraUltima::class, 'IdRecetaGeneral', 'IdRecetaGeneral');
    }
    public function programacion()
    {
        return $this->belongsTo(Programacion::class, 'IdProgramacion', 'IdProgramacion');
    }
    // public function detalles()
    // {
    //     return $this->hasMany(RecetaDetalleUltima::class, 'IdRecetaGeneral', 'IdRecetaGeneral');
    // }



   
}
