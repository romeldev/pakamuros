<?php

namespace Modules\Farmacia\Rules;

use App\SIGH\Models\Common\Atencion;
use Illuminate\Contracts\Validation\Rule;

class ConsistenciaSISRule implements Rule
{
    protected $message;
    protected $Cuenta;
    protected $Params302;
    protected $Params326;
    protected $Detalles;
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct($IdCuenta, $Params302, $Params326, $Detalles)
    {
        $this->Cuenta = $this->getAtencionByIdCuenta($IdCuenta);
        $this->Params302 = $Params302;
        $this->Params326 = $Params326;
        $this->Detalles = $Detalles;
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
        if (!($this->Cuenta->IdCuenta > 0 && $this->Params302 === 'S' && $this->Cuenta->idFuenteFinanciamiento === 3)) return true;
        $CodigoPrestacion = $this->Cuenta->DatosAdicionales->FuaCodigoPrestacion ?? $this->Cuenta->ServicioIngreso->CodigoPrestacional->FuaCodigoPrestacion ?? null;
        if ($CodigoPrestacion && $CodigoPrestacion !== ''){

        }



        //
        return true;
    }

    public function ReglasSoloFarmacia($oRsFarmacia, $IdCuenta, $CodigoPrestacion, $FechaIngreso, $TipoServicio, $mo_lnIdTablaLISTBARITEMS, $mi_opcion, $lcDxPrincipal){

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



    private function getAtencionByIdCuenta($IdCuenta): Atencion
    {
        $atencion = Atencion::where('IdCuentaAtencion', $IdCuenta)
            ->with([
                'DatosAdicionales',
                'ServicioIngreso.CodigoPrestacional',
            ])
            ->orderBy('FechaIngreso', 'desc')
            ->orderBy('HoraIngreso', 'desc')
            ->first();

        if (!$atencion) throw new \Exception("No se encontró la atención con IdCuentaAtencion: {$IdCuenta}");

        return $atencion;
    }
}
