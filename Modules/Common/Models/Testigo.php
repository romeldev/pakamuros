<?php

namespace Modules\Common\Models;

use Carbon\Carbon;
use Awobaz\Compoships\Compoships;
use Illuminate\Support\Facades\DB;
use App\Models\ModelSIGH;
use App\Models\ModelSISJAEN;



/*El Consultorio es un alias vinculado a la tabla servicios */
class Testigo  extends ModelSISJAEN
{
    protected $table = 'sm_Testigos'; 

    protected $primaryKey = 'id';

    protected $fillable = [
        'ApellidoPaterno',
        'ApellidoMaterno',
        'Nombres',
        'DNI',
       
     
    ];

    protected $casts = [

    ];

  
    
    public function saveData($request)
    {
       // $this->IdServicio = $request->IdServicio;
        // $this->IdTipoServicio = $this->Servicio->IdTipoServicio;
        $this->ApellidoPaterno = $request->ApellidoPaterno;
        $this->ApellidoMaterno = $request->ApellidoMaterno;
        $this->Nombres = $request->Nombres?? null;
        $this->DNI = $request->DNI?? null;
      

        $this->save();
        return $this;
    }

   

 

    public function deleteData()
    {
        $this->servicio()->delete();
        $this->tipoEst()->delete();
        $this->distrito()->delete();
       // $this->departamento()->delete();
      //  $this->distrito()->detach();
        return $this->delete();

    }
   
}
