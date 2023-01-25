<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelSIGH extends Model {

    public $timestamps = false;

    protected $connection = 'sigh';

    // protected $dateFormat = 'd-m-Y H:i';    // prod
    // protected $dateFormat = 'Y-m-d H:i';    // dev

    public function getDateFormat()
    {
        return env('DEV_SIGH_DATETIME_FORMAT', 'd-m-Y H:i');
    }

    public static function tableName()
    {
        return with(new static)->getTable();
    }
}
