<?php

namespace Modules\Susalud\Services\Siteds;

use App\Services\ToolkitService;

class X12Service
{
    protected string $basePath = '/api/susalud/x12/v2';

    protected ToolkitService $toolkitService;

    const DECODE = 'decode';

    const ENCODE = 'encode';

    public function __construct(ToolkitService $toolkitService)
    {
        $this->toolkitService = $toolkitService;
    }

    public function exec(string $action, string $txn, array $data): array
    {
        if (!in_array($action, [self::DECODE, self::ENCODE])) {
            throw new \InvalidArgumentException("Invalid action: $action");
        }

        $endpoint = $this->basePath . '/' . $action . '/' . $txn;

        $response = $this->toolkitService->post($endpoint, $data);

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
