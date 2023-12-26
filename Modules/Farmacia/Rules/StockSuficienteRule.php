<?php

namespace Modules\Farmacia\Rules;

use Illuminate\Contracts\Validation\Rule;
use Modules\Farmacia\Models\SaldoDetallado;

class StockSuficienteRule implements Rule
{
    protected $IdProducto;
    protected $IdAlmacen;
    protected $Saldos;
    protected $message;
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct(int $IdProducto, int $IdAlmacen, \Illuminate\Database\Eloquent\Collection $Saldos = null)
    {
        $this->IdProducto = $IdProducto;
        $this->IdAlmacen = $IdAlmacen;
        $this->Saldos = $Saldos;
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
        $allSaldos = $this->Saldos;
        if (!$this->Saldos) {
            $allSaldos = SaldoDetallado::WhereProducto($this->IdProducto)->whereAlmacen($this->IdAlmacen)
                ->WhereHasSaldo()->get();
        }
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
