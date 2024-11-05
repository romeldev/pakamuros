<?php

namespace Modules\HL7\Models;

use App\SIGH\Models\Common\Atencion;
use Aranyasen\HL7\Message;
use Modules\Common\Models\Parametro;

class ADT extends Hl7Message
{

    public static function build($event = 'A01',$idPaciente ,$idCuenta = null, bool $regenerar = false): Hl7Message
    {
        $address = Parametro::findKey('Novarad.ADTHost');
        $adt = ADT::where('IdCuenta', $idCuenta)->Activo()->first();
        if ($adt && !$regenerar) return $adt;
        if ($adt && $regenerar) {
            $adt->Estado = false;
            $adt->save();
        };
        $pac = \App\SIGH\Models\Common\Paciente::where('IdPaciente', $idPaciente)->first();
        if (!$pac)  throw new \Exception("Paciente no encontrado");
        $hl7Msg = ADT::create([
            'Type' => "ADT",
            'Event' => $event,
            'DestAddress' => $address,
            'IdPaciente' => $idPaciente,
            'IdCuenta' => $idCuenta
        ]);
        $ate = Atencion::where('IdCuentaAtencion', $idCuenta)->first();
        if (!$ate)  throw new \Exception("Atención no encontrada");

        $pac = $ate->paciente;
        // INIT HL7 MESSAGE
        $conf['SEGMENT_SEPARATOR'] = "\r";
        $msg = new Message(null, $conf);
        //BUILD SEGMENTS
        $msh = self::buildMSH("ADT^$event", $hl7Msg->idValue());
        $msg->addSegment($msh);

        $evn = self::buildEVN("ADT");
        $msg->addSegment($evn);

        $pid = self::buildPID($pac);
        $msg->addSegment($pid);

        $pv1 = self::buildPV1($ate);
        $msg->addSegment($pv1);


        $al1Segments = self::buildAL1($pac);
        foreach ($al1Segments as $al1) {
            $msg->addSegment($al1);
        }

        $hl7Msg->saveMessage($msg);

        return $hl7Msg;
    }
}
