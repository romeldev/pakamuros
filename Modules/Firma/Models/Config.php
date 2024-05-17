<?php
namespace Modules\Firma\Models;

use App\Models\ModelDOC;
use Illuminate\Support\Facades\Crypt;

class Config
{
    // Unico Doc. Avanzado:
    // -----------------------
    // FTA: Firma Principal
    // FA : Firma Adicional
    // VBA: Visto Bueno


    // Masivo Automatico:
    // -----------------------
    // FTauto: Firma Principal
    // FAauto: Firma Adicional
    // VBauto: Visto Bueno

    public static function url()
    {
        return url("");
    }

    public static function enconde($config)
    {
        return base64_encode(json_encode($config, JSON_UNESCAPED_SLASHES));
    }

    public static function default($id, $customConfig=[])
    {
        $defaultConfig = self::defaultConfig($id);

        dd($defaultConfig);
        
        $config = array_replace_recursive($defaultConfig, $customConfig);
        return $config;
    }

    public static function simple($id, $customConfig=[])
    {
        $defaultConfig = self::defaultSimple($id);
        $config = array_replace_recursive($defaultConfig, $customConfig);
        return $config;
    }

    public static function masiva($id, $customConfig=[])
    {
        $defaultConfig = self::defaultMasiva($id);
        $config = array_replace_recursive($defaultConfig, $customConfig);
        return $config;
    }


    public static function defaultConfig($id=null)
    {
        $url = self::url();
        return [
            'ejemplo_codigo' => 'firma_simple',
            'title' => 'Firma Simple',
            'message' => 'Firmando el archivo',
            'message_ok' => 'Archivo firmado correctamente',
            'callback_ok' => 'modal_firma_ok',
            'token' => '123',
            'fecha' => date("Y-m-d H:i:s"),
            'ruc' => "20453744168",
            'dni' => "12345678",
            'pagina' => 1,
            'expedientestamp' => "",
            'numerostamp' => "Ejemplo Simple",
            'fechastamp' => "",
            'local' => "GRC - SIS - admin", //dependencia_inicial-unidadorganica_inicial-cargo_inicial
            'localfull' => "Gobierno Regional Cajamarca - Sistemas - Administrador", //dependencia-unidadorganica-cargo
            'firmamasiva' => false,
            'firmatitularavanzada' => false,
            'esmultiple' => false,
            'esmultipledestino' => false,
            // 'modo' => "FT", // Firma Titular
            'modo' => "FAA",
            'razon' => "Soy el autor del documento",
            'numerar' => false,
            'stampposxy' => true,
            'firmax' => 200,
            'firmay' => 400,
            'firmaw' => 140, //ancho de firma
            'firmah' => 34, //alto de firma
            'novalidarfirmante' => true,
            'rutalogos' => $url,
            'logos' => [
                'firma' => "/img/firma/logos/firma.png",
                'sello_cargo' => "/img/firma/logos/sello_cargo.png",
                'sello_observado' => "/img/firma/logos/sello_observado.png",
                'sello_vb' => "/img/firma/logos/sello_vb.png",
                'sello_firma_ad' => "/img/firma/logos/sello_firma_ad.png",
            ],
            'rutabajada' => "{$url}/api/firma/bajar/{$id}",
            'rutasubida' => "{$url}/api/firma/subir/{$id}",
            'rutaerror' => "{$url}/api/firma/error/{$id}",
        ];
    }


    public static function defaultSimple($id)
    {
        $url = self::url();
        return [
            'ejemplo_codigo' => 'firma_simple',
            'title' => 'Firma Simple',
            'message' => 'Firmando el archivo',
            'message_ok' => 'Archivo firmado correctamente',
            'callback_ok' => 'modal_firma_ok',
            'token' => '123',
            'fecha' => date("Y-m-d H:i:s"),
            'ruc' => "20453744168",
            'dni' => "12345678",
            'pagina' => 1,
            'expedientestamp' => "",
            'numerostamp' => "Ejemplo Simple",
            'fechastamp' => "",
            'local' => "GRC - SIS - admin", //dependencia_inicial-unidadorganica_inicial-cargo_inicial
            'localfull' => "Gobierno Regional Cajamarca - Sistemas - Administrador", //dependencia-unidadorganica-cargo
            'firmamasiva' => false,
            'firmatitularavanzada' => false,
            'esmultiple' => false,
            'esmultipledestino' => false,
            // 'modo' => "FT", // Firma Titular
            'modo' => "FAA",
            'razon' => "Soy el autor del documento",
            'numerar' => false,
            'stampposxy' => true,
            'firmax' => 200,
            'firmay' => 400,
            'firmaw' => 140, //ancho de firma
            'firmah' => 34, //alto de firma
            'novalidarfirmante' => true,
            'rutalogos' => $url,
            'logos' => [
                'firma' => "/img/firma/logos/firma.png",
                'sello_cargo' => "/img/firma/logos/sello_cargo.png",
                'sello_observado' => "/img/firma/logos/sello_observado.png",
                'sello_vb' => "/img/firma/logos/sello_vb.png",
                'sello_firma_ad' => "/img/firma/logos/sello_firma_ad.png",
            ],
            'rutabajada' => "{$url}/api/firma/bajar/{$id}",
            'rutasubida' => "{$url}/api/firma/subir/{$id}",
            'rutaerror' => "{$url}/api/firma/error/{$id}",
        ];
    }

    public static function defaultMasiva($id)
    {
        $url = self::url();
        return [
            'ejemplo_codigo' => 'firma_multiple_automatico',
            'title' => 'Firma Múltiple Automática',
            'message' => 'Firmando los documentos',
            'callback_ok' => 'modal_firma_ok',
            'token' => '123',
            'fecha' => date("Y-m-d H:i:s"),
            'ruc' => "20453744168",
            'dni' => "12345678",
            'pagina' => 1,
            'expedientestamp' => "",
            'numerostamp' => "Ejemplo Múltiple Automático",
            'fechastamp' => "",
            'local' => "GRC - SIS - admin", //dependencia_inicial-unidadorganica_inicial-cargo_inicial
            'localfull' => "Gobierno Regional Cajamarca - Sistemas - Administrador", //dependencia-unidadorganica-cargo
            'firmamasiva' => true,
            'firmatitularavanzada' => false,
            'esmultiple' => false,
            'esmultipledestino' => false,
            // 'modo' => "FTA", // Firma Titular Avanzada
            // 'modo' => "VBA", // Visto Bueno Avanzado
            // 'modo' => "FA", // Firma Adicional Avanzada
            'modo' => 'FT',
            'razon' => "Soy el autor del documento",
            'numerar' => false,
            'stampposxy' => true,
            'firmax' => 0,
            'firmay' => 0,
            'firmaw' => 140, //ancho de firma
            'firmah' => 34, //alto de firma
            'novalidarfirmante' => true,
            'rutalogos' => $url,
            'logos' => [
                'firma' => "/img/firma/logos/firma.png",
                'sello_cargo' => "/img/firma/logos/sello_cargo.png",
                'sello_observado' => "/img/firma/logos/sello_observado.png",
                'sello_vb' => "/img/firma/logos/sello_vb.png",
                'sello_firma_ad' => "/img/firma/logos/sello_firma_ad.png",
            ],
            'rutabajada' => "{$url}/api/firma/orden/{$id}",
            'rutasubida' => "{$url}/api/firma/orden/{$id}",
            'rutaerror' => "{$url}/api/firma/orden/{$id}",
        ];
    }

}