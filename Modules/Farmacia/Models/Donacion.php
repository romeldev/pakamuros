<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\CuentaAtencion;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\Paciente;
use App\Traits\HasCompositePrimaryKey;
use App\User;
use Awobaz\Compoships\Compoships;

class Donacion extends ModelSIGH
{
    use Compoships, HasCompositePrimaryKey;
    protected $table = 'FarmMovimientoDonaciones';
    protected $primaryKey   = ["movNumero", "movTipo"];
    public $incrementing = false;

    protected $fillable = [
        'movNumero',  //PK
        'movTipo',   //PK
        'idCuentaAtencion',
        'idPrescriptorReceta',
        'idCoordinadorServicioSocial',
        'idDiagnostico',
    ];

    protected $casts = [
        'idCuentaAtencion' => 'integer',
        'idPrescriptorReceta' => 'integer',
        'idCoordinadorServicioSocial' => 'integer',
        'idDiagnostico' => 'integer',
    ];

    public function movimiento()
    {
        return $this->belongsTo(NotaSalida::class, ['movNumero', 'movTipo'], ['MovNumero', 'MovTipo']);
    }

    public function cuenta()
    {
        return $this->belongsTo(CuentaAtencion::class, 'idCuentaAtencion', 'IdCuentaAtencion')->withDefault();
    }

    public function paciente(){
        return $this->hasOneThrough(Paciente::class, CuentaAtencion::class, 'IdCuentaAtencion', 'IdPaciente', 'idCuentaAtencion', 'IdPaciente');
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'idCuentaAtencion', 'IdCuentaAtencion')->withDefault();
    }

    public function prescriptor()
    {
        return $this->belongsTo(User::class, 'idPrescriptorReceta', 'IdEmpleado')->withDefault();
    }

    public function coordinador()
    {
        return $this->belongsTo(User::class, 'idCoordinadorServicioSocial', 'IdEmpleado')->withDefault();
    }

    public function diagnostico(){
        return $this->belongsTo(Diagnostico::class, 'idDiagnostico', 'IdDiagnostico')->withDefault();
    }

    public static function store($request){
        $detalles = $request['Detalles'];
        $total = 0;
        foreach ($detalles as $detalle) {
            $total += $detalle['Cantidad'] * $detalle['Precio'];
        }
        $parametros = $request['Parametros'];
        $param220 = $parametros->where('IdParametro', 220)->first()->ValorTexto;
        /*********  graba tabla correlativos farmTipoDocumentos  ***************/
        $correlativo = TipoDocumento::devuelveYActualizaCorrelativo(2);
        $correlativoDonacion = TipoDocumento::devuelveYActualizaCorrelativo(23);
        $request['MovNumero'] = $correlativo;
        $request['MovTipo'] = 'S';
        $request['IdAlmacenOrigen'] = $request['IdAlmacen'];
        $request['IdAlmacenDestino'] = 0;
        $request['DocumentoIdTipo'] = 23;
        $request['DocumentoNumero'] = $correlativoDonacion;
        $request['Total'] = $total;
        $movSalida = (new NotaSalida)->saveData($request);
        $movSalida->storeMSDetalles($detalles, $param220);
        /*********  graba tabla MovimientosProgramas  ***************/
        $programa = (new Donacion)->saveData($request);
        return $movSalida;
    }

    public function saveData($request)
    {
        $this->movNumero = $request['MovNumero'];
        $this->movTipo = $request['MovTipo'];
        $this->idCuentaAtencion = $request['IdCuentaAtencion'];
        $this->idPrescriptorReceta = $request['IdPrescriptorReceta'];
        $this->idCoordinadorServicioSocial = $request['IdCoordinadorServicioSocial'];
        $this->idDiagnostico = $request['IdDiagnostico'];
        $this->save();
        return $this;
    }

    public function anular($request)
    {
        $request['IdAlmacenOrigen'] = $this->movimiento->idAlmacenOrigen;
        $request['IdAlmacenDestino'] = $this->movimiento->idAlmacenDestino;
        $request['IdTipoConcepto'] = $this->movimiento->idTipoConcepto;
        $request['DocumentoIdTipo'] = $this->movimiento->DocumentoIdtipo;
        $request['DocumentoNumero'] = $this->movimiento->DocumentoNumero;
        $request['Observaciones'] = $this->movimiento->Observaciones;
        $request['Total'] = $this->movimiento->Total;
        $this->movimiento->anular($request);
    }
}
