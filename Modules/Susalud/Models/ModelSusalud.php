<?php
namespace Modules\Susalud\Models;

use Illuminate\Database\Eloquent\Model;

class ModelSusalud extends Model {

    protected $connection = 'sqlsrv';

    // protected $dateFormat = 'd-m-Y H:i';

    protected $primaryKey =  'ID';

    public $timestamps = true;

    const CREATED_AT = 'CREATED_AT';

    const UPDATED_AT = 'UPDATED_AT';

    public static function tableName()
    {
        return with(new static)->getTable();
    }

    // public function getTable()
    // {
    //     return  'SUSALUD_' . $this->table;
    // }
}
