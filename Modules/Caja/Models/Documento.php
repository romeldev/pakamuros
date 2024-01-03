<?php

namespace Modules\Caja\Models;

use App\Models\ModelSIGH;
use App\Traits\HasCompositePrimaryKey;
use Illuminate\Support\Facades\DB;

class Documento extends ModelSIGH
{
    use HasCompositePrimaryKey;

    protected $connection   = "sqlsrv_sigh";
    protected $table        = "CajaNroDocumento";
    public $incrementing    = false;
    protected $primaryKey   = ['IdCaja', 'IdTipoComprobante'];


    protected $casts = [
        'IdCaja' => 'integer',
        'IdTipoComprobante' => 'integer',
        'NroSerie' => 'string',
        'NroDocumento' => 'integer',
    ];

    public function scopeDisplaySeries($query)
    {
        return $query->select('NroSerie')->groupBy('NroSerie')
            ->orderBy('NroSerie', 'asc')
            ->pluck('NroSerie');
    }

    public function scopeWhereCaja($query, $idCaja): \Illuminate\Database\Eloquent\Builder
    {
        return $query->where('IdCaja', $idCaja);
    }

    public function scopeWhereTipo($query, $idTipoComprobante): \Illuminate\Database\Eloquent\Builder
    {
        return $query->where('IdTipoComprobante', $idTipoComprobante);
    }

    public function getNroDocumentoFmtAttribute()
    {
        return cajaDocNumeroFormat($this->NroDocumento);
    }

    public function getNroDocumentoInicialAttribute($value)
    {
        return trim($value);
    }

    public function getNroDocumentoFinalAttribute($value)
    {
        return trim($value);
    }

    public function caja()
    {
        return $this->belongsTo(Caja::class, 'IdCaja');
    }

    public function tipoComprobante()
    {
        return $this->belongsTo(TipoComprobante::class, 'IdTipoComprobante');
    }


    public function actualizarNroDocumento(int $nroDoc)
    {
        $this->NroDocumento = cajaDocNumeroFormat($nroDoc);
        $this->save();
    }

    public function incrementarNroDocumento()
    {
        $nroDoc = $this->NroDocumento + 1;
        $this->NroDocumento = cajaDocNumeroFormat($nroDoc);
        $this->save();
    }

    //unused for can't implement lockForUpdate() in sqlsrv
    public static function incrementCorrelativo($idCaja, $idTipoComprobante, $nroSerie, $numero)
    {
        DB::connection('sigh')->table('CajaNroDocumento')
            ->where('IdCaja', '=', $idCaja)
            ->where('IdTipoComprobante', '=', $idTipoComprobante)
            ->where('NroSerie', '=', $nroSerie)
            ->update(['NroDocumento' => $numero]);
    }
}
