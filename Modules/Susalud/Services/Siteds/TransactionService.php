<?php

namespace Modules\Susalud\Services\Siteds;

abstract class TransactionService
{
    protected X12Service $x12Service;
    protected SoapService $soapService;
    protected CodeExceptionService $codeExceptionService;
    protected CredentialService $credentialService;

    public function __construct(
        X12Service $x12Service,
        SoapService $soapService,
        CodeExceptionService $codeExceptionService,
        CredentialService $credentialService
    ) {
        $this->x12Service = $x12Service;
        $this->soapService = $soapService;
        $this->codeExceptionService = $codeExceptionService;
        $this->credentialService = $credentialService;
    }

    public function generateCorrelative(): string
    {
        return "000000001";
    }

    abstract protected function getSoapEndpoint(): string;
    abstract protected function getSoapAction(): string;
    abstract protected function getTxnCodeRequest(): string;
    abstract protected function getTxnCodeResponse(): string;
    abstract protected function getXmlRequest(): string;
    abstract protected function getBeanRequest(): array;
    abstract protected function getBeanResponse(array $data): array;
    abstract protected function extractDataResponse(string $body): array;

    public function send() : array
    {
        $response = $this->soapService->send(
            $this->getSoapEndpoint(),
            $this->getSoapAction(),
            $this->getXmlRequest(),
        );

        if($response->failed()) {
            throw new \RuntimeException("HTTP request failed: " . $response->status() . ' ' . $response->body());
        }

        
        $data = $this->extractDataResponse($response->body());

        if (count($data) === 0) {
            throw new \RuntimeException("Invalid response format: " . $response->body());
        }

        $coError = $data['coError'] ?? null;
        if($coError !== '0000' || $coError === null) {
            $errorMessage = $this->codeExceptionService->findByCode($coError);
            throw new \RuntimeException($errorMessage);
        }

        return $this->getBeanResponse($data);
    }
}
