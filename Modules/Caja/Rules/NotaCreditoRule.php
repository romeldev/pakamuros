<?php

namespace Modules\Caja\Rules;

use App\SIGH\Models\Common\Parametro;
use Illuminate\Contracts\Validation\Rule;
use Modules\Caja\Models\CajaComprobantePago;
use Modules\Farmacia\Models\FarmMovimiento;

class NotaCreditoRule implements Rule
{
    protected $message;
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct() {}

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
        $comprobante = CajaComprobantePago::with(['Devoluciones'])->find($value);
        if (count($comprobante->Devoluciones) > 0) {
            $this->message = 'El comprobante ya tiene una nota de crédito emitida';
            return false;
        }

        $isPreventa = $comprobante->IdPreventa > 0;

        if ($isPreventa) {
            //
            $noValidar = Parametro::findKey('NOTA_CREDITO.ValidarDevolucionFarmacia') == '0';
            if ($noValidar) return true;
            $movIngreso = FarmMovimiento::where('idEstadoMovimiento', 1)
                ->where('MovTipo', 'E')
                ->where(function ($query) use ($comprobante) {
                    $query->where(function ($query) use ($comprobante) {
                        $query->whereHas('notaIngreso', function ($query) use ($comprobante) {
                            $query->where('idComprobantePago', $comprobante->IdComprobantePago);
                        });
                    })->orWhere(function ($query) use ($comprobante) {
                        $query->whereHas('detalles', function ($query) use ($comprobante) {
                            $query->where('DocumentoNumero', $comprobante->ComprobanteFMT);
                        });
                    });
                })->first();

            if (!$movIngreso) {
                $this->message = 'No se ha encontrado la nota de ingreso a la farmacia (Previamente debe hacer la devolución de los medicamentos) - ' . $comprobante->farmacia->descripcion ?? null;
                return false;
            }

            $movDetalles = $movIngreso->detalles;
            $detalles = $comprobante->Detalles;
            if (($detalles->sum('cantidad') - $movDetalles->sum('Cantidad')) != 0) {
                $this->message = 'La cantidad de productos a devueltos no coincide con la cantidad de productos vendidos';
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
        return $this->message ?? 'No se puede emitir la nota de crédito';
    }
}
