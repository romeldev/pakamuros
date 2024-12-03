<?php

namespace Modules\HL7\Models;

use App\SIGH\Models\Common\Atencion;
use Aranyasen\HL7\Message;
use Modules\Common\Models\Parametro;

class ORM extends Hl7Message
{
    const CODE_NEW_ORDER = 'NW';
    const CODE_CANCEL_ORDER = 'CA';
    const CODE_STATUS_CHANGE = 'SC';
    const CODE_STOP_ONGOING_ORDER = 'DC';
    const CODE_CHANGE_ORDER = 'XX';

    public function buildOBRSegments(int $idReceta, int $idItem, $hl7Type): array {
        $recetasServ = $this->atencion->recetasServ()
            ->with(['detalles' => function ($query) use ($idItem) {
                $query->where('idItem', $idItem);
            }])
            ->whereHas('detalles', function ($query) use ($idItem) {
                $query->where('idItem', $idItem);
            })
            ->where('idReceta', $idReceta)
            ->get();
        $obrSegments = [];
        foreach ($recetasServ as $idx => $receta) {
            foreach ($receta->detalles as $key => $row) {
                $obrSegments[] = self::buildOBRSegment([
                    'Id' => $key + 1,
                    'NumeroOrden' => $row->idReceta,
                    'NumeroOrdenAdicional' => "$row->idReceta$row->idItem",
                    'IdServicioUniversal' => $row->item->Codigo . '^' . $row->item->Nombre,
                    'ProveedorPedido' => $this->atencion->medicoIngreso->empleado->ApellidosNombres,
                    'DiagnosticServiceCode' => $hl7Type,
                ]);
            }
        }
        return $obrSegments;
    }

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

        $hl7Msg = ORM::create([
            'Type' => "ORM",
            "Event" => $event,
            'DestAddress' => $address,
            'IdPaciente' => $ate->IdPaciente,
            'IdCuenta' => $idCuenta,
            'IdReceta' => $idReceta,
            'IdItem' => $idItem,
            'FillerOrderNumber' => "$idReceta" . "$idItem"
        ]);

        $obrSegments = $hl7Msg->buildOBRSegments($idReceta, $idItem, $hl7Type);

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

        $ocr = $hl7Msg->ORCSegment();
        $msg->addSegment($ocr);

        foreach ($obrSegments as $key => $row) {
            $msg->addSegment($row);
        }

        $hl7Msg->saveMessage($msg);

        return $hl7Msg;
    }
}
