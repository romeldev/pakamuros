<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;
use Awobaz\Compoships\Compoships;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\RecetaEstadoDetalle;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use Modules\CentroQuirurgico\Models\Programacion;
use App\SIGH\Models\Emergencia\RelacionAgresorVictima;
use Modules\CentroQuirurgico\Models\RecetaDetalleUltima;
use Modules\CentroQuirurgico\Models\RecetaCabeceraUltima;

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
