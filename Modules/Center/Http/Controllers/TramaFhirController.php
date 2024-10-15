<?php

namespace Modules\Center\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use Illuminate\Routing\Controller;
use Modules\Center\Core\Fhir\BundleAtencion;
use Modules\Common\Models\Establecimiento;
use Modules\Center\Core\Fhir\Condition;
use Modules\Center\Core\Fhir\Encounter;
use Modules\Center\Core\Fhir\MedicationRequest;
use Modules\Center\Core\Fhir\ObservationAc;
use Modules\Center\Core\Fhir\ObservationEf;
use Modules\Center\Core\Fhir\ObservationSv;
use Modules\Center\Core\Fhir\Organization;
use Modules\Center\Core\Fhir\Patient;
use Modules\Center\Core\Fhir\Practitioner;
use Modules\Center\Core\Fhir\Procedure;
use Modules\Center\Core\Fhir\ServiceRequest;
use Modules\Center\Core\Fhir\ServiceRequestInt;

class TramaFhirController extends Controller
{
    public function __construct()
    {
        $estab = str_pad(param('DATOS_GENERALES.CODIGO'), 8, '0', STR_PAD_LEFT);
        config(['fhir.estab' => $estab]);
    }

    public function patient(Atencion $atencion)
    {
        $estab = Establecimiento::firstWhere('codigo', param('DATOS_GENERALES.CODIGO'));

        $organization = new Organization();
        $organization->setEntity($estab);

        $patient = new Patient($organization);
        $patient->setEntity($atencion->Paciente);
        $patient->generate();

        return response()->json($patient->getResource());
    }

    public function practitioner(Atencion $atencion)
    {
        $estab = Establecimiento::firstWhere('codigo', param('DATOS_GENERALES.CODIGO'));

        $organization = new Organization();
        $organization->setEntity($estab);

        $practitioner = new Practitioner($organization);
        $practitioner->setEntity($atencion->MedicoIngreso->Empleado);
        $practitioner->generate();

        return response()->json($practitioner->getResource());
    }

    public function encounter(Atencion $atencion)
    {
        $estab = Establecimiento::firstWhere('codigo', param('DATOS_GENERALES.CODIGO'));

        $organization = new Organization();
        $organization->setEntity($estab);

        $patient = new Patient($organization);
        $patient->setEntity($atencion->Paciente);

        $practitioner = new Practitioner($organization);
        $practitioner->setEntity($atencion->MedicoIngreso->Empleado);

        $encounter = new Encounter($organization, $patient, $practitioner);
        $encounter->setEntity($atencion);

        $encounter->generate();

        return response()->json($encounter->getResource());
    }

    public function condition(Atencion $atencion)
    {
        $estab = Establecimiento::firstWhere('codigo', param('DATOS_GENERALES.CODIGO'));

        $organization = new Organization();
        $organization->setEntity($estab);

        $patient = new Patient($organization);
        $patient->setEntity($atencion->Paciente);

        $encounter = new Encounter($organization, $patient);
        $encounter->setEntity($atencion);

        $details = $atencion->AtencionDiagnosticos;

        $data = [];

        foreach($details as $detail) {
            $condition = new Condition($organization, $encounter, $patient);
            $condition->setEntity($detail);
            $condition->generate();
            $data[] = $condition->getResource();
        }

        return response()->json($data);
    }

    public function serviceRequest(Atencion $atencion)
    {
        $estab = Establecimiento::firstWhere('codigo', param('DATOS_GENERALES.CODIGO'));
        $organization = new Organization();
        $organization->setEntity($estab);


        $patient = new Patient($organization);
        $patient->setEntity($atencion->Paciente);

        $encounter = new Encounter($organization, $patient);
        $encounter->setEntity($atencion);

        $atencion->load([
            'Paciente.DocIdentidad',
            'RecetasServ.Medico.Empleado.TipoDocumento',
            'RecetasServ.Detalles.Item',
            'RecetasServ.Detalles.Diagnostico',
        ]);

        $data = [];

        // SOLICITUDES DE LABORATORIO
        $ordersLab = $atencion->RecetasServ->whereIn('IdPuntoCarga', [2, 3]);
        $detailsLab = $ordersLab->pluck('Detalles')->flatten();

        foreach($detailsLab as $detail) {
            $practitioner = new Practitioner($organization);
            $practitioner->setEntity($detail->RecetaServ->Medico->Empleado);

            $serviceRequest = new ServiceRequest($organization, $encounter, $patient, $practitioner);
            $serviceRequest->setType('LAB');
            $serviceRequest->setEntity($detail);
            $serviceRequest->generate();

            $data[] = $serviceRequest->getResource();
        }

        // SOLICITUDES DE IMAGENOLOGIA
        $ordersImg = $atencion->RecetasServ->whereIn('IdPuntoCarga', [20, 21, 22, 23]);
        $detailsImg = $ordersImg->pluck('Detalles')->flatten();

        foreach($detailsImg as $detail) {
            $practitioner = new Practitioner($organization);
            $practitioner->setEntity($detail->RecetaServ->Medico->Empleado);

            $serviceRequest = new ServiceRequest($organization, $encounter, $patient, $practitioner);
            $serviceRequest->setType('IMG');
            $serviceRequest->setEntity($detail);
            $serviceRequest->generate();

            $data[] = $serviceRequest->getResource();
        }

        // SOLICITUDES DE PROCEDIMIENTOS
        $ordersPro = $atencion->RecetasServ->whereIn('IdPuntoCarga', [2040]);
        $detailsPro = $ordersPro->pluck('Detalles')->flatten();

        foreach($detailsPro as $detail) {
            $practitioner = new Practitioner($organization);
            $practitioner->setEntity($detail->RecetaServ->Medico->Empleado);

            $serviceRequest = new ServiceRequest($organization, $encounter, $patient, $practitioner);
            $serviceRequest->setType('PRO');
            $serviceRequest->setEntity($detail);
            $serviceRequest->generate();

            $data[] = $serviceRequest->getResource();
        }

        // SOLICITUDES DE INTERCONSULTAS
        $atencion->load([
            'AtencionInterconsultas.MotivoInterconsulta',
            'AtencionInterconsultas.EspecialidadSolicitada',
            'AtencionInterconsultas.MedicoSolicitante.Empleado.TipoDocumento',
            'AtencionInterconsultas.InterconsultaDiagnosticos.Diagnostico',
        ]);

        $detailsInt = $atencion->AtencionInterconsultas;

        foreach($detailsInt as $detail) {

            $practitioner = new Practitioner($organization);
            $practitioner->setEntity($detail->MedicoSolicitante->Empleado);

            $serviceRequest = new ServiceRequestInt($organization, $encounter, $patient, $practitioner);
            $serviceRequest->setEntity($detail);
            $serviceRequest->generate();

            $data[] = $serviceRequest->getResource();
        }

        return response()->json($data);
    }

