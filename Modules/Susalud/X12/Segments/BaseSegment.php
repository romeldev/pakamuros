<?php

namespace Modules\Susalud\X12\Segments;

use Aranyasen\HL7\Segment;
use Modules\Susalud\X12\Contracts\SegmentInterface;

abstract class BaseSegment implements SegmentInterface
{
    protected string $delimiter = '*';
    protected string $segmentTerminator = '~';




    public function setDelimiter(string $delimiter): void
    {
        $this->delimiter = $delimiter;
    }

    public function setSegmentTerminator(string $terminator): void
    {
        $this->segmentTerminator = $terminator;
    }

    public function getDelimiter(): string
    {
        return $this->delimiter;
    }

    public function getSegmentTerminator(): string
    {
        return $this->segmentTerminator;
    }

    public function getPartsFromEdiStr(string $ediLine): array
    {
        // remove segment terminator
        $ediLine = rtrim($ediLine, $this->segmentTerminator);

        // split the string by the delimiter
        $parts = explode($this->delimiter, $ediLine);

        $segmentName = $parts[0];

        $segmentConfig = $this->configSegments()[$segmentName] ?? null;
        if ($segmentConfig === null) {
            throw new \InvalidArgumentException("Unknwon segment name: $segmentName");
        }

        $numberFields = $segmentConfig['numberFields'];

        if (count($parts) != $numberFields + 1 ) {
            throw new \InvalidArgumentException("Invalid {$segmentName} line must have: $numberFields fields.");
        }

        return $parts;
    }

    public function validateEdiLine(string $segmentName, int $numberFields, array $parts): void
    {
        if (count($parts) != $numberFields + 1 || $parts[0] !== $segmentName) {
            throw new \InvalidArgumentException("Invalid {$segmentName} line must have: $numberFields fields.");
        }
    }

    private function configSegments()
    {
        return [
            'ISA' => [
                'segmentName' => 'ISA',
                'numberFields' => 16,
            ],
            'GS' => [
                'segmentName' => 'GS',
                'numberFields' => 8,
            ],
        ];
    }
}
