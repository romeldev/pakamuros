<?php

namespace Modules\HL7\Models;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;
use Aranyasen\HL7\Message;

class ORM extends Hl7Message
{

    public static function build($idCuenta,int $idReceta, int $idItem, $event = 'O01', $address = '192.168.13.11:50072'): Hl7Message
    {
        $hl7Msg = Hl7Message::create([
            'Type' => "ORM",
            "Event" => $event,
            'DestAddress' => $address,
            'IdCuenta' => $idCuenta,
            'IdReceta' => $idReceta,
            'IdItem' => $idItem,
        ]);

        $ate = Atencion::where('IdCuentaAtencion', $idCuenta)->first();
        if (!$ate)  throw new \Exception("Atención no encontrada");

        $pac = $ate->paciente;
        // INIT HL7 MESSAGE
        $conf['SEGMENT_SEPARATOR'] = "\r";
        $msg = new Message(null, $conf);
        //BUILD SEGMENTS
        $msh = self::buildMSH("ORM^$event", $hl7Msg->idValue());
        $msg->addSegment($msh);

        $pid = self::buildPID($pac);
        $msg->addSegment($pid);

        $pv1 = self::buildPV1($ate);
        $msg->addSegment($pv1);

        $ocr = self::buildORC($ate);
        $msg->addSegment($ocr);

        //$recetas only Rayos X
        $recetasServ = $ate->recetasServ()
            ->with(['detalles' => function ($query) use ($idItem) {
                $query->where('idItem', $idItem);
            }])
            ->whereHas('detalles', function ($query) use ($idItem) {
                $query->where('idItem', $idItem);
            })
            ->where('idReceta', $idReceta)
            ->get();
        foreach ($recetasServ as $key => $receta) {
            $obr_segments = self::buildOBR($key + 1, $ate, $receta);
            foreach ($obr_segments as $key => $row) {
                $msg->addSegment($row);
            }
        }

        $hl7Msg->saveMessage($msg);

        return $hl7Msg;
    }
}
