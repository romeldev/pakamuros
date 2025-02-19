<?php

namespace Modules\Caja\Models;

use App\Classes\MPDFClass;
use App\Models\Facturacion\HGJFacturacionElectronicaControl;
use App\Models\Farmacia\FarmAlmacen;
use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\OrdenServicioPago;
use App\SIGH\Models\Facturacion\ServicioPago;
use App\Models\Paciente;
use App\User;
use Illuminate\Support\Facades\DB;
use Modules\Caja\Http\Resources\ComprobanteDocResource;
use Modules\Common\Models\Parametro;
use Modules\Farmacia\Models\FarmPreVenta;

class CajaComprobantePago extends ModelSIGH
{
    protected $table        = "CajaComprobantesPago";
    protected $primaryKey   = "IdComprobantePago";
    protected $dates        = ["FechaCobranza", "fechaEmision"];

    protected $fillable     = [
        "IdComprobantePago",
        "NroSerie",
        "NroDocumento",
        "RazonSocial",
        "RUC",
        "SubTotal",
        "IGV",
        "Total",
        "FechaCobranza",
        "TipoCambio",
        "Observaciones",
        "IdTipoComprobante",
        "IdCuentaAtencion",
        "IdEstadoComprobante",
        "IdGestionCaja",
        "IdTipoPago",
        "IdTipoOrden",
        "Dctos",
        "IdPaciente",
        "IdCajero",
        "idTurno",
        "idCaja",
        "idFormaPago",
        "idFarmacia",
        "Exoneraciones",
        "Adelantos",
        "idTipoFinanciamiento",
        'fact_doc_id',
        'idsis',
        "IdPreventa",
        "IdOrdenPago",
        "IdReceta",
        /*"fechaEmision",
        "DNI",
        "TieneCredito"*/
    ];

    protected $casts = [
        'IdComprobantePago'     => 'integer',
        'SubTotal'              => 'float',
        'IGV'                   => 'float',
        'Total'                 => 'float',
        'TipoCambio'            => 'float',
        'IdTipoComprobante'     => 'integer',
        'IdCuentaAtencion'      => 'integer',
        'IdEstadoComprobante'   => 'integer',
        'IdGestionCaja'         => 'integer',
        'IdTipoPago'            => 'integer',
        'IdTipoOrden'           => 'integer',
        'Dctos'                 => 'float',
        'IdPaciente'            => 'integer',
        'IdCajero'              => 'integer',
        'idTurno'               => 'integer',
        'idCaja'                => 'integer',
        'idFormaPago'           => 'integer',
        'idFarmacia'            => 'integer',
        'Exoneraciones'         => 'float',
        'Adelantos'             => 'float',
        'idTipoFinanciamiento'  => 'integer',
        'fechaEmision'          => 'date',
        'TieneCredito'          => 'boolean',
        'IdReceta'              => 'integer',
    ];

    public function scopeWhereSerie($query, $serie)
    {
        return $query->where('NroSerie', $serie);
    }

    public function scopeWhereSeries($query, array $series)
    {
        return $query->whereIn('NroSerie', $series);
    }

    public function scopeWhereNroDocumento($query, int $numero)
    {
        return $query->where(DB::raw("TRY_CAST(NroDocumento AS bigint)"), $numero);
    }

    public function scopeWhereSerieCorrelativo($query, $documento)
    {
        $parts = explode('-', $documento, 2);
        if (count($parts) != 2) throw new \Exception('Formato de N° Boleta no válido');
        $serie = $parts[0];
        $correlativo = $parts[1];
        return $query->WhereSerie($serie)->WhereNroDocumento($correlativo);
    }

    public static function detalleComprobante($serie, $correlativo)
    {
        return DB::connection("sqlsrv_sigh")->select("exec CajaComprobantePagoServiciosPorNroSerieNroDocumentoConexion @NroSerie = '$serie', @NroDocumento='$correlativo';");
    }
    public static function detalleComprobanteFarmacia($serie, $correlativo)
    {
        return DB::connection("sqlsrv_sigh")->select("exec CajaComprobantePagoProductosPorNroSerieNroDocumento @NroSerie = '$serie', @NroDocumento='$correlativo';");
    }

    public function getTipoOrigenAttribute()
    {
        return $this->EsFArmacia ? 'FARMACIA' : 'SERVICIO';
    }

    public function getEsValidoAttribute()
    {
        return $this->IdEstadoComprobante == 4;
    }

