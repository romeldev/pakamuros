<?php

namespace Modules\Farmacia\Rules;

use App\Models\Parametros;
use App\SIGH\Models\Common\Atencion;
use Illuminate\Contracts\Validation\Rule;
use Modules\Farmacia\Http\Controllers\CommonController;
use Modules\Farmacia\Http\Resources\AtencionShowResource;
use PhpParser\Builder\Param;

class ConsistenciaSISRule implements Rule
{
    protected $message;
    protected $IdCuenta;
    protected $IdFuenteFinanciamiento;
    protected $CodigoPrestacion;
    protected $Params302;
    protected $Params326;
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct($IdCuenta, $IdFuenteFinanciamiento, $CodigoPrestacion, $Params302, $Params326)
    {
        // $atencion = $this->getAtencionByIdCuenta($IdCuenta);
        $this->IdCuenta = $IdCuenta;
        $this->IdFuenteFinanciamiento = $IdFuenteFinanciamiento;
        $this->CodigoPrestacion = $CodigoPrestacion;
        $this->Params302 = $Params302;
        $this->Params326 = $Params326;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        if (!($this->IdCuenta > 0 && $this->Params302 === 'S' && $this->IdFuenteFinanciamiento === 3)) return true;
        if ($this->CodigoPrestacion === null || $this->CodigoPrestacion == ''){

        }



        //
        return true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'The validation error message.';
    }



    private function getAtencionByIdCuenta($IdCuenta)
    {
        $atencion = Atencion::where('IdCuentaAtencion', $IdCuenta)
            ->with([
                'cuenta',
                'Estancias',
                'Estancias.Servicio',
                'Estancias.Diagnostico',
                'Estancias.MedicoRecibe.Empleado',
                'Estancias.MedicoEnvia.Empleado',
                'Estancias.Cama',
                'Estancias.Cama.ServicioPropietario',
                'Estancias.Cama.ServicioUbicacionActual',
                'Estancias.Cama.TipoCama',
                'Estancias.Cama.EstadoCama',

                'AtencionDiagnosticos',
                'AtencionDiagnosticos.Diagnostico',
                'AtencionDiagnosticos.SubClasificacionDx',
                'AtencionDiagnosticos.OrdenDx',

                'RecetasFarm',
                'RecetasFarm.Estado',
                'RecetasFarm.PuntoCarga',
                'RecetasFarm.Detalles.Item',

                'RecetasServ',
                'RecetasServ.Estado',
                'RecetasServ.PuntoCarga',
                'RecetasServ.Detalles.Item',

                'AtencionInterconsultas.InterconsultaDiagnosticos.Diagnostico',

                'medicoIngreso.empleado',
                'tipoServicio',
                'servicioIngreso',
                'datosAdicionales',
            ])
            ->orderBy('FechaIngreso', 'desc')
            ->orderBy('HoraIngreso', 'desc');

        return new AtencionShowResource($atencion);
    }
}
