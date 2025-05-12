<?php

namespace Modules\Susalud\X12\Segments;

class ISASegment extends BaseSegment
{
    private $segmentName = "ISA";

    private $authorizationQualifier;
    private $authorizationInfo;
    private $securityQualifier;
    private $securityInfo;
    private $senderIdQualifier;
    private $senderId;
    private $receiverIdQualifier;
    private $receiverId;
    private $date;
    private $time;
    private $repetitionSeparator;
    private $controlVersion;
    private $controlNumber;
    private $ackRequested;
    private $usageIndicator;
    public $componentElementSeparator;

    public function __construct($data)
    {
        $data = is_string($data) ? $this->fromEdiStr($data) : $data;

        $this->authorizationQualifier       = $data['authorizationQualifier'] ?? null;
        $this->authorizationInfo            = $data['authorizationInfo'] ?? null;
        $this->securityQualifier            = $data['securityQualifier'] ?? null;
        $this->securityInfo                 = $data['securityInfo'] ?? null;
        $this->senderIdQualifier            = $data['senderIdQualifier'] ?? null;
        $this->senderId                     = $data['senderId'] ?? null;
        $this->receiverIdQualifier          = $data['receiverIdQualifier'] ?? null;
        $this->receiverId                   = $data['receiverId'] ?? null;
        $this->date                         = $data['date'] ?? null;
        $this->time                         = $data['time'] ?? null;
        $this->repetitionSeparator          = $data['repetitionSeparator'] ?? null;
        $this->controlVersion               = $data['controlVersion'] ?? null;
        $this->controlNumber                = $data['controlNumber'] ?? null;
        $this->ackRequested                 = $data['ackRequested'] ?? null;
        $this->usageIndicator               = $data['usageIndicator'] ?? null;
        $this->componentElementSeparator    = $data['componentElementSeparator'] ?? null;
    }

    public function fromEdiStr(String $ediLine) :array
    {
        $parts = $this->getPartsFromEdiStr($ediLine);
        $this->validateEdiLine($this->segmentName, 16, $parts);

        $data = [
            'authorizationQualifier'       => trim($parts[1]),
            'authorizationInfo'            => trim($parts[2]),
            'securityQualifier'            => trim($parts[3]),
            'securityInfo'                 => trim($parts[4]),
            'senderIdQualifier'            => trim($parts[5]),
            'senderId'                     => trim($parts[6]),
            'receiverIdQualifier'          => trim($parts[7]),
            'receiverId'                   => trim($parts[8]),
            'date'                         => trim($parts[9]),
            'time'                         => trim($parts[10]),
            'repetitionSeparator'          => trim($parts[11]),
            'controlVersion'               => trim($parts[12]),
            'controlNumber'                => trim($parts[13]),
            'ackRequested'                 => trim($parts[14]),
            'usageIndicator'               => trim($parts[15]),
            'componentElementSeparator'    => trim($parts[16]),
        ];

        return $data;
    }

    public function toEdiStr() :string
    {
        return implode($this->delimiter, [
            $this->segmentName,
            $this->authorizationQualifier,
            $this->authorizationInfo,
            $this->securityQualifier,
            $this->securityInfo,
            $this->senderIdQualifier,
            $this->senderId,
            $this->receiverIdQualifier,
            $this->receiverId,
            $this->date,
            $this->time,
            $this->repetitionSeparator,
            $this->controlVersion,
            $this->controlNumber,
            $this->ackRequested,
            $this->usageIndicator,
            $this->componentElementSeparator,
            $this->segmentTerminator
        ]);
    }

}
