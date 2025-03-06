<?php

namespace Modules\Refcon\Services;

class RefconTablaCodigo
{
    private $codigos = [
        'saveContrareferencia' => [
            '0000' => 'Registro exitoso',
            '6000' => 'Mensaje de error de registro, validación de los campos requeridos, formatos y valores.',
            '9000' => 'Error del servicio.',
        ],

        'recibirReferenciaPaciente' => [
            '0000' => 'Operación correcta',
            '0001' => 'No se encontró registro de la referencia',
            '0002' => 'Verificar la fecha de fechaCita y horaCita ya que no coincide en el registro',
            '6000' => 'Mensaje de error de registro, validación de los campos requeridos, formatos y valores.',
            '9000' => 'Error del servicio.',
        ],

        'listadoUps' => [
            '0000' => 'Consulta Satisfactoria',
            '0001' => 'No se han encontrado UPS para la IPRESS destino.',
            '6000' => 'Mensaje de error de registro, validación de los campos requeridos, formatos y valores.',
            '9000' => 'Error del servicio.',
        ],

        'consultaReferencia' => [
            '0000' => 'Consulta Satisfactoria',
            '0001' => 'No se encontró registro',
            '6000' => 'Mensaje de error de registro, validación de los campos requeridos, formatos y valores.',
            '9000' => 'Error del servicio.',
        ],

        'saveReferencia' => [
            '0000' => 'Registro Satisfactoria',
            '6000' => 'Mensaje de error de registro, validación de los campos requeridos, formatos y valores.',
            '9000' => 'Error del servicio.',
        ],

        'consultaBandejaReferidosRecibidos' => [
            '0000' => 'Consulta exitosa.',
            '6000' => 'Mensaje de error de registro, validación de los campos requeridos, formatos y valores.',
            '9000' => 'Error del servicio.',
        ],

        'recibirCita' => [
            '0000' => 'Registro exitoso.',
            '6000' => 'Mensaje de error de registro, validación de los campos requeridos, formatos y valores.',
            '9000' => 'Error del servicio.',
        ],

        'consultaBandejaReferidosEnviados' => [
            '0000' => 'Consulta exitosa.',
            '6000' => 'Mensaje de error de registro, validación de los campos requeridos, formatos y valores.',
            '9000' => 'Error del servicio.',
        ],

    ];
}