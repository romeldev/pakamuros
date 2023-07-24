<?php

namespace Modules\Laboratorio\Models;

use App\Models\OrdenLaboratorio;
use Illuminate\Database\Eloquent\Model;
use Aranyasen\HL7\Message;

class Hl7Interface extends Model
{
    public $table = 'hl7_interface';

    protected $fillable = [
        'device',
        'facility',
        'message',
        'processed',
    ];

    protected $casts = [
        'processed' => 'boolean',
    ];

    public function scopePending($query)
    {
        return $query->where('processed', false);
    }

    public function getDeviceIdenAttribute()
    {
        return $this->device . '_' . $this->facility;
    }

    public function process(){
        $msg = new Message($this->message);
        $deviceIden = $this->deviceIden;
        $obr = $msg->getFirstSegmentInstance('OBR');
        $idOrden = $obr->getField(2);
        if (trim($idOrden) != ''){
            $orden = OrdenLaboratorio::find($idOrden);
        }
    }

    public static function processPending()
    {
        $pending = self::pending()->get();

        foreach ($pending as $hl7) {
            $hl7->process();
        }
    }
}
