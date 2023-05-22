<?php

return [
    'name'      => 'Almacen',
    'sisgalen'  => [
        'id_module'     => 2007,
        'key'           => 'ALM',
        'sub_modules_keys'   => [
            'almacen'      => 'ALMALM',
            'inventario'   => 'ALMINV',
            'ingresos'     => 'ALMING',
            'solicitudes'  => 'ALMSOL',
            'movimientos'  => 'ALMMOV',
            'saldos'       => 'ALMSAL',
        ]
    ],
    'pagination' => [
        'per_page'   => 10
    ]
];
