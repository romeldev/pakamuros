<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelSIGH extends Model {

    public $timestamps = false;

    protected $connection = 'sigh';

    // protected $dateFormat = 'd-m-Y H:i';
    protected $dateFormat = 'Y-m-d H:i'; // DB: esta en español
}
