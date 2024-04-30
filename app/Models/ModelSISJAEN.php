<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ModelSISJAEN extends Model {

    public $timestamps = false;

    protected $connection = 'sisjaen';

    // protected $dateFormat = 'd-m-Y H:i';    // prod
    // protected $dateFormat = 'Y-m-d H:i';    // dev

    public function getDateFormat()
    {
        return env('DEV_SISJAEN_DATETIME_FORMAT', 'd-m-Y H:i');
    }

    public static function tableName()
    {
        return with(new static)->getTable();
    }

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

    public function scopeWithoutAccents2($query, ...$columns)
    {
        $sql = '*';

        foreach ($columns as $column) {
            $parts =  explode(' as ', $column);
            $colName = trim($parts[0]);
            $colAlias = isset($parts[1])? trim($parts[1]): $colName;
            $sql .= ", $colName COLLATE SQL_Latin1_General_CP1251_CS_AS as $colAlias";
        }

        return $query->selectRaw($sql);
    }

    public function scopeWithoutAccentsColumn($query, $column)
    {
        return $query->selectRaw("$column COLLATE SQL_Latin1_General_CP1251_CS_AS as $column");
    }

    public function scopeWhereWithoutAccents($query, $column, $operator = null, $value = null, $boolean = 'and')
    {
        return $query->where(DB::raw("$column COLLATE SQL_Latin1_General_CP1251_CS_AS"), $operator, $value, $boolean);
    }

}
