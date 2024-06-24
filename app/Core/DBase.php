<?php

namespace App\Core;

class DBase
{
    protected $path;

    protected $db;

    protected $mode;

    protected $headers = [];

    protected $headersLoaded = false;

    const MODE_READ = 0;
    const MODE_WRITE = 1;
    const MODE_READ_WRITE = 2;

    const TYPE_DBASE = 3;
    const TYPE_FOXPRO = 48;

    public function __construct($path)
    {
        $this->path = $path;
    }

    public function open($mode=2)
    {
        $this->mode = $mode;
        $this->db = \dbase_open($this->path, $mode);
    }

    public function close() {
        if($this->db) {
            \dbase_close($this->db);
        }
    }

    public function create($fields=[], $type=self::TYPE_DBASE)
    {
        if($this->path) {
            // if(!file_exists($this->path)) {
                $this->db = \dbase_create($this->path, $fields, $type);
                $this->mode = self::MODE_READ_WRITE;
            // }else {
                // throw new \Exception('File already exists');
            // }
        }else {
            throw new \Exception('Path is not set');
        }
    }

    public function getHeaders()
    {
        if($this->db) {
            $this->headers = \dbase_get_header_info($this->db);
            $this->headersLoaded = true;
        }

        return $this->headers;
    }

    public function getRecord($index, $withNames=true, $deletes=false)
    {
        $record = null;
        if($this->db) {
            if($withNames) {
                $record =  \dbase_get_record_with_names($this->db, $index);
                if(!$deletes) {
                    unset($record['deleted']);
                }
            }else {
                $record = \dbase_get_record($this->db, $index);
            }
        }
        return $record;
    }

    public function getNumFields()
    {
        if($this->db){
            return \dbase_numfields($this->db);
        }
    }

    public function getNumRecords()
    {
        if($this->db){
            return \dbase_numrecords($this->db);
        }
    }

    public function addRecord($data)
    {
        if($this->db && ($this->mode == self::MODE_WRITE || $this->mode == self::MODE_READ_WRITE)) {
            $flattenData = $this->flattenAssociativeRecord($data);
            return \dbase_add_record($this->db, $flattenData);
        }else {
            return false;
        }
    }

    public function deleteRecord($index)
    {
        if($this->db && ($this->mode == self::MODE_WRITE || $this->mode == self::MODE_READ_WRITE)) {
            return \dbase_delete_record($this->db, $index);
        }else {
            return false;
        }
    }

    public function flattenAssociativeRecord($data)
    {
        if(!$this->headersLoaded){
            $this->getHeaders();
        }

        $flattenData = [];

        foreach($this->headers as $key => $header) {
            $flattenData[$key] = isset($data[$header['name']]) ? $data[$header['name']] : null;
        }

        return $flattenData;
    }
    
}