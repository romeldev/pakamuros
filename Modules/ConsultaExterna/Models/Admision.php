<?php

namespace Modules\ConsultaExterna\Models;

use App\SIGH\Models\Common\Atencion;

class Admision extends Atencion
{
    public function saveAdmision($request)
    {
        dd('save admision', $request->toArray());
    }
}
