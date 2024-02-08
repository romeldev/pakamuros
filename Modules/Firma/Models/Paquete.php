<?php

namespace Modules\Firma\Models;

use App\Models\ModelBase;

class Paquete extends ModelBase {

    protected $table = 'FirmaPaquetes';

    protected $primaryKey = 'IdPaquete';

    public $timestamps = false;

    protected $fillable = [
        'Token',
        'Payload',
    ];

    protected $casts = [
        'Payload' => 'array',
    ];

    public function documentos()
    {
        return $this->hasMany(Documento::class, 'IdPaquete','IdPaquete');
    }
}
