<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelSISPRO extends Model {

    public $timestamps = false;

    protected $connection = 'sispro';

    protected $dateFormat = 'd-m-Y H:i';

    public static function tableName()
    {
        return with(new static)->getTable();
    }
}
