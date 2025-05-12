<?php

namespace Modules\Susalud\X12\Segments;

class GSSegment extends BaseSegment
{
    private $segmentName = "GS";

    private $functionalGroupHeader;
    private $applicationSenderCode;
    private $applicationReceiverCode;
    private $date;
    private $time;
    private $groupControlNumber;
    private $responsibleAgencyCode;
    private $versionIdentifierCode;

    public function __construct($data)
    {
        $data = is_string($data) ? $this->fromEdiStr($data) : $data;
        $this->functionalGroupHeader       = $data['functionalGroupHeader'] ?? null;
        $this->applicationSenderCode       = $data['applicationSenderCode'] ?? null;
        $this->applicationReceiverCode     = $data['applicationReceiverCode'] ?? null;
        $this->date                        = $data['date'] ?? null;
        $this->time                        = $data['time'] ?? null;
        $this->groupControlNumber          = $data['groupControlNumber'] ?? null;
        $this->responsibleAgencyCode       = $data['responsibleAgencyCode'] ?? null;
        $this->versionIdentifierCode       = $data['versionIdentifierCode'] ?? null;
    }

    public function fromEdiStr(String $ediLine): array
    {
        $parts = $this->getPartsFromEdiStr($ediLine);

        $data = [
            'functionalGroupHeader'     => trim($parts[1]),
            'applicationSenderCode'     => trim($parts[2]),
            'applicationReceiverCode'   => trim($parts[3]),
            'date'                      => trim($parts[4]),
            'time'                      => trim($parts[5]),
            'groupControlNumber'        => trim($parts[6]),
            'responsibleAgencyCode'     => trim($parts[7]),
            'versionIdentifierCode'     => trim($parts[8]),
        ];

        return $data;
    }

    public function toEdiStr(): string
    {
        return implode($this->delimiter, [
            $this->segmentName,
            $this->functionalGroupHeader,
            $this->applicationSenderCode,
            $this->applicationReceiverCode,
            $this->date,
            $this->time,
            $this->groupControlNumber,
            $this->responsibleAgencyCode,
            $this->versionIdentifierCode,
            $this->segmentTerminator
        ]);
    }
}
