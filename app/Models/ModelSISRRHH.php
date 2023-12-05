<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;


class ModelSISRRHH extends Model
{
    public $timestamps = false;
    protected $connection = 'sis_rrhh';
    protected $dateFormat = 'd-m-Y H:i';
     
    public function getDateFormat()
    {
        return env('DEV_SIGH_DATETIME_FORMAT', 'd-m-Y H:i');
    }

    public static function tableName()
    {
        return with(new static)->getTable();
    }
}
