<?php

namespace Modules\Farmacia\Rules;

use Illuminate\Contracts\Validation\Rule;
use Modules\Farmacia\Models\SaldoDetallado;

class StockSuficienteRule implements Rule
{
    protected $IdProducto;
    protected $IdAlmacen;
    protected $message;
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct(int $IdProducto,int $IdAlmacen)
    {
        $this->IdProducto = $IdProducto;
        $this->IdAlmacen = $IdAlmacen;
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
        $allSaldos = SaldoDetallado::WhereProducto($this->IdProducto)->whereAlmacen($this->IdAlmacen)
            ->WhereHasSaldo()->get();
        $saldos = $allSaldos->sum('Cantidad');
        if ($saldos < $value) {
            $this->message = "Stock insuficiente, cant. actual: $saldos";
            return false;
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
        return $this->message ?? 'Stock insuficiente';
    }
}
