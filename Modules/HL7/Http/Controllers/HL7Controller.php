<?php

namespace Modules\HL7\Http\Controllers;

use Illuminate\Support\Facades\Validator;
use Aranyasen\HL7\Message;
use Modules\HL7\Models\ADT;
use Modules\HL7\Models\Hl7Interface;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\HL7\Http\Resources\HL7Resource;
use Modules\HL7\Models\Hl7Message;
use Modules\HL7\Models\ORM;

class HL7Controller extends Controller
{
    public function index(Request $request)
    {
        $msg = ADT::build(749498);
        // $obr = ORM::build(749498);
        // return ['ADT' => $msg->toString(), 'ORM' => $obr->toString()];
        // return $obr->toString();
    }

    public function show(Hl7Message $hl7){
        return response()->json(HL7Resource::make($hl7));
    }

    public function send(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdMessage' => 'required',
            'Message' => 'required',
            'OriAddress' => 'nullable',
            'DestAddress' => 'required',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        $hl7Model = Hl7Message::find($request->IdMessage);
        $hl7Model->Message = $request->Message;
        $hl7Model->OriAddress = $request->OriAddress;
        $hl7Model->DestAddress = $request->DestAddress;
        $hl7Model->save();
        $hl7Model->send();

        return response()->json(HL7Resource::make($hl7Model));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdCuenta' => 'required',
            'IdItem'  => 'required',
            'IdReceta' => 'required',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        $data = ORM::build($request->IdCuenta, $request->IdReceta, $request->IdItem);
        return response()->json(HL7Resource::make($data));
    }

    public function receive(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'address' => 'required',
            'message' => 'required',
            'sending_application' => 'nullable',
            'sending_facility' => 'nullable',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $hl7 = Hl7Message::where('Message', $request->message)->first();
        if (!$hl7) {
            $msg = new Message($request->message);
            $msh = $msg->getFirstSegmentInstance('MSH');
            $type = $msh->getField(9);
            $type = $msh->getField(9);
            $hl7 = new Hl7Message([
                'Type' => $type[0],
                'Event' => $type[1],
                'OriAddress' => $request->address,
                'Message' => $request->message,
            ]);
            $msgType = $hl7->Type;
            $respType = "ACK^$msgType[1]";
        }

        $ack = $hl7->generateACKOk($respType)->toString();
        $hl7->MessageResponse = $ack;
        $hl7->save();
        return $ack;
    }
}
