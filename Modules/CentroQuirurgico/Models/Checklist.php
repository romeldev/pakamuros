<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;
use Modules\CentroQuirurgico\Models\ItemChecklist;

class Checklist extends ModelBase {

    use \Awobaz\Compoships\Compoships;

    protected $table = 'cqx_checklist';

    protected $primaryKey = 'IdChecklist';

    public $timestamps = false;
    

    protected $fillable = [
        'Titulo',
        'Tipo',
        'Estado',

    ];

    protected $casts = [
   
    ];


    public function saveData($request)
    {
        $this->Titulo = $request->Titulo;
        $this->Tipo = $request->Tipo;
        $this->Estado = $request->Estado;
    
        $this->save();
        return $this;
    }



    public function item()
    {
        return $this->hasMany(ItemChecklist::class, 'IdChecklist', 'IdChecklist');
    }




}

