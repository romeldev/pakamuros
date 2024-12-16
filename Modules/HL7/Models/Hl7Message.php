<?php

namespace Modules\HL7\Models;

use App\Models\ModelBase;
use Aranyasen\HL7\Message;
use Aranyasen\HL7\Segment;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\RecetaServ;
use Carbon\Carbon;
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

    public function scopeActivo($query)
    {
        return $query->where('Estado', 1);
    }

    public function scopeWhereRecetaItem($query, $idReceta, $idItem)
    {
        return $query->where('FillerOrderNumber', "$idReceta" . "$idItem");
    }

    public function hl7Response()
    {
        return $this->hasOne(Hl7Message::class, 'IdMessageParent', 'IdMessage')->withDefault();
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdCuenta', 'IdCuentaAtencion')->withDefault();
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente')->withDefault();
    }

    public function getMsgTypeAttribute()
    {
        $msg = new Message($this->Message);
        $msh = $msg->getFirstSegmentInstance('MSH');
        return $msh->getField(9);
    }

    public function generateACKOk($type = 'ACK'): Message
    {
        $msg = new Message($this->Message);
        $msh = $msg->getFirstSegmentInstance('MSH');
        $mshResp = self::buildMSHResponse($msh, $type);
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
        $mshResp = self::buildMSHResponse($msh);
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

    public static function buildMSHSegment($type, $id): Segment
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

    /**
     * event type segment
     */
    public static function buildEVNSegment($type): Segment
    {
        $evn = new Segment('EVN');
        $evn->setField(1, $type);
        $evn->setField(2, date('YmdHis'));
        return $evn;
    }

    /**
     * patient information
     * @param array $data
     * @return Segment
     */
    public static function buildPIDSegment($data): Segment
    {
        $pid = new Segment('PID');
        $pid->setField(1, $data['Id']); // ID
        $pid->setField(2, $data['IdExterno']); // ID EXTERNO
        $pid->setField(3, $data['IdInterno']); // ID INTERNO
        $pid->setField(4, $data['IdPaciente']); // ID PACIENTE ALTERNATIVO
        $pid->setField(5, $data['Paciente']); // APELLIDOS Y NOMBRES
        $pid->setField(7, Carbon::parse($data['FechaNacimiento'])->format('Ymd'));
        $pid->setField(8, $data['Sexo']); // SEXO(M/F)
        $pid->setField(10, substr(trim($data['Etnia']), 0, 80));
        $pid->setField(11, substr(trim($data['Direccion']), 0, 106));
        $pid->setField(13, $data['Telefono']);
        $pid->setField(15, substr(trim($data['Lengua']), 0, 60));
        $pid->setField(16, $data['EstadoCivil']); // ESTADO CIVIL(D,M,S)

        return $pid;
    }

    /**
     * patient visit information
     * @param array $data
     * @return Segment
     */
    public static function buildPV1Segment($data): Segment
    {
        $pv1 = new Segment('PV1');
        $pv1->setField(1, $data['Id']);
        $pv1->setField(2, $data['Tipo']); // TIPO I = INGRESO, O = EGRESO
        $pv1->setField(7, str_replace(' ', '^', $data['Doctor'])); // NOMBRE DEL DOCTOR
        $pv1->setField(19, $data['NumeroVisita']); // NUMERO DE VISITA
        $pv1->setField(44, optional(Carbon::parse($data['FechaHoraIngreso']))->format('YmdHis')); // FECHA Y HORA DE INGRESO
        return $pv1;
    }

    public static function buildAL1Segment($data): Segment
    {
        $al1 = new Segment('AL1');
        $al1->setField(1, $data['Id']);
        $al1->setField(3, substr(trim($data['Alergia']), 0, 60));
        $al1->setField(6, Carbon::parse($data['FechaIdentificacion'])->format('Ymd'));
        return $al1;
    }

    /**
     * order common
     * @param $data
     * $OrderControl NW(new)|XO(change)|CA(cancel)|SC(status change)
     * @return Segment
     */
    public static function buildORCSegment($data): Segment
    {

        $orc = new Segment('ORC');
        $orc->setField(1, $data['OrderControl']);
        $orc->setField(2, $data['NumeroOrden']);
        $orc->setField(7, Self::defaultQuantityTiming());
        $orc->setField(9, date('YmdHis'));
        $orc->setField(11, $data['Verificador']);

        return $orc;
    }

    public static function buildOBRSegment($data): Segment
    {

        $orc = new Segment('OBR');
        $orc->setField(1, $data['Id']);
        $orc->setField(2, $data['NumeroOrden']);
        $orc->setField(3, $data['NumeroOrdenAdicional']);
        $orc->setField(4, $data['IdServicioUniversal']);
        $orc->setField(16, $data['ProveedorPedido']); //doctor
        $orc->setField(24, $data['DiagnosticServiceCode']);
        $orc->setField(27, Self::defaultQuantityTiming());
        return $orc;
    }

    public static function defaultMSHSegment(): Segment
    {
        $msh = new Segment('MSH');
        $msh->setField(1, '|');
        $msh->setField(2, '^~\&');
        $msh->setField(6, date('YmdHis'));
        $msh->setField(9, 'ACK');
        return $msh;
    }

    public static function buildMSHResponse(Segment $msh, $type = 'ACK'): Segment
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

    public function saveMessage(Message $msg)
    {
        $this->Message = $msg->toString();
        return $this->save();
    }

    public function PIDSegment()
    {
        $paciente = $this->paciente;
        $paciente_str = "{$paciente->ApellidoPaterno} {$paciente->ApellidoMaterno}^" . str_replace(' ', '^', $paciente->Nombres);
        return self::buildPIDSegment([
            'Id' => $this->paciente->NroHistoriaClinica,
            'IdExterno' => $this->paciente->NroDocumento,
            'IdInterno' => $this->paciente->NroHistoriaClinica,
            'IdPaciente' => $this->paciente->IdPaciente,
            // 'Paciente' => substr($paciente_str, 0, 48),
            'Paciente' => $paciente_str,
            'FechaNacimiento' => $this->paciente->FechaNacimiento->format('Y-m-d'),
            'Sexo' => $this->paciente->IdTipoSexo == \Modules\SISPRO\Models\Maestra\Sexo::MASCULINO ? 'M' : 'F',
            'Etnia' => $this->paciente->etnia->desetni,
            'Direccion' => $this->paciente->DireccionDomicilio,
            'Telefono' => $this->paciente->TelefonoDomicilio,
            'Lengua' => $this->paciente->idioma->Lengua,
            'EstadoCivil' => $this->paciente->estadoCivil->CodigoHL7,
        ]);
    }

    public function PV1Segment()
    {
        return self::buildPV1Segment([
            'Id' => $this->atencion->IdCuentaAtencion,
            'Tipo'  => 'I',
            'Doctor' => $this->atencion->medicoIngreso->empleado->ApellidosNombres,
            'NumeroVisita' => $this->atencion->IdCuentaAtencion,
            'FechaHoraIngreso' => optional($this->atencion->FechaHoraIngreso)->format('Y-m-d H:i'),
        ]);
    }

    public function buildAL1Segments(): array
    {
        $alergias = $this->paciente->Alergias;
        if (!$alergias) return [];
        $alergias = explode(",", $alergias);
        $segments = [];
        foreach ($alergias as $key => $alergia) {
            $al1 = self::buildAL1Segment([
                'Id' => $key + 1,
                'Alergia' => $alergia,
                'FechaIdentificacion' => Carbon::now()->format('Y-m-d')
            ]);
            $segments[] = $al1;
        }
        return $segments;
    }

    public function ORCSegment($control = 'NW'): Segment
    {
        $ate = $this->atencion;
        return self::buildORCSegment([
            'OrderControl' => $control,
            'NumeroOrden' => $ate->IdCuentaAtencion,
            'Verificador' => $ate->medicoIngreso->empleado->ApellidosNombres,
        ]);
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
}
