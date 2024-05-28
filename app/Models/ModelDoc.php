<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelDoc extends Model {

    public $timestamps = false;

    protected $connection = 'doc';

    protected $dateFormat = 'd-m-Y H:i:s.v';

    public static function tableName()
    {
        return with(new static)->getTable();
    }
}
