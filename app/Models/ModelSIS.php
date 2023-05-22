<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelSIS extends Model {

    public $timestamps = false;

    protected $connection = 'sis';

    protected $dateFormat = 'd-m-Y H:i';
}
