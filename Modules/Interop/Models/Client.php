<?php

namespace Modules\Interop\Models;

use Laravel\Passport\Client as PassportClient;;

class Client extends PassportClient
{
    public function getDateFormat()
    {
        return env('DEV_EXT_DATETIME_FORMAT', 'd-m-Y H:i');
    }
}
