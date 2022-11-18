<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelBase extends Model {

    // public $timestamps = false;

    protected $connection = 'sqlsrv';

    // protected $dateFormat = 'd-m-Y H:i';
    protected $dateFormat = 'Y-m-d H:i'; // ingles
}
