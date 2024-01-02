<?php

namespace Modules\Caja\Rules;

use Carbon\Carbon;
use Illuminate\Contracts\Validation\Rule;
use Modules\Caja\Models\CajaComprobantePago;
use Modules\Farmacia\Models\FarmMovimiento;
use Modules\Farmacia\Models\SaldoDetallado;

class NotaCreditoRule implements Rule
{
    protected $message;
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct()
    {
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
        if (!$value) return true;
        $comprobante = CajaComprobantePago::find($value);
        $isPreventa = $comprobante->IdPreventa > 0;
        if ($isPreventa) {
            $movIngreso = FarmMovimiento::where('idEstadoMovimiento', 1)
                ->where('MovTipo', 'E')
                ->whereHas('detalles', function ($query) use ($comprobante) {
                    $query->where('DocumentoNumero', $comprobante->ComprobanteFMT);
                })->first();

            if (!$movIngreso) {
                $this->message = 'No se han encontrado la nota de ingreso a la farmacia (Previamente debe hacer la devolución de los medicamentos)';
                return false;
            }

            $movDetalles = $movIngreso->detalles;
            $detalles = $comprobante->Detalles;
            if ($detalles->sum('cantidad') !== $movDetalles->sum('Cantidad')) {
                $this->message = 'La cantidad de productos a devueltos no coincide con la cantidad de productos vendidos';
                return false;
            }
        }

        if ($comprobante->IdCuentaAtencion > 0) {

        }
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return $this->message ?? 'No se puede emitir la nota de crédito';
    }
}
