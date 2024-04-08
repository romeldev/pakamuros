<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\Paciente;
use App\Traits\HasCompositePrimaryKey;
use App\User;
use Awobaz\Compoships\Compoships;
use Carbon\Carbon;

class Programa extends ModelSIGH
{
    use Compoships;
    protected $table        = "farmMovimientoProgramas";
    public $incrementing    = false;
    protected $primaryKey   = 'movNumero';

    protected $fillable = [
        'movNumero',
        'movTipo',
        'idCoordinador',
        'idPrescriptor',
        'idDiagnostico',
        'idPaciente',
        'idComponente',
        'idSubComponente',
        'FechaHoraPrescribe'
    ];

    protected $casts = [
        'movNumero' => 'integer',
        'idCoordinador' => 'integer',
        'idPrescriptor' => 'integer',
        'idDiagnostico' => 'integer',
        'idPaciente' => 'integer',
        'idComponente' => 'integer',
        'idSubComponente' => 'integer',
        'FechaHoraPrescribe' => 'datetime',
    ];

    public function coordinador(){
        return $this->belongsTo(User::class, 'idCoordinador', 'IdEmpleado');
    }

    public function prescriptor(){
        return $this->belongsTo(User::class, 'idPrescriptor', 'IdEmpleado');
    }

    public function diagnostico(){
        return $this->belongsTo(Diagnostico::class, 'idDiagnostico', 'idDiagnostico')->withDefault();
    }

    public function paciente(){
        return $this->belongsTo(Paciente::class, 'idPaciente', 'IdPaciente');
    }

    public function movimiento(){
        return $this->hasOne(NotaSalida::class, ["MovNumero", "MovTipo"], ['movNumero', 'movTipo']);
    }

    public function saveData($request)
    {
        $this->movNumero = $request['MovNumero'];
        $this->movTipo = $request['MovTipo'];
        $this->idCoordinador = $request['IdCoordinador'];
        $this->idPrescriptor = $request['IdPrescriptor'];
        $this->idDiagnostico = $request['IdDiagnostico'];
        $this->idPaciente = $request['IdPaciente'];
        $this->idComponente = $request['IdComponente'];
        $this->idSubComponente = $request['IdSubComponente'];
        $this->FechaHoraPrescribe = Carbon::now();
        $this->save();
        return $this;
    }

    public static function store($request)
    {
        $detalles = $request['Detalles'];
        $total = 0;
        foreach ($detalles as $detalle) {
            $total += $detalle['Cantidad'] * $detalle['Precio'];
        }
        $parametros = $request['Parametros'];
        $param220 = $parametros->where('IdParametro', 220)->first()->ValorTexto;
        /*********  graba tabla correlativos farmTipoDocumentos  ***************/
        $correlativo = TipoDocumento::devuelveYActualizaCorrelativo(2);
        $correlativoPrograma = TipoDocumento::devuelveYActualizaCorrelativo(23);
        $request['MovNumero'] = $correlativo;
        $request['MovTipo'] = 'S';
        $request['IdAlmacenOrigen'] = $request['IdAlmacen'];
        $request['IdAlmacenDestino'] = 0;
        $request['DocumentoNumero'] = $correlativoPrograma;
        $request['Total'] = $total;
        $movSalida = (new NotaSalida)->saveData($request);
        $movSalida->storeMSDetalles($detalles, $param220);
        /*********  graba tabla MovimientosProgramas  ***************/
        $programa = (new Programa)->saveData($request);
        return $movSalida;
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