    public function medicationRequest(Atencion $atencion)
    {
        $estab = Establecimiento::firstWhere('codigo', param('DATOS_GENERALES.CODIGO'));

        $atencion->load([
            'Paciente.DocIdentidad',
            'RecetasFarm.Medico.Empleado.TipoDocumento',
            'RecetasFarm.Detalles.Item',
            'RecetasFarm.Detalles.Diagnostico',
        ]);

        $organization = new Organization();
        $organization->setEntity($estab);

        $patient = new Patient($organization);
        $patient->setEntity($atencion->Paciente);

        $encounter = new Encounter($organization, $patient);
        $encounter->setEntity($atencion);


        $data = [];

        // RECETAS DE FARMACIA
        $orders = $atencion->RecetasFarm;
        $details = $orders->pluck('Detalles')->flatten();

        foreach($details as $detail) {
            $practitioner = new Practitioner($organization);
            $practitioner->setEntity($detail->Receta->Medico->Empleado);

            $serviceRequest = new MedicationRequest($organization, $encounter, $patient, $practitioner);
            $serviceRequest->setEntity($detail);
            $serviceRequest->generate();

            $data[] = $serviceRequest->getResource();
        }

        return response()->json($data);
    }

    public function procedure(Atencion $atencion)
    {
        $estab = Establecimiento::firstWhere('codigo', param('DATOS_GENERALES.CODIGO'));

        $organization = new Organization();
        $organization->setEntity($estab);

        $patient = new Patient($organization);
        $patient->setEntity($atencion->Paciente);

        $encounter = new Encounter($organization, $patient);
        $encounter->setEntity($atencion);

        $atencion->load([
            'Paciente.DocIdentidad',
            'Procedimientos.Producto',
            'Procedimientos.Diagnostico',
            'Procedimientos.Responsable',
        ]);

        $data = [];
        $details = $atencion->Procedimientos;
        foreach($details as $detail) {

            $practitioner = new Practitioner($organization);
            $practitioner->setEntity($detail->Responsable);

            $procedure = new Procedure($organization, $encounter, $patient, $practitioner);
            $procedure->setEntity($detail);
            $procedure->generate();
            $data[] = $procedure->getResource();
        }

        return response()->json($data);
    }

    public function observationSv(Atencion $atencion)
    {
        $estab = Establecimiento::firstWhere('codigo', param('DATOS_GENERALES.CODIGO'));

        $organization = new Organization();
        $organization->setEntity($estab);

        $patient = new Patient($organization);
        $patient->setEntity($atencion->Paciente);

        $encounter = new Encounter($organization, $patient);
        $encounter->setEntity($atencion);

        $observation = new ObservationSv($organization, $encounter);
        $observation->setEntity($atencion);
        $observation->generate();

        return response()->json($observation->getResource());
    }

    public function observationAc(Atencion $atencion)
    {
        $estab = Establecimiento::firstWhere('codigo', param('DATOS_GENERALES.CODIGO'));

        $organization = new Organization();
        $organization->setEntity($estab);

        $patient = new Patient($organization);
        $patient->setEntity($atencion->Paciente);

        $encounter = new Encounter($organization, $patient);
        $encounter->setEntity($atencion);

        $observation = new ObservationAc($organization, $encounter);
        $observation->setEntity($atencion);
        $observation->generate();

        return response()->json($observation->getResource());
    }

    public function observationEf(Atencion $atencion)
    {
        $estab = Establecimiento::firstWhere('codigo', param('DATOS_GENERALES.CODIGO'));

        $organization = new Organization();
        $organization->setEntity($estab);

        $patient = new Patient($organization);
        $patient->setEntity($atencion->Paciente);

        $encounter = new Encounter($organization, $patient);
        $encounter->setEntity($atencion);

        $observation = new ObservationEf($organization, $encounter);
        $observation->setEntity($atencion);
        $observation->generate();

        return response()->json($observation->getResource());
    }

    public function bundle($id)
    {
        $data = BundleAtencion::build($id);
        return response()->json($data);
    }
}
