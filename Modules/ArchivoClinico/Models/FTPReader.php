<?php

namespace Modules\ArchivoClinico\Models;

use Awobaz\Compoships\Database\Eloquent\Model;
use Carbon\Carbon;

class FTPReader extends Model
{
    protected $dir;
    protected $type;
    protected $name;
    protected $modify;

    public function __construct($reader, $root_dir)
    {
        $this->name = $reader['name'];
        $this->dir = $root_dir . '/' . $this->name;
        $this->type = $reader['type'];
        $this->modify = Carbon::createFromFormat('YmdHis.u', $reader['modify'])->format('Y-m-d H:i:s');
    }

    public function getDir()
    {
        return $this->dir;
    }

    public function getType()
    {
        return $this->type;
    }

    public function getName()
    {
        return $this->name;
    }

    public function getDate()
    {
        return $this->modify;
    }

    public function toArray()
    {
        return [
            'dir' => $this->dir,
            'type' => $this->type,
            'name' => $this->name,
            'date' => $this->modify,
        ];
    }

    // public function toJson()
    // {
    //     return json_encode($this->toArray());
    // }

    public function __toString()
    {
        return $this->toJson();
    }

    public function is_dir()
    {
        return $this->type == 'dir';
    }

    public function is_file()
    {
        return $this->type == 'file';
    }
}
