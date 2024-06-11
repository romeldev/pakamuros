<?php

namespace Modules\HL7\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Paciente;
use Aranyasen\HL7\Message;
use Aranyasen\HL7\Segment;
use Modules\SISPRO\Models\Maestra\Sexo;

class ADT extends Hl7Message
{

    public static function build($data): Message
    {
        $msgType =$data['MsgType'];
        $hl7Msg = ADT::create(['Type' => "ADT_$msgType"]);
        // INIT HL7 MESSAGE
        $conf['SEGMENT_SEPARATOR'] = "\n\r";
        $msg = new Message(null, $conf);
        //BUILD SEGMENTS
        $msh = self::buildMSH("ADT_$msgType", $hl7Msg->id());
        $evn = self::buildEVN("$msgType");
        $pid = self::buildPID($data['IdPaciente']);

        $msg->addSegment($msh);
        $msg->addSegment($evn);
        $msg->addSegment($pid);
        return $msg;
    }

    public static function buildPID($idPaciente): Segment
    {
        $pac = Paciente::find($idPaciente);
        if (!$pac)  throw new \Exception("Paciente no encontrado");
        $pid = new Segment('PID');
        $pid->setField(1, $pac->NroHistoriaClinica);
        $pid->setField(2, $pac->NroDocumento);
        $pid->setField(3, $pac->NroHistoriaClinica);
        $pid->setField(4, $pac->IdPaciente);
        $names = str_replace(' ', '^', $pac->ApellidosNombres);
        $pid->setField(5, substr($names, 0, 48));
        $pid->setField(7, $pac->FechaNacimiento->format('Ymd'));
        $pid->setField(8, $pac->IdTipoSexo == Sexo::MASCULINO ? 'M' : 'F');
        $pid->setField(10, substr($pac->etnia->desetni, 0, 80));
        $pid->setField(11, substr($pac->DireccionDomicilio, 0, 106));
        $pid->setField(13, $pac->TelefonoDomicilio);
        $pid->setField(15, substr($pac->idioma->Lengua, 0, 60));
        $pid->setField(16, $pac->estadoCivil->CodigoHL7);

        return $pid;
    }
}
