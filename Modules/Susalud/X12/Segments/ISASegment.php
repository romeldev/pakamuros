<?php

namespace Modules\Susalud\X12\Segments;

class ISASegment
{
// | Pos | Campo | Longitud fija | Descripción breve                                                     |
// | --- | ----- | ------------- | --------------------------------------------------------------------- |
// | 01  | ISA01 | 2             | **Authorization Information Qualifier** (ej. `00` = sin autorización) |
// | 02  | ISA02 | 10            | **Authorization Information** (espacios si no se usa)                 |
// | 03  | ISA03 | 2             | **Security Information Qualifier** (ej. `00`)                         |
// | 04  | ISA04 | 10            | **Security Information**                                              |
// | 05  | ISA05 | 2             | **Interchange ID Qualifier (Sender)** (ej. `ZZ`)                      |
// | 06  | ISA06 | 15            | **Interchange Sender ID**                                             |
// | 07  | ISA07 | 2             | **Interchange ID Qualifier (Receiver)** (ej. `ZZ`)                    |
// | 08  | ISA08 | 15            | **Interchange Receiver ID**                                           |
// | 09  | ISA09 | 6             | **Date** (formato `YYMMDD`)                                           |
// | 10  | ISA10 | 4             | **Time** (formato `HHMM`)                                             |
// | 11  | ISA11 | 1             | **Repetition Separator** (ej. `^`)                                    |
// | 12  | ISA12 | 5             | **Interchange Control Version** (ej. `00501`)                         |
// | 13  | ISA13 | 9             | **Interchange Control Number** (único por envío)                      |
// | 14  | ISA14 | 1             | **Acknowledgment Requested** (`0` = No, `1` = Sí)                     |
// | 15  | ISA15 | 1             | **Usage Indicator** (`T` = Test, `P` = Production)                    |
// | 16  | ISA16 | 1             | **Component Element Separator** (ej. `:`)                             |


    private $delimiter = "*";
    private $segmentTerminator = "~";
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
        $data = is_string($data) ? $this->parseFromEdiStr($data) : $data;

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

    public function parseFromEdiStr(String $ediLine) :array
    {
        // remove segment terminator
        $ediLine = rtrim($ediLine, $this->segmentTerminator);

        // split the string by the delimiter
        $parts = explode($this->delimiter, $ediLine);

        // validate the number of segments

        if(count($parts) != 17 || $parts[0] !== $this->segmentName) {
            throw new InvalidArgumentException("ISA line must have 16 fields after ISA code.");
        }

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

    public function toEdiStr()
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
