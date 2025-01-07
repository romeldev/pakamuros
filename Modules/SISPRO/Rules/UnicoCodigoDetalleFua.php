<?php

namespace Modules\SISPRO\Rules;

use Illuminate\Contracts\Validation\Rule;

class UnicoCodigoDetalleFua implements Rule
{

    public $repetidos;
    public $columGroup;
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct($columGroup='Codigo')
    {
        //
        $this->columGroup = $columGroup;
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
        $detalles = collect($value);

        $agrupados = $detalles->groupBy($this->columGroup)->map(function ($items, $codigo) {
            return [
                'Codigo' => $codigo,
                'Conteo' => $items->count(),
            ];
        })->values();


        $this->repetidos = $agrupados->where('Conteo', '>', 1);

        return $this->repetidos->count() == 0;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        $codigos = $this->repetidos->pluck('Codigo')->implode(', ');
        return "Los codigos de :attribute ({$codigos}) deben ser unicos";
    }
}
