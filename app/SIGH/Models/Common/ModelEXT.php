<?php

namespace App\SIGH\Models\Common;

use Illuminate\Database\Eloquent\Model;

class ModelEXT extends Model {

    public $timestamps = false;

    protected $connection = 'sqlsrv_sigh_externa';

<<<<<<< HEAD
    // protected $dateFormat = 'd-m-Y H:i';


=======
    protected $dateFormat = 'd-m-Y H:i';

    public static function tableName()
    {
        return with(new static)->getTable();
    }
>>>>>>> d87789dd13b8195098de718508e9f660f37495cf
}
