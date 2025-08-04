<?php

namespace App\Services;

use Psr\Http\Message\ResponseInterface;

class ToolkitHttpResponse
{
    protected ResponseInterface $response;

    public function __construct(ResponseInterface $response)
    {
        $this->response = $response;
    }

    public function status(): int
    {
        return $this->response->getStatusCode();
    }

    public function ok(): bool
    {
        return $this->status() >= 200 && $this->status() < 300;
    }

    public function successful(): bool
    {
        return $this->status() >= 200 && $this->status() < 300;
    }

    public function failed(): bool
    {
        return $this->status() >= 400;
    }

    /**
     * @return array|null
     */
    public function json()
    {
        return json_decode((string) $this->response->getBody(), true);
    }

    public function body(): string
    {
        return (string) $this->response->getBody();
    }

    public function headers(): array
    {
        return $this->response->getHeaders();
    }

    public function raw(): ResponseInterface
    {
        return $this->response;
    }
}
