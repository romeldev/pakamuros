<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Modules\Common\Models\AtencionFile;

class AtencionFileRule implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */

    protected $IdCuenta;
    protected $IdPuntoCarga;
    protected $FileName;
    protected $message;

    public function __construct($IdCuenta, $IdPuntoCarga, $FileName)
    {
        $this->IdCuenta = $IdCuenta;
        $this->IdPuntoCarga = $IdPuntoCarga;
        $this->FileName = $FileName;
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
        // El archivo no existe en la base de datos
        $file = AtencionFile::where('IdCuenta', $this->IdCuenta)
            ->where('IdPuntoCarga', $this->IdPuntoCarga)
            ->where('Nombre', $this->FileName)
            ->whereNull('deleted_at')
            ->first();
        if ($file) return false;
        return true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'Ya existe un archivo con el mismo nombre';
    }
}
