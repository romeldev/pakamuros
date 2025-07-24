<?php

namespace Modules\Susalud\Models;

class Transaccion extends ModelSusalud {

    protected $table = 'SUSALUD_TRANSACCIONES';

    const CODE_278_CON_ENT_VINC = '278_CON_ENT_VINC';
    const CODE_278_RES_ENT_VINC = '278_RES_ENT_VINC';

    const CODE_270_REGAFI = '270_REGAFI';
    const CODE_271_REGAFI = '271_REGAFI';

    const CODE_270_CON_ASE = '270_CON_ASE';
    const CODE_271_CON_NOM = '271_CON_NOM';
    const CODE_271_CON_COD = '271_CON_COD';

    const CODE_271_SOL_AUT = '271_SOL_AUT';
    const CODE_977_RES_AUT = '977_RES_AUT';

    const CODE_271_LOGACRE_INSERT = '271_LOGACRE_INSERT';
    const CODE_271_LOG_ACRE_INSERT = '271_LOG_ACRE_INSERT';

    protected $fillable = [
        'REQ_CODE',
        'REQ_BEAN',
        'REQ_XML',

        'RES_CODE',
        'RES_BEAN',
        'RES_XML',

        'ERROR',
        'ATTEMPT_AT',
    ];

    protected $casts = [
        'REQ_BEAN' => 'array',
        'RES_BEAN' => 'array',
        'ATTEMPT_AT' => 'datetime',
    ];


    public function getCorrelativeAttribute(): string
    {
        return str_pad($this->ID, 9, '0', STR_PAD_LEFT);
    }

}
