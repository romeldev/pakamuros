<?php

namespace Modules\ArchivoClinico\Models;


class FTPReader
{
    protected $dir;
    protected $type;
    protected $name;
    protected $size;
    protected $date;
    protected $time;

    public function __construct($dir, $type, $name, $size, $date, $time)
    {
        $this->dir = $dir;
        $this->type = $type;
        $this->name = $name;
        $this->size = $size;
        $this->date = $date;
        $this->time = $time;
    }


}
