<?php

namespace App\Traits;

use App\SIGH\Models\Common\Auditoria;

trait UpdateColumn
{
    public function updateColumn($data=[])
    {
        $conn = $this->openConn();

        $table = $this->getTable();

        $colNames = array_map(function($item, $key){
            return $key.' = ?';
            // return $key.' = '.$item;
        }, $data, array_keys($data));


        $columns = implode(', ', $colNames);

        $params = array_values($data);

        $sql = "UPDATE {$table} SET $columns";

        // dd($sql);

        dd($sql, $params);

        $stmt = sqlsrv_query($conn, $sql);
 
        if ($stmt === false) {
            $this->closeConn($conn);
            die(print_r(sqlsrv_errors(), true));
        }

        $this->closeConn($conn);
        return true;
    }

    public function openConn()
    {
        $config = $this->getConnection()->getConfig();

        // Configuración de la conexión a la base de datos
        $serverName = $config['host'];
        $connectionOptions = array(
            "Database" => $config['database'],
            "Uid" => $config['username'],
            "PWD" => $config['password'],
        );
        $conn = sqlsrv_connect($serverName, $connectionOptions);

        if ($conn === false) {
            die(print_r(sqlsrv_errors(), true));
        }

        return $conn;
    }

    public function closeConn()
    {

    }
}
