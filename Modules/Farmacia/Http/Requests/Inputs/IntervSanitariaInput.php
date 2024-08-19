<?php

namespace Modules\Farmacia\Http\Requests\Inputs;

use App\Models\Parametros;
use Modules\Farmacia\Models\SaldoDetallado;

class IntervSanitariaInput
{
    public static function set($inputs): array
    {
        $method = request()->method();
        $detalles = $inputs['Detalles'];
        $prodIds = array_column($detalles, 'IdProducto');
        $idTipoSalida = 2; //Intervencion Sanitaria
        if ($method === 'POST') {
            $allSaldos = SaldoDetallado::whereProductoIn($prodIds)->whereAlmacen($inputs['IdAlmacen'])
                ->whereHasSaldo()
                ->whereHasSaldoCab()
                ->where("IdTipoSalidaBienInsumo", $idTipoSalida)
                ->Ordered()
                ->lockForUpdate()->get();
            foreach ($detalles as &$detalle) {
                //find saldos
                $saldos = $allSaldos->where('idProducto', $detalle['IdProducto']);
                $detalle['DBSaldos'] = $saldos;
            }
            $inputs['Detalles'] = $detalles;
        }
        if ($method === 'DELETE' && $inputs['Despachado']) {
            foreach ($detalles as &$detalle) {
                //find saldos
                $saldos = SaldoDetallado::WhereIsInputLote($inputs['IdAlmacen'], $detalle['IdProducto'],  $detalle['Lote'], $detalle['FechaVencimiento'],  $detalle['IdTipoSalidaBienInsumo'])->Ordered()->lockForUpdate()->get();
                $detalle['DBSaldos'] = $saldos;
            }
            $inputs['Detalles'] = $detalles;
        }
        $inputs['Parametros'] = Parametros::getValues([
            220, //DiasMinDespacho
            225, // IdCaja (Id en CajaCaja para emisión de TICKETS en VENTA-DIRECTA (sis/soat/convenios/creditos....))
            226, // IdTipoComprobante (Id en CajaTiposComprobante para emisión de TICKETS en VENTA-DIRECTA  (sis/soat/convenios/creditos....))
            227, // IdTipoDocumento (Id en FarmTipoDocumentos emisión de TICKETS en VENTA-DIRECTA  (sis/soat/convenios/creditos....))
            245,
            247, //MAX_ITEM_TICKET (número maximo de lineas en un TICKET  (Algun tipo se Seguro en Farmacia))
            249, //TIPO_VENTA (S<-- Habilita Tipo Venta: Exoneraciones, Defensa Nacional, credito personal)
            302, //SIS_CONSULTA (S (Muestra y consulta AFILIADOS SIS por N° AFILIACION))
            347, // VTAS.INTSAN (S=Se permite VENTAS en INTERVENCIONES SANITARIAS)
            367, //IMP_VTA_USUARIO (Se Imprime la VENTA en FARMACIA, S= Formato Automatico, N=Formato Manuel)
            370, // FARM_VENTA_TICKET (S = (Se imprime la venta en farmacia en formato Ticket), N = (Se imprime la venta en farmacia, formato Boleta))
        ]);
        return $inputs->all();
    }
}
