<?php

namespace Modules\Farmacia\Rules;

use App\SIGH\Models\Maestra\Cargo;
use Carbon\Carbon;
use Illuminate\Contracts\Validation\Rule;
use Modules\Farmacia\Models\SaldoDetallado;

class StockPuedeDispensarRule implements Rule
{
    protected $IdProducto;
    protected $IdAlmacen;
    protected $Saldos;
    protected $IdTipoSalida; //IdTipoSalida = 1 => Venta, 2 => Estrategico, 3 => Venta y Estrategico, 4 => donaciones
    protected $Param347;
    protected $Param220;
    protected $message;
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct(int $IdProducto, int $IdAlmacen, int $IdTipoSalida, $Param347, int $Param220, \Illuminate\Database\Eloquent\Collection $Saldos = null)
    {
        $this->IdProducto = $IdProducto;
        $this->IdAlmacen = $IdAlmacen;
        $this->Saldos = $Saldos;
        $this->IdTipoSalida = $IdTipoSalida;
        $this->Param347 = $Param347;
        $this->Param220 = $Param220;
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
            $idTipoSalida = $this->IdTipoSalida;
            $allSaldos = SaldoDetallado::WhereProducto($this->IdProducto)->whereAlmacen($this->IdAlmacen)
                ->WhereHasSaldo()
                ->when($this->Param347 !== 'S', function ($query) use ($idTipoSalida) {
                    return $query->where("IdTipoSalidaBienInsumo", $idTipoSalida);
                })->lockForUpdate()
                ->get();
        }

        $fechaMinDespacho = Carbon::now()->addDays($this->Param220);
        $saldoTotal = $allSaldos->sum('Cantidad');
        $saldosVencidos = $allSaldos->where('FechaVencimiento', '<', $fechaMinDespacho->format('Y-m-d'))->sum('Cantidad');
        if (($saldoTotal - $saldosVencidos) >= $value) return true;

        if ($saldosVencidos > 0) {
            $this->message = "F.Mínima  despacho: " . $fechaMinDespacho->format('d-m-Y');
        } else {
            $this->message = "Stock insuficiente, cant. actual: $saldoTotal";
        }

        return false;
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
