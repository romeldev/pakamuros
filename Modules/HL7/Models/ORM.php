<?php

namespace Modules\HL7\Models;

use App\SIGH\Models\Common\Atencion;
use Aranyasen\HL7\Message;
use Modules\Common\Models\Parametro;

class ORM extends Hl7Message
{

    public static function build(int $idCuenta, int $idReceta, int $idItem, $hl7Type, $event = 'O01', bool $regenerar = false): Hl7Message
    {
        $address = Parametro::findKey('Novarad.ORMHost');
        $orm = ORM::whereRecetaItem($idReceta, $idItem)->Activo()->first();
        if ($orm && !$regenerar) return $orm;
        if ($orm && $regenerar) {
            $orm->Estado = false;
            $orm->save();
        };
        $ate = Atencion::where('IdCuentaAtencion', $idCuenta)->first();
        if (!$ate)  throw new \Exception("Atención no encontrada");

        $recetasServ = $ate->recetasServ()
            ->with(['detalles' => function ($query) use ($idItem) {
                $query->where('idItem', $idItem);
            }])
            ->whereHas('detalles', function ($query) use ($idItem) {
                $query->where('idItem', $idItem);
            })
            ->where('idReceta', $idReceta)
            ->get();
        $obrSegments = [];
        foreach ($recetasServ as $key => $receta) {
            $temps = self::buildOBRSegments($key + 1, $ate, $receta, $hl7Type);
            foreach ($temps as $key => $row) {
                $obrSegments[] = $row;
            }
        }

        $hl7Msg = Hl7Message::create([
            'Type' => "ORM",
            "Event" => $event,
            'DestAddress' => $address,
            'IdPaciente' => $ate->IdPaciente,
            'IdCuenta' => $idCuenta,
            'IdReceta' => $idReceta,
            'IdItem' => $idItem,
            'FillerOrderNumber' => "$idReceta" . "$idItem"
        ]);

        // INIT HL7 MESSAGE
        $conf['SEGMENT_SEPARATOR'] = "\r";
        $msg = new Message(null, $conf);
        //BUILD SEGMENTS
        $msh = self::buildMSHSegment("ORM^$event", $hl7Msg->idValue());
        $msg->addSegment($msh);

        $pid = $hl7Msg->PIDSegment();
        $msg->addSegment($pid);

        $pv1 = $hl7Msg->PV1Segment();
        $msg->addSegment($pv1);

        $ocr = self::buildORCSegment($ate);
        $msg->addSegment($ocr);

        foreach ($obrSegments as $key => $row) {
            $msg->addSegment($row);
        }

        $hl7Msg->saveMessage($msg);

        return $hl7Msg;
    }
}
