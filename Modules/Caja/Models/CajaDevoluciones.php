<?php

namespace Modules\Caja\Models;

use App\Models\Facturacion\HGJFacturacionElectronicaControl;
use App\Models\ModelSIGH;
use App\User;
use Modules\Common\Models\Parametro;

class CajaDevoluciones extends ModelSIGH
{
    protected $table        = "CajaDevoluciones";
    protected $primaryKey   = "idDevolucion";
    //protected $dates        = ["fechaDevolucion"];
    protected $fillable = [
        'idComprobantePago',
        'montoDevuelto',
        'montoTotal',
        'fechaDevolucion',
        'idUsuario',
        'motivo',
        'IdGestionCaja',
        'IdEstadoComprobante',
        'notaCreditoNumero',
        'external_id',
        'Serie',
        'Correlativo',
    ];

    protected $casts = [
        'idComprobantePago' => 'integer',
        'montoDevuelto' => 'float',
        'montoTotal' => 'float',
        'fechaDevolucion' => 'datetime',
        'idUsuario' => 'integer',
        'IdGestionCaja' => 'integer',
        'IdEstadoComprobante' => 'integer',
        'Correlativo' => 'integer',
    ];

    public function comprobante()
    {
        return $this->belongsTo(CajaComprobantePago::class, 'idComprobantePago')->withDefault();
    }

    public function gestion()
    {
        return $this->belongsTo(CajaGestion::class, 'IdGestionCaja')->withDefault();
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'idUsuario')->withDefault();
    }

    public function control()
    {
        return $this->hasOne(HGJFacturacionElectronicaControl::class, 'IdDevolucion')->withDefault();
    }

    public function estado()
    {
        return $this->belongsTo(CajaEstadoComprobante::class, 'IdEstadoComprobante', 'IdEstadoComprobante')->withDefault();
    }

    public function getIdTipoNotaFactAttribute()
    {
        return $this->IdEstadoComprobante == 9 ? '01' : '06';
    }

    public function getQRInformationAttribute()
    {
        $parametros = Parametro::find(339);
        $comprobante = $this->comprobante;
        $paciente = needle($comprobante->paciente);
        $qr = [
            'ruc' => $parametros->ValorTexto,
            'serie' => $this->Serie,
            'numero' =>  $this->Correlativo,
            'fecha' => $this->fechaDevolucion->format('d-m-Y'),
            'hora' => $this->fechaDevolucion->format('H:i'),
            'monto' => sunatMoney($this->Total),
            'tipo' => trim($comprobante->tipoComprobante->Descripcion),
            'razonSocial' => isset($comprobante->paciente) ? $paciente->FullName : $comprobante->RazonSocial,
            'dni' => isset($comprobante->paciente) ? $paciente->NroDocumento : $comprobante->attributes["RUC"],
        ];
        return implode('|', $qr);
    }
}
