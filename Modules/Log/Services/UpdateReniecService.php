<?php

namespace Modules\Log\Services;

use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\Parametro;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Pool;
use Illuminate\Support\Facades\Http;
use Modules\Log\Models\ExternalApiStat;

class UpdateReniecService
{
    protected Client $client;
    protected string $app;
    protected string $user;
    protected string $password;


    public function __construct()
    {
        $this->client = new Client();
        $this->app = Parametro::findKey('RENIEC.APP');
        $this->user = Parametro::findKey('RENIEC.USUARIO');
        $this->password = Parametro::findKey('RENIEC.CLAVE');
    }

    public function updatePatientFromReniec($amount = 1, $concurrency = 5)
    {
        $patientsForUpdate = Paciente::where('IdDocIdentidad', 1)
            ->whereNull('Firma')
            ->whereDoesntHave('affiliationReniec')
            ->limit($amount)
            ->get();

        $requests = [];
        $map = [];
        $map = [];

        foreach ($patientsForUpdate as $index => $patient) {
            $map[$index] = $patient;
            $document = $patient->NroDocumento;
            $headers = $this->getSoapHeaders();
            $body = $this->buildSoapBody($document);

            $requests[] = function() use ($headers, $body) {
                return $this->client->sendAsync(new Request('POST', 'http://wsvmin.minsa.gob.pe/wsreniecmq/serviciomq.asmxs', $headers, $body));
            };
        }


        $pool = new Pool($this->client, $requests, [
            'concurrency' => $concurrency, // cuántas consultas al mismo tiempo
            'fulfilled' => function ($response, $index) use ($map) {
                $patient = $map[$index];
                $resCode = $response->getStatusCode();
                $data = $this->parseXml((string) $response->getBody());

                $number = trim($patient->NroDocumento);


                if($resCode === 200) {
                    $dataCode = (string) $data[0];
                    $dataMessage = (string) $data[1];
                    $success = $dataCode === '0000';

                    $patient->affiliationReniec->patient_id = $patient->IdPaciente;
                    $patient->affiliationReniec->number = $number;
                    $patient->affiliationReniec->status = $success;
                    $patient->affiliationReniec->error = $success ? null : "ERROR RENIEC {$dataCode}";
                    $patient->affiliationReniec->data  = $data;
                    $patient->affiliationReniec->save();


                    ExternalApiStat::create([
                        'service_name' => 'reniec',
                        'query_type' => 'search_document',
                        'document_number' => $number,
                        'search_params' => ['nrodoc' => $number],
                        'was_successful' => $success,
                        'response_code' => $dataCode,
                        'error_message' => $success ? null : "ERROR RENIEC {$dataCode}",
                        'requested_at' => now(),
                    ]);

                }else {
                    $patient->affiliationReniec->patient_id = $patient->IdPaciente;
                    $patient->affiliationReniec->number = $number;
                    $patient->affiliationReniec->status = false;
                    $patient->affiliationReniec->error = "ERROR HTTP {$resCode}";
                    $patient->affiliationReniec->save();
                }
            },
            'rejected' => function ($reason, $index) use ($map) {
                $patient = $map[$index];
                \Log::error("Error en paciente {$patient->NroDocumento}: " . $reason);
            },
        ]);

        $pool->promise()->wait();
    }

    private function parseXml(string $response): array
    {
        $xml = str_replace('soap:', '', $response);
        $xml = simplexml_load_string($xml);
        $data = (array) $xml->Body->obtenerDatosCompletosResponse->obtenerDatosCompletosResult->string;
        return $data;
    }

    private function getSoapHeaders()
    {
        return [
            'Content-Type' => 'text/xml; charset=utf-8',
            'SOAPAction' => 'http://tempuri.org/obtenerDatosCompletos',
        ];
    }

    private function buildSoapBody(string $document)
    {
        return '<soap:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
            <soap:Header>
                <Credencialmq xmlns="http://tempuri.org/">
                <app>'.$this->app.'</app>
                <usuario>'.$this->user.'</usuario>
                <clave>'.$this->password.'</clave>
                </Credencialmq>
            </soap:Header>
            <soap:Body>
                <obtenerDatosCompletos xmlns="http://tempuri.org/">
                <nrodoc>'.$document.'</nrodoc>
                </obtenerDatosCompletos>
            </soap:Body>
        </soap:Envelope>';
    }
}
