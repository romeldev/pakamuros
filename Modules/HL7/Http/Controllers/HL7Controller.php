<?php

namespace Modules\HL7\Http\Controllers;
use Illuminate\Support\Facades\Validator;
use Aranyasen\HL7\Message;
use Modules\HL7\Models\ADT;
use Modules\HL7\Models\Hl7Interface;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\HL7\Models\ORM;

class HL7Controller extends Controller
{
    public function index(Request $request)
    {
        $data = ['MsgType' => 'A01', 'IdCuenta' => 749498];
        $msg = ADT::build($data);
        $data = ['MsgType' => 'O01', 'IdCuenta' => 749498];
        $obr = ORM::build($data);
        // return ['ADT' => $msg->toString(), 'ORM' => $obr->toString()];
        return $obr->toString();
    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'address' => 'required',
            'message' => 'required',
            'sending_application' => 'nullable',
            'sending_facility' => 'nullable',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $msg = new Message($request->message);
        $hl7 = new Hl7Interface([
            'address' => $request->address,
            'app' => $request->sending_application,
            'facility' => $request->sending_facility,
            'message' => $request->message,
        ]);
        $msgType = $hl7->Type;
        $respType = "ACK^$msgType[1]";
        return $hl7->generateACKOk($respType)->toString();
    }

    public function test(){
        $hl7 = new Hl7Interface([
            'address' => '192.168.13.11:50071',
            'app' => 'RAPP',
            'facility' => 'RFCT',
            // 'message' => "MSH|^~\&|RAPP|RFCT|SAPP|SFCT|20231130152044||ACK|0D23ACC3-17CD-4FF4-BE66-AD4A6572079E|P|2.4|||||||||\rMSA|AR|0D23ACC3-17CD-4FF4-BE66-AD4A6572079E|Unsupported message type PEPAPIG|||200|",
            'message' => "MSH|^~\&|SENDING_APP|SENDING_FAC|RECEIVING_APP|RECEIVING_FAC|20100101120101||ADT^A01|MSG00001|P|2.5\rEVN|A01|20100101120101\rPID|1|123456789|123456789||Doe^John^||19700101|M\rPV1|1|O|Room123^Bed456|||Doctor123^Doe^John",
            // 'message' => "MSH|^~\\&|Manufacturer|Model|PEPAPIG|1411|20070719145353||ORU^R01|2|P|2.3.1||||0||ASCII|||\rPID|2|854||12|Tommy||19830719145307|F|A||||||||||||||||||||||\rOBR|1|0000000002|2|Mindray^BS-200|Y||||||||||serum|||||||||||||||||||||||||||||||||\rOBX|1|NM|3|test3|10.000000|g/ml|-||||F|||||||",
        ]);
        $resp = $hl7->sendRequest();
        dd($resp->body());
    }
}
