<?php

namespace Modules\Hospitalizacion\Http\Controllers;


class HelperController
{
    public static function response($status = 200, $message = '',$data = array())
    {
        return ["status" => $status, "message" => $message, "data" => $data];
    }
}
