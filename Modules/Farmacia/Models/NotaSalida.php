<?php

namespace Modules\Farmacia\Models;

use App\SIGH\Models\Common\FarmAlmacen;
use Carbon\Carbon;
use Modules\Caja\Models\FactOrdenBien;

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
            $request['DocumentoOrigenId'] = $request['DocumentoIdTipo'];
            $request['DocumentoOrigenNumero'] = $request['DocumentoNumero'];
            $request['FechaRecepcion'] = Carbon::now()->format(('Y-m-d H:i'));
            NotaIngreso::store($request);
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
        $request['IdEstadoMovimiento'] = 0;
        $request['FechaAnulacion'] = Carbon::now()->format('Y-m-d H:i:s');
        $request['IdUsuarioAnulacion'] = auth()->id();
        $this->saveData($request);

        /*********  anula tabla FactOrdenesBienes  ***************/
        $ordenBien = FactOrdenBien::where('MovNumero', $this->MovNumero)->where('MovTipo', $this->MovTipo)->first();
        if ($ordenBien) {
            $ordenBien->anular();
        }
        // dd($ordenBien, $this->MovNumero, $this->MovTipo);
        // dd($ordenBien->toArray());
    }
}
