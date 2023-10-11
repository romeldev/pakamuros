<?php

namespace App\SIGH\Models\Common;

use Illuminate\Database\Eloquent\Model;

class ModelEXT extends Model {

    public $timestamps = false;

    // protected $connection = 'sqlsrv_sigh_externa';
    protected $connection = 'sigh_ext';

    protected $dateFormat = 'd-m-Y H:i';

    public static function tableName()
    {
        return with(new static)->getTable();
    }
}
