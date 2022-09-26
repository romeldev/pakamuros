<?php

namespace App\SIGH\SIGHCommon;

use Illuminate\Database\Eloquent\Model;

class ModelSIGH extends Model {
    public $timestamps = false;
    protected $connection = 'sqlsrv_sigh';

    protected $dateFormat = 'd-m-Y H:i';
}