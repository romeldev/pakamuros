<?php

return [
    'bridge' => env('SIS_FILIACION_BRIDGE', 'http://172.16.100.61:8000/api/fetch/sis'),
    'user' => env('SIS_FILIACION_USER', 'HOSVES'),
    'pass' => env('SIS_FILIACION_PASS', 'Y5XimkZq47'),
    'dni' => env('SIS_FILIACION_DNI', '42275765'),

    'fua' => [
        'canal' => env('SIS_FUA_CANAL'),
        'usuario' => env('SIS_FUA_USUARIO'),
        'autorizacion' => env('SIS_FUA_AUTORIZACION'),
        'webservice' => env('SIS_FUA_WEBSERVICE'),
        'password_zip' => env('SIS_FUA_PASSWORD_ZIP'),
    ]
];