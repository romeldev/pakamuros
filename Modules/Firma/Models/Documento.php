<?php

namespace Modules\Firma\Models;

use App\Models\ModelBase;
use App\Traits\UpdateColumn;
use Illuminate\Support\Facades\DB;
use PDO;

class Documento extends ModelBase {

    Use UpdateColumn;

    protected $table = 'FirmaDocumentos';

    protected $primaryKey = 'IdDocumento';

    public $timestamps = false;

    protected $fillable = [
        'FechaCreacion',
        'FechaActualizacion',
        'Original',
        'Firmado',
        'DocumentableId',
        'DocumentableType',
    ];

    protected $casts = [
        'FechaCreacion' => 'datetime',
        'FechaActualizacion' => 'datetime',
        // 'Original' => 'binary',
        // 'DocumentableId' => 'integer',
        // 'DocumentableType' => 'string',
    ];

    public function paquete()
    {
        return $this->belongsTo(Paquete::class, 'IdPaquete', 'IdPaquete');
    }

    // documentable
    public function documentable()
    {
        return $this->morphTo(null, 'DocumentableType', 'DocumentableId');
    }

    public function saveBinary2($colum, $value)
    {
        $table = $this->getTable();

        $primaryKey = $this->getKeyName();

        $db = DB::getPdo();
        $sql = "UPDATE $table SET $colum = :$colum WHERE $primaryKey = :$primaryKey";
        $stmt = $db->prepare($sql);
        $stmt->bindValue($primaryKey, $this->attributes[$primaryKey], PDO::PARAM_INT);
        $stmt->bindValue($colum, $value, PDO::PARAM_LOB);
        $stmt->execute();
        $this->attributes[$colum] = $value;
        // $this->refresh();
    }

    public function saveBinary($colum, $value)
    {
        $conn = $this->openConn();
        $table = $this->getTable();
        $pk = $this->getKeyName();
        $pkValue = $this->attributes[$pk];

        // Query para insertar el archivo PDF en la base de datos
        $sql = "UPDATE $table SET $colum = CONVERT(VARBINARY(MAX), ?) WHERE $pk = $pkValue";
        $params = [$value];
        $stmt = sqlsrv_query($conn, $sql, $params);

        if ($stmt === false) {
            die(print_r(sqlsrv_errors(), true));
        }

        // Cerrar la conexión
        sqlsrv_close($conn);
        $this->attributes[$colum] = $value;
    }

    public function openConn()
    {
        $config = $this->getConnection()->getConfig();

        $serverName = $config['host'];

        $connectionOptions = [
            "Database" => $config['database'],
            "Uid" => $config['username'],
            "PWD" => $config['password']
        ];

        $conn = sqlsrv_connect($serverName, $connectionOptions);

        if ($conn === false) {
            die(print_r(sqlsrv_errors(), true));
        }

        return $conn;
    }
}
