<?php

namespace Modules\HL7\Models;

use App\SIGH\Models\Common\Atencion;
use Aranyasen\HL7\Message;
use Modules\Common\Models\Parametro;

class ADT extends Hl7Message
{
    const EVENT_ADMIT = 'A01';
    const EVENT_REGISTER = 'A04';
    const EVENT_PREADMIT = 'A05';
    const EVENT_UPDATE = 'A08';
    const EVENT_MERGE = 'A18';
    const EVENT_UPDATE_PERSON_INF = 'A31';

    public static function build($idPaciente, $idCuenta = null, $event = 'A01',  bool $regenerar = true): Hl7Message
    {
        $address = Parametro::findKey('Novarad.ADTHost');
        $query = ADT::where('IdPaciente', $idPaciente)->Activo();
        if ($idCuenta) $query->where('IdCuenta', $idCuenta);
        $adt = $query->first();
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
        if ($idCuenta) {
            $ate = Atencion::where('IdCuentaAtencion', $idCuenta)->first();
            if (!$ate)  throw new \Exception("Atención no encontrada");
        }

        // INIT HL7 MESSAGE
        $conf['SEGMENT_SEPARATOR'] = "\r";
        $msg = new Message(null, $conf);
        //BUILD SEGMENTS
        $msh = self::buildMSHSegment("ADT^$event", $hl7Msg->idValue());
        $msg->addSegment($msh);

        $evn = self::buildEVNSegment("ADT");
        $msg->addSegment($evn);

        $pid = $hl7Msg->PIDSegment();
        $msg->addSegment($pid);

        $pv1 = $hl7Msg->PV1Segment();
        $msg->addSegment($pv1);

        $al1Segments = $hl7Msg->buildAL1Segments();
        foreach ($al1Segments as $al1) {
            $msg->addSegment($al1);
        }

        $hl7Msg->saveMessage($msg);

        return $hl7Msg;
    }
}
