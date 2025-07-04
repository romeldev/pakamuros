<?php

namespace Modules\Susalud\Models\Catalogo;

use Modules\Susalud\Models\ModelSusalud;

class ErrorSolicitud extends ModelSusalud {

    protected $table = 'SUSALUD_SSTM_ERROR_SOLICITUD';

    protected $fillable = [
        'CO_ERRORCODE',
        'CO_ERRORTIPO',
        'DE_ERRORACRE',
        'DE_ERRORUSER',
        'DE_ESTADO',
    ];

    protected $casts = [];

}
