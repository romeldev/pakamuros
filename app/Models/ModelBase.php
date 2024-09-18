<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelBase extends Model {

    // public $timestamps = false;

    protected $connection = 'sqlsrv';

    // protected $dateFormat = 'd-m-Y H:i';
    // protected $dateFormat = 'Y-m-d H:i'; // ingles  (dev)
    // protected $dateFormat = 'd-m-Y H:i'; // español (prod)

     /**
     * Scope a query to only include records without special characters.
     * @param args
     * @return query
     */
    public function scopeWithoutAccents($query, ...$columns)
    {
        $sql = '*';

        foreach ($columns as $column) {
            $sql .= ", $column COLLATE SQL_Latin1_General_CP1251_CS_AS as $column";
        }

        return $query->selectRaw($sql);
    }

    public function getDateFormat()
    {
        return env('DEV_EXT_DATETIME_FORMAT', 'd-m-Y H:i');
    }

    public static function tableName()
    {
        return with(new static)->getTable();
    }

    public function idValue(){
        $primaryKey = $this->getKeyName();
        return $this->$primaryKey;
    }
}
