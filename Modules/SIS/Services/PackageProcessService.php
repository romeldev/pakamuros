<?php

namespace Modules\SIS\Services;

use Illuminate\Support\Collection;
use Modules\SIS\Contracts\PackageProcessInterface;
use Modules\SIS\Models\FuaError;
use Modules\SIS\Models\PackageProcess;
use Modules\SISPRO\Models\Fua;
use Modules\SISPRO\Models\Paquete;

class PackageProcessService implements PackageProcessInterface
{
    protected SetisisPackageService $apiPackageService;

    protected PackageProcess $packageProcess;

    public function __construct(SetisisPackageService $apiPackageService)
    {
        $this->apiPackageService = $apiPackageService;
    }

    public function sendPackage(int $idPackage) : PackageProcess
    {
        $package = $this->fetchPackage($idPackage);
        dd($package);
        $data = $this->apiPackageService->send($package->getFilePath());

        $sendEstatus = strtoupper($data['estado']);
        $this->packageProcess = PackageProcess::firstOrNew(['IdPackage' => $idPackage]);
        $this->packageProcess->SentAt = now();
        $this->packageProcess->SentResponse = $data;
        $this->packageProcess->SentStatus = $sendEstatus;
        $this->packageProcess->save();

        if($sendEstatus === 'OK') {
            $idFuas = $package->Fuas->pluck('IdFua')->toArray();
            Fua::whereIn('IdFua', $idFuas)->update([
                'EstadoEnvio' => Fua::ESTADO_ENVIO_PROCESANDO,
            ]);
        }

        return $this->packageProcess;
    }

    public function checkPackage(int $idPackage) : PackageProcess
    {
        $package = $this->fetchPackage($idPackage);

        $data = $this->apiPackageService->check($package->getNameWithoutExtension());

        $this->packageProcess = PackageProcess::firstOrNew(['IdPackage' => $idPackage]);

        if($data['estado'] === 'OK') {
            $processStatus = strtoupper($data['data']['estado']);
            $this->packageProcess->CheckAt = now();
            $this->packageProcess->CheckResponse = $data;
            $this->packageProcess->CheckStatus = $processStatus;
            $this->packageProcess->Finished = $processStatus === 'FINALIZADO';
            $this->packageProcess->save();

            // registrar observaciones de fuas
            $observations = collect($data['data']['observaciones'] ?? []);
            // $this->registerFuaErrors($package, $observations);

            $this->updateSendStatusFua($package, $processStatus, $observations);

            // dd($data['data']['observaciones']);
        }

        return $this->packageProcess;
    }


    private function fetchPackage(int $idPackage) : Paquete
    {
        $package = Paquete::find($idPackage);

        if (!$package) {
            throw new \Exception("Package with ID {$idPackage} not found.");
        }

        return $package;
    }

    private function updateSendStatusFua(Paquete $package, string $processStatus, Collection $packageObservations)
    {
        foreach($package->Fuas as $fua) {
            $fuaObservations = $this->extractObservationsOfFua($fua, $packageObservations);

            $fuaError = FuaError::firstOrNew([
                'IdFua' => $fua->IdFua,
                'IdPackage' => $package->IdPaquete,
                'IdPackageProcess' => $this->packageProcess->IdPackageProcess,
            ]);

            if(count($fuaObservations)) {
                $fua->EstadoEnvio = Fua::ESTADO_ENVIO_OBSERVADO;
                $fua->save();

                $fuaError->Observations = $fuaObservations;
                $fuaError->save();
            }else {
                if($processStatus === 'FINALIZADO') {
                    $fua->EstadoEnvio = Fua::ESTADO_ENVIO_ACEPTADO;
                    $fua->save();

                    if($fuaError->IdFuaError) {
                        $fuaError->delete();
                    }
                }
            }
        }
        // dd('update status finished');
    }

    private function extractObservationsOfFua(Fua $fua, Collection $observations) : array
    {
        $fuaNumber = implode('-', [
            'fua' => str_pad($fua->IpressRenaes, 8, '0', STR_PAD_LEFT),
            'lote' => $fua->Lote,
            'correlativo' => $fua->Correlativo,
        ]);

        $fuaObservations = $observations->where('fua', $fuaNumber)->first() ?? [];


        return $fuaObservations;
    }

    private function registerFuaErrors(Paquete $package, array $packageErrors)
    {
        if(empty($packageErrors)) return;


        foreach($package->Fuas as $fua) {

            $fuaLote = (int) $fua->Lote;
            $fuaCorrelativo = (int) $fua->Correlativo;

            $errors = collect($packageErrors)->filter(function($error) use ($fuaLote, $fuaCorrelativo) {
                $parts = explode('-', $error['fua']);
                $errorLote = (int) $parts[1];
                $errorCorrelativo = (int) $parts[2];
                return $fuaLote == $errorLote && $fuaCorrelativo == $errorCorrelativo;
            })->map(function($error) {
                return $error['errores'];
            })->values()->toArray();


            if(count($errors)) {

            }else {
                $fua->Proceso = 'ENVIADO';
                $fua->save();
                // elimina los errors del fua si es que lo tiene
            }
        }

        dd($errors);
    }
}
