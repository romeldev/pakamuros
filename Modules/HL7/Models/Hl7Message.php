<?php

namespace Modules\HL7\Models;

use App\Models\ModelBase;
use Aranyasen\HL7\Message;
use Aranyasen\HL7\Segment;

class Hl7Message extends ModelBase
{
    protected $table = "HL7Messages";
    protected $primaryKey = 'IdMessage';

    protected $fillable = [
        'Type',
        'Message',
        'OriAddress',
        'DestAddress',
    ];

    public static function buildMSH($type, $id): Segment
    {
        $conf = config('hl7');
        $msh = new Segment('MSH');
        $msh->setField(1, $conf['field_separator']);
        $msh->setField(2, $conf['encoding_chars']);
        $msh->setField(3, $conf['sending_application']);
        $msh->setField(4, $conf['sending_facility']);
        $msh->setField(7, date('YmdHis'));
        $msh->setField(9, $type);
        $msh->setField(10, $id);
        $msh->setField(11, "P");
        $msh->setField(12, $conf['version']);
        return $msh;
    }

    public static function buildEVN($type): Segment
    {
        $evn = new Segment('EVN');
        $evn->setField(1, $type);
        $evn->setField(2, date('YmdHis'));
        return $evn;
    }
}
