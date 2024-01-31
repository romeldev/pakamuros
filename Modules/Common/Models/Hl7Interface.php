<?php

namespace Modules\Common\Models;

use App\Models\OrdenLaboratorio;
use Illuminate\Database\Eloquent\Model;
use Aranyasen\HL7\Message;
use Aranyasen\HL7\Segment;
use Illuminate\Support\Facades\Http;
use phpDocumentor\Reflection\Types\Self_;

class Hl7Interface extends Model
{
    public $table = 'hl7_interface';

    protected $fillable = [
        'address',
        'app',
        'facility',
        'message',
        'processed',
        'error'
    ];

    protected $casts = [
        'processed' => 'boolean',
    ];

    public function scopePending($query)
    {
        return $query->where('processed', false);
    }

    public function getAppIdenAttribute()
    {
        return $this->app . '_' . $this->facility;
    }

    public function getTypeAttribute()
    {
        $msg = new Message($this->message);
        $msh = $msg->getFirstSegmentInstance('MSH');
        return $msh->getField(9);
    }

    public function process()
    {
        $msg = new Message($this->message);
        $appIden = $this->appIden;
        $obr = $msg->getFirstSegmentInstance('OBR');
        $idOrden = $obr->getField(2);
        if (trim($idOrden) != '') {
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

    public static function defaultMSH(): Segment
    {
        $msh = new Segment('MSH');
        $msh->setField(1, '|');
        $msh->setField(2, '^~\&');
        $msh->setField(6, date('YmdHis'));
        $msh->setField(9, 'ACK');
        return $msh;
    }

    public function buildMSHResponse(Segment $msh, $type = 'ACK'): Segment
    {
        $build = Self::defaultMSH();
        $build->setField(3, $msh->getField(5));
        $build->setField(4, $msh->getField(6));
        $build->setField(5, $msh->getField(3));
        $build->setField(6, $msh->getField(4));
        $build->setField(7, $msh->getField(7));
        $build->setField(8, $msh->getField(8));
        $build->setField(9, $type);
        $build->setField(10, $msh->getField(10));
        $build->setField(11, $msh->getField(11));
        $build->setField(12, $msh->getField(12));
        $build->setField(13, $msh->getField(13));
        $build->setField(14, $msh->getField(14));
        $build->setField(15, $msh->getField(15));
        $build->setField(16, $msh->getField(16));
        $build->setField(17, $msh->getField(17));
        $build->setField(18, $msh->getField(18));
        $build->setField(19, $msh->getField(19));
        $build->setField(20, "");
        $build->setField(21, "");
        $build->setField(22, "");

        return $build;
    }

    public function generateACKOk($type = 'ACK'): Message
    {
        $msg = new Message($this->message);
        $msh = $msg->getFirstSegmentInstance('MSH');
        $mshResp = $this->buildMSHResponse($msh, $type);
        $conf['SEGMENT_SEPARATOR'] = "\n\r";
        $ack = new Message(null, $conf);
        $ack->addSegment($mshResp);
        $ack->addSegment(new Segment('MSA', [
            'AA',
            $msh->getField(9),
            'Message accepted',
            '',
            '',
            '0',
            ''
        ]));

        return $ack;
    }

    public function generateAckReject(): Message
    {
        $msg = new Message($this->message);
        $msh = $msg->getFirstSegmentInstance('MSH');
        $mshResp = $this->buildMSHResponse($msh);
        $conf['SEGMENT_SEPARATOR'] = "\n\r";
        $ack = new Message(null, $conf);
        $ack->addSegment($mshResp);
        $ack->addSegment(new Segment('MSA', [
            'AR',
            $msh->getField(9),
            'Unsupported message type',
            '',
            '',
            '200',
            ''
        ]));

        return $ack;
    }

    public function sendRequest(){
        $res = Http::post("http://192.168.27.147:5007", [
            'message' => $this->message,
            'address' => $this->address,
        ]);
        dd($res->body());
        if($res->successful()){
            return $res;
        }
    }
}
