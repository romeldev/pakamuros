<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\Models\Paciente;
use App\Traits\HasCompositePrimaryKey;
use Awobaz\Compoships\Compoships;

class FarmMovimientoNotaIngreso extends ModelSIGH
{
    use Compoships, HasCompositePrimaryKey;
    protected $table        = "farmMovimientoNotaIngreso";
    protected $primaryKey   = ["MovNumero", "MovTipo"];
    public $incrementing    = false;

    protected $fillable = [
        'MovNumero',
        'MovTipo',
        'DocumentoFechaRecepcion',
        'OrigenIdTipo',
        'OrigenNumero',
        'OrigenFecha',
        'idProveedor',
        'idTipoCompra',
        'idTipoProceso',
        'NumeroProceso',
        'idPaciente',
        'idCuentaAtencion',
        'idFuenteFinanciamiento',
        'idComprobantePago',
        'FechaModificacion',
        'idUsuarioModifica'
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class,'idPaciente','IdPaciente');
    }

    public function tipoCompra()
    {
        return $this->belongsTo(FarmTipoCompra::class,'idTipoCompra','idTipoCompra');
    }

    public function tipoProceso(){
        return $this->belongsTo(TipoProceso::class,'idTipoProceso','idTipoProceso');
    }

    public function movimiento()
    {
        return $this->belongsTo(FarmMovimiento::class,['MovNumero','MovTipo'],['MovNumero','MovTipo']);
    }
}
