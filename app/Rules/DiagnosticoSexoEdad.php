<?php

namespace App\Rules;

use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Maestra\Edad;
use App\SIGH\Models\Maestra\Sexo;
use Illuminate\Contracts\Validation\Rule;

class DiagnosticoSexoEdad implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */

    protected $IdTipoEdad;

    protected $Edad;

    protected $IdTipoSexo;

    protected $message;

    public function __construct($IdTipoSexo=null, $IdTipoEdad=null, $Edad=null)
    {
        $this->IdTipoSexo = $IdTipoSexo;
        $this->IdTipoEdad = $IdTipoEdad;
        $this->Edad = $Edad;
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
        // Solo cuando el diagnostico persiste en db
        $diagnostico = Diagnostico::find($value);
        if($diagnostico==null) return true;

        // Solo si es un IdTipoSexo valido
        if( in_array($this->IdTipoSexo, [Sexo::MASCULINO, Sexo::FEMENINO]) ){
            if($errors = $diagnostico->validarSexo($this->IdTipoSexo)){
                $this->message = implode(". ", $errors);
                return false;
            }
        }

        // Solo si es un IdTipoEdad y Edad valido
        if( $this->IdTipoEdad >0 && $this->Edad >=0 ){
            if($errors = $diagnostico->validarEdad($this->IdTipoEdad, $this->Edad)){
                $this->message = implode(". ", $errors);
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
        return $this->message;
    }
}
