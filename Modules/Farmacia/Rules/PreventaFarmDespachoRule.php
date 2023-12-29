<?php

namespace Modules\Farmacia\Rules;

use App\SIGH\Models\Common\RecetaFarm;
use Illuminate\Contracts\Validation\Rule;
use Modules\Caja\Models\CajaComprobantePago;
use Modules\Farmacia\Models\FarmPreVenta;

class PreventaFarmDespachoRule implements Rule
{
    protected $message;
    protected $event;
    protected $tipoVenta;
    /**
     * Create a new rule instance.
     * @param string $event 'D' => Despacho, 'R' => Revertir
     * @param string $tipoVenta 'D' => Directo, 'P' => Preventa
     *
     * @return void
     */
    public function __construct($event = 'D', $tipoVenta = 'D')
    {
        $this->event = $event;
        $this->tipoVenta = $tipoVenta;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        $preventa = FarmPreVenta::with('factOrdenBien.comprobantePago')->find($value);
        if (!$preventa) return true;
        switch ($this->tipoVenta) {
            case 'P':
                return $this->passesPreventa($preventa);
                break;

            case 'D':
                return $this->passesVenta($preventa);
                break;

            default:
                $this->message = 'Tipo de venta no soportado';
                return false;
                break;
        }

        return true;
    }

    private function passesPreventa($preventa)
    {
        $comprobante = $preventa->factOrdenBien->comprobantePago;
        if ($this->event == 'R') {
            if ($comprobante->IdEstadoComprobante == 4) {
                $this->message = 'Comprobante vigente ' . $comprobante->ComprobanteFMT;
                return false;
            }

            if ($preventa->idEstadoPreventa == 0){
                $this->message = 'Preventa anulada';
                return false;
            }
        }

        return true;
    }

    public function passesVenta($preventa)
    {

        $comprobante = $preventa->factOrdenBien->comprobantePago;
        if ($this->event == 'R') {
            if ($comprobante->IdEstadoComprobante == 4) {
                $this->message = 'Comprobante vigente ' . $comprobante->ComprobanteFMT;
                return false;
            }

            if ($preventa->idEstadoPreventa == 0){
                $this->message = 'Preventa anulada';
                return false;
            }
        }

        return true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return $this->message ?? 'Preventa no existe o no se puede revertir';
    }
}
