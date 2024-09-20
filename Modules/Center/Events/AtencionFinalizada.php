<?php

namespace Modules\Center\Events;

use App\SIGH\Models\Common\Atencion;
use Illuminate\Queue\SerializesModels;

class AtencionFinalizada
{
    use SerializesModels;

    public Atencion $atencion;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(Atencion $atencion)
    {
        $this->atencion = $atencion;
    }
}