    public function getEsFArmaciaAttribute()
    {
        return $this->idFarmacia ? true : false;
    }

    public function setNroDocumentoAttribute($value)
    {
        $this->attributes['NroDocumento'] = str_pad($value, 6, '0', STR_PAD_LEFT);
    }

    public function getTipDocAttribute($value)
    {
        return optional($this->factIdenDoc)->name ?? (strlen(trim($value)) == 11 ? 'RUC' : 'DNI');
    }

    public function getNumDocRawAttribute($value)
    {
        return $this->attributes["RUC"];
    }

    public function getComprobanteFMTAttribute($value)
    {
        return $this->NroSerie . '-' . cajaDocNumeroFormat($this->NroDocumento);
    }

    public function getRazonSocialFinalAttribute($value)
    {
        return $this->datoAdicional->razon_social_receptor ?? $this->attributes["RazonSocial"];
    }

    public function getRUCAttribute($value)
    {
        return strlen(trim($value)) == 11 ? trim($value) : null;
    }

    public function getDNIAttribute()
    {
        $value = $this->attributes["RUC"];
        return strlen(trim($value)) == 8 ? trim($value) : null;
    }

    public function getfechaEmisionAttribute($value)
    {
        return $this->FechaCobranza;
    }

    public function getNotaCreditoResponseAttribute()
    {

        $factControl = $this->facturacionElectronicaAnulada;
        if ($factControl && $factControl->respuesta && $factControl->respuesta->success) {
            return $factControl->respuesta;
        }
        return null;
    }

    public function getUrlEmisionFactControlAttribute()
    {
        $url = Parametro::findKey('FACTURACION.URL');
        $factControl = $this->facturacionElectronicaEmitida;
        if ($factControl && $factControl->respuesta && $factControl->respuesta->success) {
            return $url . "print/document/{$factControl->respuesta->data->external_id}";
        }

        return null;
    }

    public function getUrlAnulacionFactControlAttribute()
    {
        $resp = $this->notaCreditoResponse;
        if (!$resp) return null;
        $url = $resp->url;
        return $url . "print/document/{$resp->data->external_id}";
    }

    public function getNumeroNotaCreditoAttribute()
    {
        $resp = $this->notaCreditoResponse;
        if(!$resp) return null;
        return $resp->data->number;
    }

    public function getFileNameNotaCreditoAttribute()
    {
        $resp = $this->notaCreditoResponse;
        if (!$resp) return null;
        return $resp->data->filename;
    }

    public function getTipoComprobanteTextAttribute()
    {
        //uppercase
        $tipo = trim(strtoupper($this->tipoComprobante->Descripcion));
        if (str_contains($tipo, "TICKET")) {
            $tipo = "BOLETA ELECTRONICA";
        } else {
            $tipo .= " ELECTRONICA";
        }
        return $tipo;
    }

    public function facturacionElectronicaEmitida()
    {
        return $this->hasOne(HGJFacturacionElectronicaControl::class, 'IdComprobantePago', 'IdComprobantePago')->where('tipo_operacion', 1);
    }

    public function facturacionElectronicaAnulada()
    {
        return $this->hasOne(HGJFacturacionElectronicaControl::class, 'IdComprobantePago', 'IdComprobantePago')->where('tipo_operacion', 2);
    }

    public function facturacionElectronica()
    {
        return $this->hasOne(HGJFacturacionElectronicaControl::class, 'IdComprobantePago', 'IdComprobantePago');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente');
    }

    public function farmacia()
    {
        return $this->belongsTo(FarmAlmacen::class, 'idFarmacia', 'idAlmacen');
    }

    public function tipoOrden()
    {
        return $this->belongsTo(CajaTipoOrden::class, 'IdTipoOrden', 'IdTipoOrden');
    }

    public function turno()
    {
        return $this->belongsTo(CajaTurno::class, 'idTurno', 'IdTurno');
    }

    public function caja()
    {
        return $this->belongsTo(Caja::class, 'idCaja', 'IdCaja');
    }

    public function cajero()
    {
        return $this->belongsTo(User::class, 'IdCajero', 'IdEmpleado');
    }

    public function formaPago()
    {
        return $this->belongsTo(TipoFinanciamiento::class, 'idFormaPago', 'IdTipoFinanciamiento');
    }

    public function estadoComprobante()
    {
        return $this->belongsTo(CajaEstadoComprobante::class, 'IdEstadoComprobante', 'IdEstadoComprobante')->withDefault();
    }

