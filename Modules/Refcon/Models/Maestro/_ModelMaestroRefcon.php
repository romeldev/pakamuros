<?php
namespace Modules\Refcon\Models\Maestro;

use Illuminate\Database\Eloquent\Model;

class _ModelMaestroRefcon extends Model {

    protected $connection = 'sqlsrv';

    protected $primaryKey = 'Codigo';

    protected $keyType = 'string';

    public $incrementing = false;

    public $timestamps = false;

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
}
