<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Modules\Farmacia\Models\SaldoDetallado;

class StockSuficienteRule implements Rule
{
    protected $VentaDetalles;
    protected $IdAlmacen;
    protected $message;
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct(array $VentaDetalles, $IdAlmacen)
    {
        $this->VentaDetalles = $VentaDetalles;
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
        $prodIds = array_column($this->VentaDetalles, 'IdProducto');
        $allSaldos = SaldoDetallado::whereProductoIn($prodIds)->whereAlmacen($this->IdAlmacen)
                ->WhereHasSaldo()->get();
        foreach ($this->VentaDetalles as $detalle) {
            //find saldos
            $saldos = $allSaldos->where('idProducto', $detalle['IdProducto']);
            $saldos = $saldos->sum('Cantidad');
            if ($saldos < $detalle['Cantidad']) {
                $this->message = "Stock insuficiente, cant. actual: $saldos";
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
        return $this->message ?? 'Stock insuficiente';
    }
}
