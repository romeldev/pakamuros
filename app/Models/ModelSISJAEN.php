<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelSISJAEN extends Model {

    // public $timestamps = false;

    protected $connection = 'sqlsrv';

    // protected $dateFormat = 'd-m-Y H:i';
    // protected $dateFormat = 'Y-m-d H:i'; // ingles  (dev)
    // protected $dateFormat = 'd-m-Y H:i'; // español (prod)

    public function getDateFormat()
    {
        return env('DEV_EXT_DATETIME_FORMAT', 'd-m-Y H:i');
    }

    public static function tableName()
    {
        return with(new static)->getTable();
    }

    public function idValue(){
        $primaryKey = $this->getKeyName();
        return $this->$primaryKey;
    }
}
