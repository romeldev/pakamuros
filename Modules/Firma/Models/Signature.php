<?php
namespace Modules\Firma\Models;

use App\Core\Pktool;
use App\SIGH\Models\Common\Empleado;
use Modules\Common\Models\Establecimiento;
use PhpOffice\PhpSpreadsheet\Calculation\MathTrig\Sign;
use Tymon\JWTAuth\Facades\JWTAuth;
use Symfony\Component\Filesystem\Filesystem;

class Signature
{
    public $url;

    public $config = [];

    public $meta = [];

    public $id;

    public function __construct()
    {
        $this->url = url("");
    }

    public function setConfig($value=[])
    {
        return $this->config = $value;
    }

    public function setMeta($value=[])
    {
        return $this->meta = $value;
    }

    public function config($id=null)
    {
        if($id==null) {
            $id = $this->generateJWTID();
        }

        $defaultConfig = $this->defaultConfig($id);
        $customConfig = $this->config;

        $config = array_replace_recursive($defaultConfig, $customConfig);

        $config['token'] = $this->meta['token']?? 'default';

        return $config;
    }

    public function generateJWTID()
    {
        $id = JWTAuth::claims(['meta' => $this->meta])
            ->fromUser(new JWTSubject())
            ;
        return $id;
    }

    public function defaultConfig($id=null)
    {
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
            'rutalogos' => $this->url,
            'logos' => [
                'firma' => "/img/firma/logos/firma.png",
                'sello_cargo' => "/img/firma/logos/sello_cargo.png",
                'sello_observado' => "/img/firma/logos/sello_observado.png",
                'sello_vb' => "/img/firma/logos/sello_vb.png",
                'sello_firma_ad' => "/img/firma/logos/sello_firma_ad.png",
            ],
            'rutabajada' => "{$this->url}/api/firma/bajar/{$id}",
            'rutasubida' => "{$this->url}/api/firma/subir/{$id}",
            'rutaerror' => "{$this->url}/api/firma/error/{$id}",
        ];
    }

    public static function enconde($config)
    {
        return base64_encode(json_encode($config, JSON_UNESCAPED_SLASHES));
    }

    public static function decodeToken($value)
    {
        return JWTAuth::setToken($value)->getPayload();
    }

    public static function generateFolder($prefix='orden')
    {
        $path = path('app', 'firma', 'tmp', $prefix.'_'. uniqid());
        $folder = storage_path($path);
        if (!file_exists($folder)) mkdir($folder, 0777, true);
        return $folder;
    }

    public static function generateZip($meta)
    {
        $folder = self::generateFolder('orden');

        $docs = Documento::whereIn('IdDocumento', $meta->docs)->get();

        $defaultConfig = self::multipleConfig($meta->user_id);

        $defaultConfig = array_replace_recursive($defaultConfig, (array) $meta->config);

        $configs = [];
        foreach ($docs as $key => $doc) {
            $config = $defaultConfig;

            $config['firmay'] = $config['firmay']+ ($key * 200);

            $config['codigo'] = $doc->IdDocumento;
            $config['titulo'] = $doc->Config['Titulo']?? 'Ninguno';
            $configs[] = $config;

            // Guardar documento en el folder
            $filename = "documento_{$doc->IdDocumento}.pdf";
            $contents = $doc->content();
            file_put_contents(path($folder, $filename), $contents);
        }

        // dd($configs);

        // Guardar archivo de configuraciones
        $configDocs['documentos'] = $configs;
        $configDocsText = json_encode($configDocs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        file_put_contents(path($folder, 'config.txt'), $configDocsText);

        // Generar archivo zip
        $folderZip = $folder.'.7z';
        Pktool::exec([
            'action' => 'sevenzipped',
            'input' => $folder,
            'output' => $folderZip
        ]);

        Signature::removeFolder($folder);

        return $folderZip;
    }

    public static function multipleConfig($userId)
    {
        $empleado = Empleado::find($userId);

        $estab = Establecimiento::firstWhere('Codigo', param('DATOS_GENERALES.CODIGO'));

        $fechastamp = $estab->Distrito->Nombre . ', ' . now()->locale('es')->isoFormat('LL');

        $ruc = param('DATOS_GENERALES.RUC_EESS');

        $fecha = now()->format('Y-m-d H:i:s');

        $dni = $empleado->NroDocumento;

        $local = $estab->Nombre;

        $config = [
            'title' => 'Titulo Estatico',
            'token' => '123456789',
            'fecha' => $fecha,
            'ruc' => $ruc,
            'dni' => $dni,
            'pagina' => 1,
            'expedientestamp' => "",
            'numerostamp' => "Ejemplo multiple",
            'fechastamp' => $fechastamp,
            'local' => $local,
            'localfull' => "HGJ - Sistemas - Desarrollador",
            'firmatitularavanzada' => false,
            'esmultiple' => false,
            'esmultipledestino' => false,
            'razon' => 'Soy el autor del documento',
            'numerar' => false,
            'novalidarfirmante' => true,
            
            'modo' => 'FTauto',
            'firmamasiva' => true,
            'stampposxy' => true,
            'firmax' => 0,
            'firmay' => 0,
            'firmaw' => 140,
            'firmah' => 34,
        ];

        return $config;
    }

    public static function removeFolder($path)
    {
        if (file_exists($path)) {
            $fs = new Filesystem();
            $x = $fs->remove($path);
            return true;
        }else {
            return false;
        }
    }

    public static function removeFile($path)
    {
        if (file_exists($path)) {
            unlink($path);
            return true;
        }else {
            return false;
        }
    }
}