<?php

namespace Modules\Farmacia\Rules;

use Illuminate\Contracts\Validation\Rule;

class ConsistenciaSISRule implements Rule
{
    protected $message;
    protected $IdCuenta;
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct($IdCuenta)
    {
        $this->IdCuenta = $IdCuenta;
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
}
