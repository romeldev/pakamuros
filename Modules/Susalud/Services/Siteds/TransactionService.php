<?php

namespace Modules\Susalud\Services\Siteds;

use Carbon\Carbon;
use Modules\Susalud\Models\Transaction;
use Modules\Susalud\Services\CatalogoService;
use Modules\Susalud\Services\HydrateService;
abstract class TransactionService
{
    protected X12Service $x12Service;
    protected SoapService $soapService;
    protected CodeExceptionService $codeExceptionService;
    protected CredentialService $credentialService;
    protected HydrateService $hydrateService;
    protected CatalogoService $catalogoService;


    protected array $payload = [];
    protected bool $hydrate = false;

    protected Transaction $transaction;

    protected array $beanRequest = [];

    protected string $xmlRequest = '';

    protected array $beanResponse = [];

    protected string $xmlResponse = '';
    
    public function __construct(
        X12Service $x12Service,
        SoapService $soapService,
        CodeExceptionService $codeExceptionService,
        CredentialService $credentialService,
        HydrateService $hydrateService,
        CatalogoService $catalogoService
    ) {
        $this->x12Service = $x12Service;
        $this->soapService = $soapService;
        $this->codeExceptionService = $codeExceptionService;
        $this->credentialService = $credentialService;
        $this->hydrateService = $hydrateService;
        $this->catalogoService = $catalogoService;
        $this->transaction = new Transaction();
    }

    public function generateCorrelative(): string
    {
        $this->transaction->REQ_CODE = $this->getTxnCodeRequest();
        $this->transaction->RES_CODE = $this->getTxnCodeResponse();
        $this->transaction->save();
        return $this->transaction->correlative;
    }

    public function getPayload($key = null, $default = '')
    {
        if ($key === null) {
            return $this->payload;
        }

        return $this->payload[$key] ?? $default;
    }

    protected function getSoapEndpoint(): string
    {
        // $url = 'http://pruebasigeps.sis.gob.pe/wsSIGEPS/wsAcreditacion/SitedsService.svc';

        $iafas = $this->catalogoService->getIafasByCodigo($this->getPayload('idReceptor'));
        if(!$iafas) {
            throw new \Exception("Iafas not found for code: " . $this->getPayload('idReceptor'));
        }
        $url = $iafas->DE_HOSTNAME;
        return $url;
    }

    // abstract protected function getSoapEndpoint(): string;

    abstract protected function getSoapAction(): string;

    abstract protected function getTxnCodeRequest(): string;

    abstract protected function getTxnCodeResponse(): string;

    abstract protected function buildXmlRequest(): string;

    abstract protected function buildBeanRequest(): array;

    abstract protected function buildBeanResponse(array $data): array;

    abstract protected function extractDataResponse(string $body): array;

    public function fetch(string $endpoint, string $soapAction, string $xmlBody)
    {
        return $this->soapService->send(
            $endpoint,
            $soapAction,
            $xmlBody
        );
    }

    public function send(array $payload, bool $hydrate = false) : array
    {
        $this->payload = $payload;
        $this->hydrate = $hydrate;

        try {
            $beanRequest = $this->buildBeanRequest();
            $this->setBeanRequest($beanRequest);
    
            $xmlRequest = $this->buildXmlRequest();
            $this->setXmlRequest($xmlRequest);

            $this->setAttemptAt(now());

            $response = $this->fetch(
                $this->getSoapEndpoint(),
                $this->getSoapAction(),
                $this->getXmlRequest()
            );
    
            // $response = $this->soapService->send(
            //     $this->getSoapEndpoint(),
            //     $this->getSoapAction(),
            //     $this->getXmlRequest(),
            // );
    
            if($response->failed()) {
                throw new \RuntimeException("HTTP request failed: " . $response->status() . ' ' . $response->body());
            }
    
            $xmlResponse = $response->body();
            $this->setXmlResponse($xmlResponse);

            $data = $this->extractDataResponse($this->getXmlResponse());
    
            if (count($data) === 0) {
                throw new \RuntimeException("Invalid response format: " . $response->body());
            }
    
            $coError = $data['coError'] ?? null;
            if($coError !== '0000' || $coError === null) {
                $errorMessage = $this->codeExceptionService->findByCode($coError);
                throw new \RuntimeException($errorMessage);
            }

            $beanRequest = $this->buildBeanResponse($data);
    
            if($this->hydrate) {
                $beanRequest = $this->hydrateService->hydrate($this->getTxnCodeResponse(), $beanRequest);
            }

            $this->setBeanResponse($beanRequest);
            $this->transaction->save();

            return $beanRequest;
        } catch (\Throwable $e) {
            $this->transaction->ERROR = $e->getMessage();
            $this->transaction->save();
            throw $e;
        }
    }

    public function setAttemptAt(Carbon $attemptAt): void
    {
        $this->transaction->ATTEMPT_AT = $attemptAt;
    }

    public function setBeanRequest(array $bean): void
    {
        $this->transaction->REQ_BEAN = $bean;
    }

    public function getBeanRequest(): array
    {
        return $this->transaction->REQ_BEAN;
    }

    public function setXmlRequest(string $xml): void
    {
        $this->transaction->REQ_XML = $xml;
    }

    public function getXmlRequest(): string
    {
        return $this->transaction->REQ_XML;
    }

    public function setBeanResponse(array $bean): void
    {
        $this->transaction->RES_BEAN = $bean;
    }

    public function getBeanResponse(): array
    {
        return $this->transaction->RES_BEAN;
    }

    public function setXmlResponse(string $xml): void
    {
        $this->transaction->RES_XML = $xml;
    }

    public function getXmlResponse(): string
    {
        return $this->transaction->RES_XML;
    }
}
