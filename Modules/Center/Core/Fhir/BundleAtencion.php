<?php

namespace Modules\Center\Core\Fhir;

use Modules\Common\Models\Establecimiento;
use App\SIGH\Models\Common\Atencion;

class BundleAtencion
{
    public static function build($atencionId)
    {
        $estab = Establecimiento::firstWhere('codigo', param('DATOS_GENERALES.CODIGO'));

        $atencion = Atencion::find($atencionId);

        $atencion->load([
            'AtencionDiagnosticos.Diagnostico',
            'AtencionDiagnosticos.SubClasificacionDx',

            'RecetasFarm.Medico.Empleado.TipoDocumento',
            'RecetasFarm.Detalles.Item',
            'RecetasFarm.Detalles.Diagnostico',

            'RecetasServ.Medico.Empleado.TipoDocumento',
            'RecetasServ.Detalles.Item',
            'RecetasServ.Detalles.Diagnostico',

            'AtencionInterconsultas.MotivoInterconsulta',
            'AtencionInterconsultas.EspecialidadSolicitada',
            'AtencionInterconsultas.MedicoSolicitante.Empleado.TipoDocumento',
            'AtencionInterconsultas.InterconsultaDiagnosticos.Diagnostico',
        ]);

        $organization = new Organization();
        $organization->setEntity($estab);

        $patient = new Patient($organization);
        $patient->setEntity($atencion->Paciente);
        $patientResource = $patient->generate();

        $practitioner = new Practitioner($organization);
        $practitioner->setEntity($atencion->MedicoIngreso->Empleado);
        $practitionerResource = $practitioner->generate();

        $encounter = new Encounter($organization, $patient, $practitioner);
        $encounter->setEntity($atencion);
        $encounterResource = $encounter->generate();

        $observationSv = new ObservationSv($organization, $encounter);
        $observationSv->setEntity($atencion);
        $observationResourceSv = $observationSv->generate();

        $observationEf = new ObservationEf($organization, $encounter);
        $observationEf->setEntity($atencion);
        $observationResourceEf = $observationEf->generate();

        $observationAc = new ObservationAc($organization, $encounter);
        $observationAc->setEntity($atencion);
        $observationResourceAc = $observationAc->generate();

        $conditionResources = $atencion->AtencionDiagnosticos->map(function($detail) use ($organization, $encounter) {
            $condition = new Condition($organization);
            $condition->setEntity($detail);
            $condition->setEncounter($encounter);
            return $condition->generate();
        });

        $medicationRequestResources = $atencion->RecetasFarm->pluck('Detalles')->flatten()->map( function($detail) use ($organization, $encounter, $patient) {
            $practitioner = new Practitioner($organization);
            $practitioner->setEntity($detail->RecetaFarm->Medico->Empleado);

            $serviceRequest = new MedicationRequest($organization, $encounter, $patient, $practitioner);
            $serviceRequest->setEntity($detail);
            $serviceRequest->setPractitioner($practitioner);
            return $serviceRequest->generate();
        });

        $puntos = [
            'LAB' => [2, 3],
            'IMG' => [20, 21, 22, 23],
            'PRO' => [2040],
        ];

        $serviceRequestResources = $atencion->RecetasServ->pluck('Detalles')->flatten()->map( function($detail) use ($organization, $encounter, $patient, $puntos) {
            $type = null;
            if(in_array($detail->RecetaServ->IdPuntoCarga, $puntos['LAB'])) {
                $type = 'LAB';
            }else if(in_array($detail->RecetaServ->IdPuntoCarga, $puntos['IMG'])) {
                $type = 'IMG';
            }else if(in_array($detail->RecetaServ->IdPuntoCarga, $puntos['PRO'])) {
                $type = 'PRO';
            }else {
                $type = 'PRO'; // PARA CUALQUIER OTOR (EJM: 11=BANCO DE SANGRE)
            }


            $practitioner = new Practitioner($organization);
            $practitioner->setEntity($detail->RecetaServ->Medico->Empleado);
            $serviceRequest = new ServiceRequest($organization, $encounter, $patient, $practitioner);
            $serviceRequest->setType($type);
            $serviceRequest->setEntity($detail);
            return $serviceRequest->generate();
        });

        $serviceRequestResourcesInt = $atencion->AtencionInterconsultas->map(function($detail) use ($organization, $encounter, $patient) {
            $practitioner = new Practitioner($organization);
            $practitioner->setEntity($detail->MedicoSolicitante->Empleado);

            $serviceRequest = new ServiceRequestInt($organization, $encounter, $patient, $practitioner);
            $serviceRequest->setEntity($detail);
            return $serviceRequest->generate();
        });


        $entries = [];

        // Patient
        $entries[] = [
            'resource' => $patientResource,
            'request' => [
                'method' => 'PUT',
                'url' => 'Patient/'.$patientResource['id'],
            ],
        ];

        // Practitioner
        $entries[] = [
            'resource' => $practitionerResource,
            'request' => [
                'method' => 'PUT',
                'url' => 'Practitioner/'.$practitionerResource['id'],
            ],
        ];

        // Encounter
        $entries[] = [
            'resource' => $encounterResource,
            'request' => [
                'method' => 'PUT',
                'url' => 'Encounter/'.$encounterResource['id'],
            ],
        ];

        // Vital Signs
        $entries[] = [
            'resource' => $observationResourceSv,
            'request' => [
                'method' => 'PUT',
                'url' => 'Observation/'.$observationResourceSv['id'],
            ],
        ];

        // Physical Examination
        $entries[] = [
            'resource' => $observationResourceEf,
            'request' => [
                'method' => 'PUT',
                'url' => 'Observation/'.$observationResourceEf['id'],
            ],
        ];

        // background
        $entries[] = [
            'resource' => $observationResourceAc,
            'request' => [
                'method' => 'PUT',
                'url' => 'Observation/'.$observationResourceAc['id'],
            ],
        ];

        // Conditions
        foreach($conditionResources as $conditionResource) {
            $entries[] = [
                'resource' => $conditionResource,
                'request' => [
                    'method' => 'PUT',
                    'url' => 'Condition/'.$conditionResource['id'],
                ],
            ];
        }

        // MedicationRequests
        foreach($medicationRequestResources as $medicationRequestResource) {
            $entries[] = [
                'resource' => $medicationRequestResource,
                'request' => [
                    'method' => 'PUT',
                    'url' => 'MedicationRequest/'.$medicationRequestResource['id'],
                ],
            ];
        }

        // ServiceRequests (servicios)
        foreach($serviceRequestResources as $serviceRequestResource) {
            $entries[] = [
                'resource' => $serviceRequestResource,
                'request' => [
                    'method' => 'PUT',
                    'url' => 'ServiceRequest/'.$serviceRequestResource['id'],
                ],
            ];
        }

        // ServiceRequests (interconsultas)
        foreach($serviceRequestResourcesInt as $serviceRequestResource) {
            $entries[] = [
                'resource' => $serviceRequestResource,
                'request' => [
                    'method' => 'PUT',
                    'url' => 'ServiceRequest/'.$serviceRequestResource['id'],
                ],
            ];
        }

        $data = [
            "resourceType" => "Bundle",
            "type" => "transaction",
            "entry" => $entries,
        ];

        return $data;
    }
}
