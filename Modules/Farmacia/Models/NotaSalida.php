<?php

namespace Modules\Farmacia\Models;

use App\SIGH\Models\Common\FarmAlmacen;
use Carbon\Carbon;
use Modules\Caja\Models\FactOrdenBien;
use Modules\Facturacion\Models\FacturacionBienFinanciamiento;

class NotaSalida extends MovSalida
{

    protected $attributes = [
        'MovTipo' => 'S',
    ];
    protected static function booted()
    {
        static::addGlobalScope('MovSalida', function ($query) {
            $query->where('MovTipo', 'S');
        });
    }

    public static function store($request)
    {
        $docEsAuto = $request['DocumentoEsAutomatico'];
        $idAlmacenOrigen = $request['IdAlmacenOrigen'];
        $idAlmacenDestino = $request['IdAlmacenDestino'];
        $almacenOrigen = FarmAlmacen::find($idAlmacenOrigen);
        $detalles = $request['Detalles'];
        $parametros = $request['Parametros'];
        $param220 = $parametros->where('IdParametro', 220)->first()->ValorTexto;

        /*********  graba tabla RELMOD  ***************/
        if ($docEsAuto) {
            $relMod = RelMod::where('TipoAlmacen', $almacenOrigen->idTipoLocales)
                ->where('TipoMov', 'S')
                ->where('TipoSuministro', $almacenOrigen->idTipoSuministro)
                ->where('DocumentoId', $request['DocumentoIdTipo'])
                ->whereIdTipoConcepto($request['IdTipoConcepto'])
                ->lockForUpdate()
                ->first();
            $relMod->DocumentoUltimoNumero = $request['DocumentoNumero'];
            $relMod->save();
        }

        /*********  graba tabla correlativos farmTipoDocumentos  ***************/
        $correlativo = TipoDocumento::devuelveYActualizaCorrelativo(2);
        $request['MovNumero'] = $correlativo;
        $request['MovTipo'] = 'S';
        $movSalida = (new NotaSalida)->saveData($request);
        $movSalida->storeMSDetalles($detalles, $param220);
        if ($movSalida->generNIenFormaAutomatica()) {
            // $request['DocumentoOrigenId'] = $request['DocumentoIdTipo'];
            // $request['DocumentoOrigenNumero'] = $request['DocumentoNumero'];
            // $request['MovOrigenNumero'] = $request['MovNumero'];
            // $request['FechaDocOrigen'] = $movSalida->fechaCreacion->format('Y-m-d H:i');
            // $request['FechaRecepcion'] = Carbon::now()->format(('Y-m-d H:i'));
            // NotaIngreso::store($request);
            $movSalida->IdEstadoRecepcion = 1; // Estado de recepcion por defecto
            $movSalida->save();
        }
        return $movSalida;
    }

    public function generNIenFormaAutomatica()
    {
        return ($this->idTipoConcepto == 4 && $this->origen->idTipoLocales == 'A')
            || ($this->idTipoConcepto >= 4 && $this->idTipoConcepto <= 7 && $this->origen->idTipoLocales == 'F')
            || ($this->idTipoConcepto == 3 && $this->destino->idTipoLocales == 'F');
    }

    public function anular($request)
    {
        if ($this->idEstadoMovimiento == 0) {
            throw new \Exception("El movimiento de salida ya se encuentra anulado");
        }
        $detalles = $request['Detalles'];
        $request['IdEstadoMovimiento'] = 0;
        $request['FechaAnulacion'] = Carbon::now()->format('Y-m-d H:i:s');
        $request['IdUsuarioAnulacion'] = auth()->id();
        $this->saveData($request);

        /*********  anula tabla FactOrdenesBienes  ***************/
        FactOrdenBien::where('MovNumero', $this->MovNumero)
            ->where('MovTipo', $this->MovTipo)
            ->where('idEstadoFacturacion', 1)
            ->update(['idEstadoFacturacion' => 9]);

        FacturacionBienFinanciamiento::where('MovNumero', $this->MovNumero)
            ->where('MovTipo', $this->MovTipo)
            ->update(['idEstadoFacturacion' => 9]);

        $this->anularMSDetalles($detalles);
        if ($this->generNIenFormaAutomatica()) {
            $this->anularNotaIngresoAutomatica($request);
        }
    }

    public function anularNotaIngresoAutomatica($request)
    {
        $mov = MovIngreso::query()
            ->whereHas('NotaIngreso', function ($q) {
                $q->where('MovOrigenNumero', $this->MovNumero);
            })->first();
        // if (is_null($mov)) throw new \Exception("No se encontró la nota de ingreso");
        if (is_null($mov)) return;
        if($mov->idEstadoMovimiento == 0) {
            throw new \Exception("La nota de ingreso ya se encuentra anulada");
        }
        // if (is_null($mov)) throw new \Exception("No se encontró la nota de ingreso");

        $newData['Parametros'] = $request['Parametros'];
        $newData['IdAlmacenOrigen'] = $mov->idAlmacenOrigen;
        $newData['IdAlmacenDestino'] = $mov->idAlmacenDestino;
        $newData['IdTipoConcepto'] = $mov->idTipoConcepto;
        $newData['DocumentoIdTipo'] = $mov->DocumentoIdtipo;
        $newData['DocumentoNumero'] = $mov->DocumentoNumero;
        $newData['Observaciones'] = $mov->Observaciones;
        $newData['Total'] = $mov->Total;

        $newData['IdMotivoAnulacion'] = $request['IdMotivoAnulacion'];
        $newData['Detalles'] = collect($request['Detalles'])->map(function ($detalle) {
            $detalle['DBSaldos'] = $detalle['DBSaldosNI'];
            return $detalle;
        })->toArray();
        $newData['DesdeNotaSalida'] = true;

        //anular la nota de ingreso
        $notaIngreso = $mov->notaIngreso;
        $notaIngreso = $notaIngreso->anular($newData);

    }
}
