<?php

namespace Modules\ConsultaExterna\Http\Requests;

use App\SIGH\Models\Common\Parametro;
use Modules\ConsultaExterna\Models\Demanda\Persona;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class PersonaRequest extends FormRequest{

    public function authorize()
    {
        return true;
    }

    public function rules(){
        
        $exigeDNI = Parametro::select(287);
        $exigeCentroPoblado = Parametro::select(282);
        

    }



}

?>