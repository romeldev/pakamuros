<?php

namespace Modules\General\Models;

use App\Models\ModelBase;

class TransactionDB extends ModelBase {

    protected $table = 'TransactionsView';
    protected $primaryKey = 'IdSession';
    public $timestamps = false;

    protected $fillable = [
        'IdSession',
        'HostName',
        'LoginName',
        'IdTransaction',
        'TransactionName',
        'TransactionBeginTime',
        'IdDataBase',
        'DataBaseName',
        'QueryText'
    ];
}
