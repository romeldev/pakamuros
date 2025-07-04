<?php

namespace Modules\Susalud\Models;

class WsException extends ModelSusalud {

    protected $table = 'SUSALUD_SSTM_WS_EXCEPTION';

    protected $fillable = [
        'CO_ERRWS',
        'DE_ERRWS',
        'DE_ERRUS',
        'DE_ESTADO',
    ];

    protected $casts = [];

}
