<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class ItemChecklist extends ModelBase {

    use \Awobaz\Compoships\Compoships;

    protected $table = 'cqx_item_checklist';

    protected $primaryKey = 'IdItem';

    public $timestamps = false;
    

    protected $fillable = [
        'Nombre',
        'Estado',
        'IdSeccion',
        'IdChecklist',

    ];

    protected $casts = [
        'IdSeccion' => 'integer',
        'IdChecklist' => 'integer',
   
    ];
    public function seccion()
    {
        return $this->belongsTo(SeccionChecklist::class, 'IdSeccion', 'IdSeccion')->withDefault();
    }
  


    public function subitems()
    {
        return $this->hasMany(SubitemsChecklist::class, 'IdItem', 'IdItem');
    }


    public function saveData($request)
    {
        $this->Nombre = $request->Nombre;
        $this->Estado = $request->Estado;
        $this->IdSeccion = $request->IdSeccion;
        $this->IdChecklist = $request->IdChecklist;
    
        $this->save();
        return $this;
    }

}

