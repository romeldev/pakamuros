<?php

namespace Modules\HL7\Models;

use App\Models\ModelBase;
use Aranyasen\HL7\Message;
use Aranyasen\HL7\Segment;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\RecetaServ;
use Carbon\Carbon;
use Modules\SISPRO\Models\Maestra\Sexo;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request;
use Modules\Common\Models\Parametro;

class Hl7Message extends ModelBase
{
    protected $table = "HL7Messages";
    protected $primaryKey = 'IdMessage';

    protected $fillable = [
        'Type',
        'Message',
        'MessageResponse',
        'OriAddress',
        'DestAddress',
        'IdCuenta',
        'IdItems'
    ];

    public function getIdItemsArrayAttribute()
    {
        return array_map(function ($item) {
            return (int) $item;
        }, explode(',', $this->IdItems));
    }

    public function saveMessage(Message $msg)
    {
        $this->Message = $msg->toString();
        $this->save();
    }

    public function send()
    {
        $client = new Client();
        $headers = ['Content-Type' => 'application/json'];
        $body = [
            'message' => $this->Message,
            'address' => $this->DestAddress,
        ];
        $body = json_encode($body);
        $uri = Parametro::findKey('LABORATORIO.HL7BRIDGE');
        $request = new Request('POST', $uri . '/print/many', $headers, $body);
        $res = $client->sendAsync($request)->wait();
        $statusCode = $res->getStatusCode();
        $responseBody = (string) $res->getBody();
        if ($statusCode == 200) {
            $json = json_decode($responseBody);
            $this->MessageResponse = $json->message;
            $this->save();
            return $this;
        } else {
            throw new \Exception($responseBody);
        }
    }

    public static function defaultQuantityTiming($duration = 15): string
    {
        $dt = Carbon::now();
        $start = $dt->format('YmdHis');
        $end = $dt->addMinutes($duration)->format('YmdHis');
        return implode('^', [
            '', //quantity
            '', //interval
            $duration, //duration
            $start, // start date
            $end, // end date
            '', // priority
            '', // condition
            '', // text
            '', //conjunction
            '', //order sequencing
            '', //occurrence duration
            ''  //total occurrences
        ]);
    }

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



    public static function buildPID(Paciente $pac): Segment
    {
        $pid = new Segment('PID');
        $pid->setField(1, $pac->NroHistoriaClinica);
        $pid->setField(2, $pac->NroDocumento);
        $pid->setField(3, $pac->NroHistoriaClinica);
        $pid->setField(4, $pac->IdPaciente);
        $names = str_replace(' ', '^', $pac->ApellidosNombres);
        $pid->setField(5, substr($names, 0, 48));
        $pid->setField(7, $pac->FechaNacimiento->format('Ymd'));
        $pid->setField(8, $pac->IdTipoSexo == Sexo::MASCULINO ? 'M' : 'F');
        $pid->setField(10, substr(trim($pac->etnia->desetni), 0, 80));
        $pid->setField(11, substr(trim($pac->DireccionDomicilio), 0, 106));
        $pid->setField(13, $pac->TelefonoDomicilio);
        $pid->setField(15, substr(trim($pac->idioma->Lengua), 0, 60));
        $pid->setField(16, $pac->estadoCivil->CodigoHL7);

        return $pid;
    }

    public static function buildPV1(Atencion $ate): Segment
    {
        $medico = $ate->medicoIngreso;
        $empleado = $medico->empleado;
        $pv1 = new Segment('PV1');
        $pv1->setField(1, $ate->IdCuentaAtencion);
        $pv1->setField(2, 'I');
        $doctor = str_replace(' ', '^', $empleado->ApellidosNombres);
        $pv1->setField(7, $doctor);
        $pv1->setField(19, $ate->IdCuentaAtencion);
        $pv1->setField(44, $ate->FechaHoraIngreso->format('YmdHis'));
        return $pv1;
    }

    public static function buildAL1(Paciente $pac): array
    {
        $alergias = $pac->Alergias;
        if (!$alergias) return [];
        $alergias = explode(",", $alergias);
        $segments = [];
        foreach ($alergias as $key => $alergia) {
            $al1 = new Segment('AL1');
            $al1->setField(1, $key + 1);
            $al1->setField(3, substr(trim($alergia), 0, 60));
            $al1->setField(6, date('Ymd'));
            $segments[] = $al1;
        }
        return $segments;
    }

    /**
     * @param Atencion $ate
     * @param string $control NW(new)|XO(change)|CA(cancel)|SC(status change)
     * @return Segment
     */
    public static function buildORC(Atencion $ate, $control = 'NW'): Segment
    {

        $orc = new Segment('ORC');
        $orc->setField(1, $control);
        $orc->setField(2, $ate->IdCuentaAtencion);
        $orc->setField(7, Self::defaultQuantityTiming());
        $orc->setField(9, date('YmdHis'));
        $orc->setField(11, $ate->medicoIngreso->empleado->ApellidosNombres);

        return $orc;
    }

    public static function buildOBR(int $id, Atencion $ate, RecetaServ $recetaServ): array
    {
        $segments = [];
        foreach ($recetaServ->detalles as $key => $row) {
            $obr = new Segment('OBR');
            $obr->setField(1, $id);
            $obr->setField(2, $row->idReceta);
            $obr->setField(3, $ate->idItem);
            $srvId = $row->item->Codigo . '^' . $row->item->Nombre;
            $obr->setField(4, $srvId);
            $obr->setField(16, $ate->medicoIngreso->empleado->ApellidosNombres);
            $obr->setField(24, 'DX');
            $obr->setField(27, Self::defaultQuantityTiming());
            $segments[] = $obr;
        }
        return $segments;
    }
}
