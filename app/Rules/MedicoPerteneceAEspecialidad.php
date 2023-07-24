<?php

namespace App\Rules;

use App\SIGH\Models\Common\Medico;
use Illuminate\Contracts\Validation\Rule;

class MedicoPerteneceAEspecialidad implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    protected $IdEspecialidad;

    public function __construct($IdEspecialidad)
    {
        $this->IdEspecialidad = $IdEspecialidad;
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

        if(!$this->IdEspecialidad) return true;

        $especialidad =  $medico->especialidades()->where('Especialidades.IdEspecialidad', $this->IdEspecialidad)->first();

        if($especialidad==null){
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
        return 'El médico no pertenece a la especialidad';
    }
}
