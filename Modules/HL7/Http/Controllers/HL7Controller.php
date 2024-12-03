<?php

namespace Modules\HL7\Http\Controllers;

use Illuminate\Support\Facades\Validator;
use Aranyasen\HL7\Message;
use Modules\HL7\Models\ADT;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\HL7\Http\Resources\HL7Resource;
use Modules\HL7\Models\Hl7Message;
use Modules\HL7\Models\ORM;
use Modules\Common\Models\Parametro;

class HL7Controller extends Controller
{
    public function index(Request $request)
    {
        $msg = ADT::build(749498);
        // $obr = ORM::build(749498);
        // return ['ADT' => $msg->toString(), 'ORM' => $obr->toString()];
        // return $obr->toString();
    }

    public function show(Hl7Message $hl7)
    {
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
            'IdCuenta' => 'required|integer',
            'IdItem'  => 'required|integer',
            'IdReceta' => 'required|integer',
            'IdHL7Type' => 'required',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        $IdItem = $request->IdItem;
        $IdReceta = $request->IdReceta;
        $IdHL7Type = $request->IdHL7Type;
        DB::beginTransaction();
        try {
            $orm = ORM::build($request->IdCuenta, $IdReceta, $IdItem, $IdHL7Type);
            DB::commit();
            return response()->json(HL7Resource::make($orm));
        } catch (\Throwable $th) {
            DB::rollBack();
            throw new \Exception($th->getMessage());
        }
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
        $msg = new Message($request->message);
        if (!$hl7) {
            $msh = $msg->getFirstSegmentInstance('MSH');
            $type = $msh->getField(9);
            $type = $msh->getField(9);
            $hl7 = new Hl7Message([
                'Type' => $type[0],
                'Event' => $type[1],
                'OriAddress' => $request->address,
                'Message' => $request->message,
            ]);
        }
        $msgType = $hl7->MsgType;
        $respType = "ACK^$msgType[1]";
        //check if is response
        $obr = $msg->getFirstSegmentInstance('OBR');
        if ($msgType[0] == 'ORU' &&  $obr) {
            $fillerOrderNumber = $obr->getField(2);
            $parent = Hl7Message::where('FillerOrderNumber', $fillerOrderNumber)->first();
            if ($parent) {
                $hl7->IdMessageParent = $parent->IdMessage;
            }
        }

        $ack = $hl7->generateACKOk($respType)->toString();
        $hl7->MessageResponse = $ack;
        $hl7->save();
        return $ack;
    }
}
