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
    protected $table = "SISJAEN.dbo.HL7Messages";
    protected $primaryKey = 'IdMessage';

    protected $fillable = [
        'Type',
        'Event',
        'Message',
        'MessageResponse',
        'OriAddress',
        'DestAddress',
        'IdPaciente',
        'IdCuenta',
        'IdReceta',
        'IdItem',
        'FillerOrderNumber',
        'IdMessageParent',
        'Estado',
        'Procesado',
    ];

    protected $casts = [
        'IdPaciente' => 'integer',
        'IdCuenta' => 'integer',
        'IdReceta' => 'integer',
        'IdItem' => 'integer',
        'FillerOrderNumber' => 'integer',
        'IdMessageParent' => 'integer',
        'Estado' => 'boolean',
        'Procesado' => 'boolean',
    ];

    public function scopeActivo($query){
        return $query->where('Estado', 1);
    }

    public function scopeWhereRecetaItem($query, $idReceta, $idItem){
        return $query->where('FillerOrderNumber', "$idReceta"."$idItem");
    }

    public function hl7Response(){
        return $this->hasOne(Hl7Message::class, 'IdMessageParent', 'IdMessage')->withDefault();
    }

    public function getMsgTypeAttribute()
    {
        $msg = new Message($this->Message);
        $msh = $msg->getFirstSegmentInstance('MSH');
        return $msh->getField(9);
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
        $uri = Parametro::findKey('HL7Bridge.Host');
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

    /**
     * patient information
     * @param Paciente $pac
     * @return Segment
     */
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

    /**
     * patient visit information
     * @param array $data
     * @return Segment
     */
    public static function buildPV1($data): Segment
    {
        $pv1 = new Segment('PV1');
        $pv1->setField(1, $data['IdCuenta']);
        $pv1->setField(2, $data['Tipo']); // TIPO I = INGRESO, O = EGRESO
        $pv1->setField(7, str_replace(' ', '^', $data['Doctor'])); // NOMBRE DEL DOCTOR
        $pv1->setField(19, $data['IdCuenta']); // NUMERO DE VISITA
        $pv1->setField(44, $data['FechaHoraIngreso']->format('YmdHis')); // FECHA Y HORA DE INGRESO
        return $pv1;
    }
    // public static function buildPV1(Atencion $ate): Segment
    // {
    //     $medico = $ate->medicoIngreso;
    //     $empleado = $medico->empleado;
    //     $pv1 = new Segment('PV1');
    //     $pv1->setField(1, $ate->IdCuentaAtencion);
    //     $pv1->setField(2, 'I');
    //     $doctor = str_replace(' ', '^', $empleado->ApellidosNombres);
    //     $pv1->setField(7, $doctor);
    //     $pv1->setField(19, $ate->IdCuentaAtencion);
    //     $pv1->setField(44, $ate->FechaHoraIngreso->format('YmdHis'));
    //     return $pv1;
    // }

    /**
     * alergias
     * @param Paciente $pac
     * @return array
     */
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
     * order common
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

    public static function buildOBR(int $id, Atencion $ate, RecetaServ $recetaServ, string $hl7Type): array
    {
        $segments = [];
        foreach ($recetaServ->detalles as $key => $row) {
            // if (!$recetaServ->puntoCarga->HL7Type) throw new \Exception("PUNTO DE CARGA NO TIENE HL7 TYPE");
            $obr = new Segment('OBR');
            $obr->setField(1, $id);
            $obr->setField(2, $row->idReceta);
            $obr->setField(3, "$row->idReceta$row->idItem");
            $srvId = $row->item->Codigo . '^' . $row->item->Nombre;
            $obr->setField(4, $srvId);
            $obr->setField(16, $ate->medicoIngreso->empleado->ApellidosNombres);
            $obr->setField(24, $hl7Type);
            $obr->setField(27, Self::defaultQuantityTiming());
            $segments[] = $obr;
        }
        return $segments;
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
        $msg = new Message($this->Message);
        $msh = $msg->getFirstSegmentInstance('MSH');
        $mshResp = $this->buildMSHResponse($msh, $type);
        $conf['SEGMENT_SEPARATOR'] = "\n\r";
        $ack = new Message(null, $conf);
        $ack->addSegment($mshResp);
        $ack->addSegment(new Segment('MSA', [
            'AA',
            $msh->getField(10),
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
        $msg = new Message($this->Message);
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
}
