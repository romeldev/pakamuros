<?php
namespace app\Modules\ConsultaExterna\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\ConsultaExterna\Models\Common\persona;

class ModelConsultaExterna extends Model{
    public $timestamps = false;
    protected $connection = 'sigh';
    /*
    public function getDateFormat()
    {
        return env('DEV_SIGH_DATETIME_FORMAT', 'd-m-Y H:i');
    }

    public static function tableName()
    {
        return with(new static)->getTable();
    }*/

}


?>