<?php

namespace Modules\Farmacia\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Http\Controllers\RegenerarController;
use Modules\Farmacia\Models\FarmMovimientoDetalle;
use Modules\Farmacia\Models\Regeneracion;
use Modules\Farmacia\Models\Saldo;
use Modules\Farmacia\Models\SaldoDetallado;

class RegenerarSaldoJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private int $IdAlmacen;
    private $IdProducto;
    private int $IdEmpleado;
    public $tries = 1;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(int $IdAlmacen, $IdProducto, $IdEmpleado)
    {
        $this->IdAlmacen = $IdAlmacen;
        $this->IdProducto = $IdProducto;
        $this->IdEmpleado = $IdEmpleado;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $IdAlmacen = $this->IdAlmacen;
        $IdProducto = $this->IdProducto;
        $IdEmpleado = $this->IdEmpleado;
        (new RegenerarController())->regenerarSaldos($IdAlmacen, $IdProducto, $IdEmpleado);
    }
}
