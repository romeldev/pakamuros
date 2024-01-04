<?php

namespace Modules\Farmacia\Rules;

use App\SIGH\Models\Common\RecetaFarm;
use Illuminate\Contracts\Validation\Rule;

class RecetaFarmDespachoRule implements Rule
{
    protected $message;
    protected $event;
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct($event = 'D')
    {
        $this->event = $event;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @param string $event 'D' => Despacho, 'R' => Revertir
     * @return bool
     */
    public function passes($attribute, $value)
    {
        $receta = RecetaFarm::find($value);
        if (!$receta) return true;
        if ($this->event == 'D' && $receta->idEstado != 1) {
            $this->message = 'Receta ' .$receta->estado->Estado;
            return false;
        }

        if ($this->event == 'R' && ($receta->idEstado != 2)){
            $this->message = $receta->idEstado == 3 ? 'Receta con boleta' : 'Receta ' .$receta->estado->Estado;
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