    public function estado()
    {
        return $this->belongsTo(CajaEstadoComprobante::class, 'IdEstadoComprobante', 'IdEstadoComprobante')->withDefault();
    }

    public function tipoComprobante()
    {
        return $this->belongsTo(TipoComprobante::class, 'IdTipoComprobante', 'IdTipoComprobante');
    }

    public function ordenServicioPago()
    {
        return $this->hasOne(OrdenServicioPago::class, 'idComprobantePago', 'IdComprobantePago');
    }

    public function detallesSrv(){
        return $this->hasManyThrough(ServicioPago::class, OrdenServicioPago::class, 'idComprobantePago', 'idOrdenPago', 'IdComprobantePago', 'idOrdenPago');
    }

    public function ordenBien(){
        return $this->hasOne(FactOrdenBien::class, 'idComprobantePago', 'IdComprobantePago');
    }

    public function detallesFarm()
    {
        return $this->hasManyThrough(FactBienPago::class, FactOrdenBien::class, 'idComprobantePago', 'IdOrden', 'IdComprobantePago', 'IdOrden');
    }

    public function factIdenDoc()
    {
        return $this->belongsTo(FactIdenDoc::class, 'fact_doc_id');
    }

    public function datoAdicional()
    {
        return $this->hasOne(ComprobanteDatoAdicional::class, 'IdComprobantePago', 'IdComprobantePago');
    }

    public function farmPreventa()
    {
        return $this->belongsTo(FarmPreVenta::class, 'IdPreventa', 'IdPreventa');
    }

    public function devoluciones()
    {
        return $this->hasMany(CajaDevoluciones::class, 'idComprobantePago', 'IdComprobantePago');
    }

    public function devolucion(){
        return $this->hasOne(CajaDevoluciones::class, 'idComprobantePago', 'IdComprobantePago')->withDefault();
    }

    public function ordenSrvPago(){
        return $this->belongsTo(FactOrdenServicioPago::class,'IdOrdenPago', 'idOrdenPago')->withDefault();
    }

    public function detallesPago(){
        return $this->hasMany(ComprobanteDetalle::class, 'IdComprobantePago', 'IdComprobantePago');
    }

    public function detallesView(){
        return $this->hasMany(ComprobanteDetalleView::class, 'IdComprobantePago', 'IdComprobantePago');
    }

    public function gestion(){
        return $this->belongsTo(CajaGestion::class, 'IdGestionCaja', 'IdGestionCaja');
    }

    public function getTicket($format = 80, $height = null)
    {
        /*boost the memory limit if it's low */
        ini_set('memory_limit', '256M');
        $data['document'] = $this;
        $html = view("caja::pdf.ticket", $data)->render();
        ini_set('pcre.backtrack_limit', strlen($html) + 1000);
        return MPDFClass::makeTicket($html, $format) ;
    }

    public function detallesPorServicios()
    {
        return DB::connection("sqlsrv_sigh")->select("exec CajaComprobantePagoServiciosPorNroSerieNroDocumentoConexion @NroSerie = '$this->NroSerie', @NroDocumento='$this->NroDocumento';");
    }
    public function detallesPorProductos()
    {
        return DB::connection("sqlsrv_sigh")->select("exec CajaComprobantePagoProductosPorNroSerieNroDocumento @NroSerie = '$this->NroSerie', @NroDocumento='$this->NroDocumento';");
    }

    public function getDetallesAttribute()
    {
        if ($this->EsFArmacia) {
            return collect($this->detallesPorProductos());
        }else{
            return collect($this->detallesPorServicios());
        }
    }

    public function getQRInformation()
    {
        $paciente = needle($this->paciente);
        $qr = [
            'serie' => $this->NroSerie,
            'numero' =>  trim($this->NroDocumento),
            'fecha' => $this->FechaEmision->format('d-m-Y'),
            'hora' => $this->FechaEmision->format('H:i'),
            'monto' => sunatMoney($this->Total),
            'tipo' => trim($this->tipoComprobante->Descripcion),
            'razonSocial' => isset($this->paciente) ? $paciente->FullName : $this->RazonSocial,
            'dni' => isset($this->paciente) ? $paciente->NroDocumento : $this->attributes["RUC"],
        ];
        return implode('|', $qr);
    }

    public function toResource()
    {
        return (new ComprobanteDocResource($this))->toArray(null);
    }
}
