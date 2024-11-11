<?php

namespace Modules\Center\Models;

use App\Models\ModelBase;
use Modules\Center\Services\FuaServiceJson;
use Modules\SISPRO\Models\Fua;

class FuaJson extends ModelBase
{
    protected $table = 'SISJAEN.dbo.FuasJson';

    protected $primaryKey = 'IdFuaJson';

    const STATUS_LOCAL = 'L';

    const STATUS_SENT = 'E';

    const STATUS_RECEIVED = 'R';

    const CREATED_AT = 'CreatedAt';

    const UPDATED_AT = 'UpdatedAt';

    protected $fillable = [
        'IdFua',
        'Payload',
        'Status',
        'Guid',
        'ResponseCode',
        'ResponsePayload',
        'SentAt',
        'StatusCheckedAt',
        'StatusPayload',
    ];

    protected $casts = [
        'IdFua' => 'integer',
        'Payload' => 'array',
        'Status' => 'string',
        'Guid' => 'string',
        'ResponseCode' => 'string',
        'ResponsePayload' => 'array',
        'SentAt' => 'datetime',
        'StatusCheckedAt' => 'datetime',
        'StatusPayload' => 'array',
    ];

    public function Fua()
    {
        return $this->belongsTo(Fua::class, 'IdFua', 'IdFua')->withDefault();
    }

    public static function generate(Fua $fua): FuaJson
    {
        $fuaService = new FuaServiceJson();
        $fuaService->setFua($fua);
        $payload = $fuaService->build();

        $fuaJson = FuaJson::where('IdFua', $fua->IdFua)->first();

        if($fuaJson == null) {
            $fuaJson = new FuaJson();
            $fuaJson->IdFua = $fua->IdFua;
        }

        $fuaJson->Payload = $payload;
        $fuaJson->Status = self::STATUS_LOCAL;
        $fuaJson->Status = null;
        $fuaJson->ResponseCode = null;
        $fuaJson->ResponsePayload = null;
        $fuaJson->SentAt = null;
        $fuaJson->StatusCheckedAt = null;
        $fuaJson->StatusPayload = null;
        $fuaJson->save();

        return $fuaJson;
    }

    public function send()
    {
        $fuaService = new FuaServiceJson();
        $response = $fuaService->send($this->Payload);
        $responsePayload = $response->json();
        $guid = $response['data']['guid']?? null;
        $responseCode = $response->status();

        if($guid) {
            $this->SentAt = now();
            $this->ResponseCode = $responseCode;
            $this->ResponsePayload = $responsePayload; 
            $this->save(); 
        }


        return $this;
    }
}
