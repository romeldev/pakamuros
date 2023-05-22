<?php

namespace App\Rules;

use App\SIGH\Models\Common\Medico;
use Illuminate\Contracts\Validation\Rule;

class MedicoPerteneceAlServicio implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    protected $IdServicio;

    public function __construct($IdServicio)
    {
        $this->IdServicio = $IdServicio;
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
        $medico = Medico::find($value);

        if(!$this->IdServicio) return true;

        $servicio =  $medico->servicios()->where('IdServicio', $this->IdServicio)->first();

        if($servicio==null){
            return false;
        }else {
            return true;
        }
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'El médico no pertenece al servicio actual';
    }
}
