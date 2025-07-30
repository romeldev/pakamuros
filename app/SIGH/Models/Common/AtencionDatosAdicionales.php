<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\Models\Sis\SeguroSis;
use App\SIGH\Models\Maestra\Establecimiento;
use App\SIGH\Models\Maestra\TipoReferencia;
use Modules\Refcon\Models\RecibirCita;
use Modules\Refcon\Models\RecibirReferenciaPaciente;

class AtencionDatosAdicionales extends ModelSIGH {

    protected $table = 'AtencionesDatosAdicionales';

    protected $primaryKey = 'idAtencion';

    public $incrementing = false;

    protected $fillable = [
        'DireccionDomicilio',
        'NombreAcompaniante',
        'Observacion',
        'ProximaCita',
        'NumeroDeHijos',
        'IdSiaSis',
        'FuaCodigoPrestacion',
        'SisCodigo',
        'IdTipoReferenciaOrigen',
        'IdTipoReferenciaDestino',
        'IdEstablecimientoOrigen',
        'IdEstablecimientoDestino',
        'IdEstablecimientoNoMinsaOrigen',
        'IdEstablecimientoNoMinsaDestino',
        'HuboInfeccionIntraHospitalaria',
        'TieneNecropsia',
        'IdMedicoRespNacimiento',
        'RecienNacido',
        'NroReferenciaOrigen',
        'NroReferenciaDestino',
        'SeImprimioFicha',
        'NroExpediente',
        'FechaReferencia',
        'IdReferenciaOrigen',
        'IdParentescoAcompaniante',
        'TelefonoAcompaniante',
        'EmailAcompaniante',
    ];

    protected $casts = [
        'IdSiaSis' => 'integer',
        'IdTipoReferenciaOrigen' => 'integer',
        'IdTipoReferenciaDestino' => 'integer',
        'IdEstablecimientoOrigen' => 'integer',
        'IdEstablecimientoDestino' => 'integer',
        'IdEstablecimientoNoMinsaOrigen' => 'integer',
        'IdEstablecimientoNoMinsaDestino' => 'integer',
        'IdMedicoRespNacimiento' => 'integer',

        'TieneNecropsia' => 'boolean',
        'HuboInfeccionIntraHospitalaria' => 'boolean',
        'ProximaCita' => 'date',
        'FechaReferencia' => 'date',
        'IdReferenciaOrigen' => 'integer',
        'IdParentescoAcompaniante' => 'integer',
    ];

    public function tipoReferenciaOrigen()
    {
        return $this->belongsTo(TipoReferencia::class, 'IdTipoReferenciaOrigen', 'IdTipoReferencia')->withDefault();
    }

    public function establecimientoOrigen()
    {
        return $this->belongsTo(Establecimiento::class, 'IdEstablecimientoOrigen', 'IdEstablecimiento')->withDefault();
    }

    public function establecimientoNoMinsaOrigen()
    {
        return $this->belongsTo(Establecimiento::class, 'IdEstablecimientoNoMinsaOrigen', 'IdEstablecimiento')->withDefault();
    }

    public function establecimientoDestino()
    {
        return $this->belongsTo(Establecimiento::class, 'IdEstablecimientoDestino', 'IdEstablecimiento')->withDefault();
    }

    public function sisFiliacion() {
        return $this->belongsTo(SisFiliacion::class, 'IdSiaSis', 'idSiasis')->withDefault();
    }

    public function seguroSis()
    {
        return $this->HasOne(SeguroSis::class, 'idNumReg', 'IdSiaSis');
    }

    public function citaRefcon()
    {
        return $this->hasOne(RecibirCita::class, 'IdReferencia', 'IdReferenciaOrigen');
    }

    public function recibirPacienteRefcon()
    {
        return $this->hasOne(RecibirReferenciaPaciente::class, 'IdReferencia', 'IdReferenciaOrigen');
    }
    
}
