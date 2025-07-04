<?php

namespace Modules\Susalud\Services\Siteds;

use Modules\Susalud\Models\WsException;

class CodeExceptionService
{
    public function findByCode(?String $code)
    {
        if(trim($code) == '') {
            return "Código de error no presente en la respuesta";
        }

        $item = WsException::firstWhere('CO_ERRWS', $code);

        if(!$item) {
            return "{$code} - Descripcion no disponible para el código de respuesta";
        }

        return $code . '- '. $item->DE_ERRWS;
    }

    public function findByCodeOld(?String $code)
    {
        if(trim($code) == '') {
            return "Código de error no presente en la respuesta";
        }

        $items = collect($this->items());

        $item = $items->firstWhere('code', $code);

        if(!$item) {
            return "{$code} - Descripcion no disponible para el código de respuesta";
        }

        return $code . '- '. $item['message'];
    }

    public function items()
    {
        return [
            [ 'code' => '0000', 'message' => 'Todo correcto' ],
            [ 'code' => '0010', 'message' => 'Estructura XML de entrada no corresponde a la definida' ],
            [ 'code' => '0020', 'message' => 'Error ocurrido en el flujo de proceso' ],
            [ 'code' => '0030', 'message' => 'LA VERSIÓN DEL SITEDS EN USO NO ES OFICIAL' ],
            [ 'code' => '0100', 'message' => 'Transacción no utilizada por la IAFAS' ],
            [ 'code' => '0110', 'message' => 'No ingreso código de Usuario' ],
            [ 'code' => '0200', 'message' => 'No ingreso Código de excepción' ],
            [ 'code' => '0210', 'message' => 'Código de excepción no existe' ],
            [ 'code' => '0300', 'message' => 'No ingreso nombre de Transacción Activa' ],
            [ 'code' => '0310', 'message' => 'No existe el nombre de la transacción' ],
            [ 'code' => '0320', 'message' => 'No ingreso fecha de inicio' ],
            [ 'code' => '0330', 'message' => 'Longitud de Fecha Inicio diferente de 8' ],
            [ 'code' => '0340', 'message' => 'Formato de Fecha Inicio incorrecta' ],
            [ 'code' => '0350', 'message' => 'No ingreso fecha de Fin' ],
            [ 'code' => '0360', 'message' => 'Longitud de Fecha Fin diferente de 8' ],
            [ 'code' => '0370', 'message' => 'Formato de Fecha Fin incorrecta' ],
            [ 'code' => '0400', 'message' => 'No ingreso código de IAFAS' ],
            [ 'code' => '0401', 'message' => 'El estado del asegurado NO es VIGENTE' ],
            [ 'code' => '0410', 'message' => 'No existe código de IAFAS en BD SUSALUD/No coincide el códigos del remitente ingresado como parámetro y el enviado en la Trama' ],
            [ 'code' => '0420', 'message' => 'No ingreso código de IPRESS' ],
            [ 'code' => '0430', 'message' => 'No existe código de IPRESS' ],
            [ 'code' => '0440', 'message' => 'La IPRESS no tiene convenio con la IAFAS' ],
            [ 'code' => '0500', 'message' => 'No ingreso trama de Transacción' ],
            [ 'code' => '0510', 'message' => 'No ingreso Descripción de data' ],
            [ 'code' => '0600', 'message' => 'No se encontro información referente a la busqueda' ],
            [ 'code' => '0700', 'message' => 'Problemas al generar el objeto JSON' ],
            [ 'code' => '0800', 'message' => 'No ingreso el número de la versión' ],
            [ 'code' => '0810', 'message' => 'El número de la versión es un campo numérico' ],
            [ 'code' => '0820', 'message' => 'No existe actualizaciones posteriores a la versión ingresada' ],
            [ 'code' => '0900', 'message' => 'La estructura xml no es la correcta (WS-Security estandarizada por OASIS v1.1)' ],
            [ 'code' => '0901', 'message' => 'El usuario o contraseña del tokenusername es null(WS-Security)' ],
            [ 'code' => '0902', 'message' => 'La contraseña a descifrar no tiene la estructura correcta(WS-Security)' ],
            [ 'code' => '0903', 'message' => 'Usuario y contraseña no encontrados en Base de datos(WS-Security)' ],
            [ 'code' => '0904', 'message' => 'Problemas al invocar la clase que descifra la contraseña(WS-Security)' ],
            [ 'code' => '1000', 'message' => 'No ingreso ningún filtro de busqueda' ],
            [ 'code' => '1002', 'message' => 'No existe url del web services expuesto por la IAFAS en BD' ],
            [ 'code' => '1004', 'message' => 'Aplicativo Siteds encontro código de excepción' ],
            [ 'code' => '1005', 'message' => 'Error al intentar acceder al WS de expuesto por la IAFAS' ],
            [ 'code' => '1006', 'message' => 'Ingresar el DNI o los datos completos del apellido paterno, apellido materno y nombre(s)' ],
            [ 'code' => '1007', 'message' => 'No existe carta de garantía para el afiliado' ],
            [ 'code' => '1008', 'message' => 'El afiliado se excedió en el límite anual de cobertura del Plan' ],
            [ 'code' => '1009', 'message' => 'Tipo de atención no permitida. Tomar contacto con su aseguradora (IAFAS)' ],
            [ 'code' => '1010', 'message' => 'No se permite el registro de accidentes.' ],
            [ 'code' => '1100', 'message' => 'No existe el afiliado en la base de datos de SUSALUD' ],
            [ 'code' => '1200', 'message' => 'Se excedio el número de registros de respuesta' ],
            [ 'code' => '1300', 'message' => 'No existe el afiliado en la base de datos de la IAFAS' ],
            [ 'code' => '1301', 'message' => 'El asegurado está en estado INACTIVO' ],
            [ 'code' => '1302', 'message' => 'El asegurado está en estado SUSPENDIDO' ],
            [ 'code' => '1303', 'message' => 'El asegurado está en estado ANULADO' ],
            [ 'code' => '1304', 'message' => 'El asegurado está en estado SIN COBERTURA' ],
            [ 'code' => '1400', 'message' => 'No se encontraron actualizaciones en Base de Datos SUSALUD' ],
            [ 'code' => '1500', 'message' => 'Error en los datos del Afiliado de la transacción en curso' ],
            [ 'code' => '1600', 'message' => 'El número de acreditación ya se encuentra registrada en SUSALUD' ],
            [ 'code' => '1601', 'message' => 'No se ha generado el número de autorización por datos errado del asegurado en la petición' ],
            [ 'code' => '9000', 'message' => 'Error de base de datos' ],
            [ 'code' => '9898', 'message' => 'En estos momentos no hay comunicación con la IAFAS' ],
            [ 'code' => '9999', 'message' => 'Error de webservice' ],
        ];
    }
}
