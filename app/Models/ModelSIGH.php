<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelSIGH extends Model {
    
    public $timestamps = false;

    protected $connection = 'sqlsrv_sigh';

    protected $dateFormat = 'd-m-Y H:i';
}