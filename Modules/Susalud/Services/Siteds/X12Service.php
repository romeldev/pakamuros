<?php

namespace Modules\Susalud\Services\Siteds;

use Illuminate\Support\Facades\Http;

class X12Service
{
    protected string $baseUrl;

    const DECODE = 'decode';

    const ENCODE = 'encode';

    public function __construct()
    {
        $this->loadBin();
    }

    private function loadBin()
    {
        $this->baseUrl = 'http://localhost:9090/api/susalud/x12';
    }

    public function exec(string $action, string $txn, array $data): array
    {
        if (!in_array($action, [self::DECODE, self::ENCODE])) {
            throw new \InvalidArgumentException("Invalid action: $action");
        }

        $endpoint = $this->baseUrl . '/' . $action . '/' . $txn;

        $response = Http::post($endpoint, $data);

        if (!$response->successful()) {
            throw new \RuntimeException("HTTP request failed: " . $response->status() . ' ' . $response->body());
        }

        return $response->json();
    }

    public function encode(string $txn, array $bean): string
    {
        $data = $this->exec(self::ENCODE, $txn, $bean);
        return $data['message'] ?? null;
    }

    public function decode(string $txn, string $message): array
    {
        $data = $this->exec(self::DECODE, $txn, ['message' => $message]);
        return $data;
    }
}
