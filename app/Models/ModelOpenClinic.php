<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelOpenClinic extends Model {

    public $timestamps = false;

    protected $connection = 'openclinic';

    public static function tableName()
    {
        return with(new static)->getTable();
    }
}
