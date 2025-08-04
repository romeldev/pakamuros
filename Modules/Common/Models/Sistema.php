<?php
namespace Modules\Common\Models;

use App\Models\ModelSIGH;
use Illuminate\Support\Facades\Storage;

class Sistema extends ModelSIGH {

    public $parametros;

    public function __construct()
    {
        $this->reload();
    }

    public function reload()
    {
        $this->parametros = Parametro::all();
    }


    public function getValue($key)
    {
        $parts = explode('.', $key);
        if(count($parts)!=2) return null;
        $param = $this->parametros->where('Tipo', $parts[0])->where('Codigo', $parts[1])->first();
        return $param? $param->ValorTexto: null;
    }

    public function updateValue($key, $value)
    {
        $parts = explode('.', $key);
        $parametro = Parametro::where(['Tipo' => $parts[0], 'Codigo' => $parts[1]])->first();
        if($parametro==null){
            $parametro = new Parametro([
                'IdParametro' => Parametro::orderBy('IdParametro', 'desc')->first()->IdParametro + 1,
                'Tipo' => $parts[0],
                'Codigo' => $parts[1],
            ]);
        }

        $parametro->ValorTexto = $value;
        $parametro->Manual = false;
        $parametro->save();

        // encontrar el index del parametro en la coleccion
        $index = $this->parametros->search(function($item, $key) use ($parametro) {
            return $item->IdParametro == $parametro->IdParametro;
        });

        if($index!==false) {
            // reemplazar el parametro en la coleccion
            $this->parametros->splice($index, 1, [$parametro]);
        }else {
            // agregar parametro a la coleccion
            $this->parametros->push($parametro);
        }
    }

    public function saveGeneral($request)
    {
        $this->updateValue('DATOS_GENERALES.NOMBRE_ANIO', $request->NombreAnio);
        $this->updateValue('DATOS_GENERALES.NOMBRE', $request->Nombre);
        $this->updateValue('DATOS_GENERALES.DIRECCION', $request->Direccion);
        $this->updateValue('DATOS_GENERALES.TELEFONO', $request->Telefono);
        $this->updateValue('DATOS_GENERALES.CODIGO', $request->Codigo);
        $this->updateValue('DATOS_GENERALES.CATEGORIA', $request->Categoria);
        $this->updateValue('DATOS_GENERALES.RUC_EESS', $request->Ruc);
    }

    public function saveReniec($request)
    {
        $this->updateValue('RENIEC.APP', $request->App);
        $this->updateValue('RENIEC.USUARIO', $request->Usuario);
        $this->updateValue('RENIEC.CLAVE', $request->Clave);
    }

    public function saveLogos($request)
    {
        if($request->App) {
            $pathApp = $this->saveImage($request->App, 'app');
            $this->updateValue('IMAGEN.APP', $pathApp);
        }
        if($request->Hospital) {
            $pathHospital = $this->saveImage($request->Hospital, 'hospital');
            $this->updateValue('IMAGEN.HOSPITAL', $pathHospital);

            // $path = $this->saveImageLogo($request->Hospital, 'hospital');
            // $this->updateValue('IMAGEN.LOGO_HOSPITAL', $path);
        }
        if($request->Region) {
            $pathRegion = $this->saveImage($request->Region, 'region');
            $this->updateValue('IMAGEN.REGION', $pathRegion);

            // $path = $this->saveImageLogo($request->Region, 'region');
            // $this->updateValue('IMAGEN.LOGO_REGION', $path);
        }
        if($request->Cabecera) {
            $pathCabecera = $this->saveImage($request->Cabecera, 'cabecera');
            $this->updateValue('IMAGEN.CABECERA', $pathCabecera);

            // $path = $this->saveImageLogo($request->Cabecera, 'region');
            // $this->updateValue('IMAGEN.LOGO_CABECERA', $path);
        } elseif ($request->Cabecera === null) {
            $this->updateValue('IMAGEN.CABECERA', null);
        }
    }

    public function saveConsultaSis($request)
    {
        $this->updateValue('CONSULTA_SIS.URL', $request->Url);
        $this->updateValue('CONSULTA_SIS.DNI', $request->Dni);
        $this->updateValue('CONSULTA_SIS.USUARIO', $request->Usuario);
        $this->updateValue('CONSULTA_SIS.CLAVE', $request->Clave);
    }

    public function saveFacturacion($request)
    {
        $this->updateValue('FACTURACION.URL', $request->Url);
        $this->updateValue('FACTURACION.TOKEN', $request->Token);
    }

    public function saveSoasis($request)
    {
        $this->updateValue('SOASIS.WEBSERVICE', $request->Webservice);
        $this->updateValue('SOASIS.CANAL', $request->Canal);
        $this->updateValue('SOASIS.USUARIO', $request->Usuario);
        $this->updateValue('SOASIS.AUTORIZACION', $request->Autorizacion);
        $this->updateValue('SOASIS.PASSWORD_ZIP', $request->PasswordZip);
        $this->updateValue('SOASIS.SETISIS_URL', $request->SetisisUrl);
    }

    public function saveRefcon($request)
    {
        $this->updateValue('REFCON.IP_CLIENT', $request->IpClient);
        $this->updateValue('REFCON.USERNAME', $request->Username);
        $this->updateValue('REFCON.URL_INTEROP', $request->UrlInterop);
        $this->updateValue('REFCON.URL_INTEGRA', $request->UrlIntegra);
        $this->updateValue('REFCON.PASSWORD', $request->Password);
    }

    public function savePkCenter($request)
    {
        $this->updateValue('PKCENTER.URL', $request->Url);
        $this->updateValue('PKCENTER.TOKEN', $request->Token);

        $oldClient = (array) $this->getValue('PKCENTER.OAUTH_CLIENT_SERVER');
        $newClient = json_decode($request->OAuthClientServer, true);
        $change = $oldClient!==$newClient;

        $this->updateValue('PKCENTER.OAUTH_CLIENT_SERVER', json_encode($newClient));
        if($change) {
            $this->updateValue('PKCENTER.OAUTH_CLIENT_SERVER_TOKEN', null);
        }
    }

    public function saveArfsis($request)
    {
        $this->updateValue('ARFSIS.URL', $request->Url);
        $this->updateValue('ARFSIS.USUARIO', $request->Usuario);
        $this->updateValue('ARFSIS.CLAVE', $request->Clave);
        $this->updateValue('ARFSIS.ACTIVO', $request->Activo);
        $this->updateValue('ARFSIS.PKOC_ACTIVO', $request->PkocActivo);
        $this->updateValue('ARFSIS.PKOC_URL', $request->PkocUrl);
    }

    public function saveDiabetes($request)
    {
        $this->updateValue('CDC_DIABETES.ClientId', $request->ClientId);
        $this->updateValue('CDC_DIABETES.ClientSecret', $request->ClientSecret);
        $this->updateValue('CDC_DIABETES.GrantType', $request->GrantType);
        $this->updateValue('CDC_DIABETES.UrlAuth', $request->UrlAuth);
        $this->updateValue('CDC_DIABETES.UrlService', $request->UrlService);
    }

    public function saveMigraciones($request)
    {
        $this->updateValue('MIGRACIONES.URL', $request->Url);
        $this->updateValue('MIGRACIONES.USERNAME', $request->Username);
        $this->updateValue('MIGRACIONES.PASSWORD', $request->Password);
        $this->updateValue('MIGRACIONES.IP', $request->Ip);
        $this->updateValue('MIGRACIONES.NIVELACCESO', $request->NivelAcceso);
    }

    public function saveHisMinsa($request)
    {
        $this->updateValue('HISMINSA.LISTARPERIODOS', $request->ListarPeriodos);
        $this->updateValue('HISMINSA.CONSULTARPERIODO', $request->ConsultarPeriodo);
        $this->updateValue('HISMINSA.REGISTRARATENCION', $request->RegistrarAtencion);
        $this->updateValue('HISMINSA.ELIMINARATENCION', $request->EliminarAtencion);
        $this->updateValue('HISMINSA.USERNAME', $request->Username);
        $this->updateValue('HISMINSA.IPCLIENT', $request->IpClient);
    }

    public function saveFirma($request)
    {
        $this->updateValue('FIRMA.CLIENT_ID', $request->ClientId);
        $this->updateValue('FIRMA.CLIENT_SECRET', $request->ClientSecret);
        $this->updateValue('FIRMA.TOKEN_URL', $request->TokenUrl);
    }


    public function saveCore($request)
    {
        $this->updateValue('CORE.URL_PKM_TOOLKIT', $request->UrlPkmToolkit);
    }

    public function getCoreAttribute()
    {
        return (object)[
            'UrlPkmToolkit' => $this->getValue('CORE.URL_PKM_TOOLKIT'),
        ];
    }

    public function saveSusalud($request)
    {
        $this->updateValue('SUSALUD.PASARELA_URL', $request->PasarelaUrl);
        $this->updateValue('SUSALUD.PASARELA_USERNAME', $request->PasarelaUsername);
        $this->updateValue('SUSALUD.PASARELA_PASSWORD', $request->PasarelaPassword);

        $this->updateValue('SUSALUD.REGAFI_URL', $request->RegafiUrl);
        $this->updateValue('SUSALUD.REGAFI_USERNAME', $request->RegafiUsername);
        $this->updateValue('SUSALUD.REGAFI_PASSWORD', $request->RegafiPassword);

        $this->updateValue('SUSALUD.LOGACRE_MQ_HOST', $request->LogacreMqHost);
        $this->updateValue('SUSALUD.LOGACRE_MQ_PORT', $request->LogacreMqPort);
        $this->updateValue('SUSALUD.LOGACRE_MQ_MANAGER', $request->LogacreMqManager);
        $this->updateValue('SUSALUD.LOGACRE_MQ_CHANNEL', $request->LogacreMqChannel);
        $this->updateValue('SUSALUD.LOGACRE_MQ_QUEUE_IN', $request->LogacreMqQueueIn);
        $this->updateValue('SUSALUD.LOGACRE_MQ_QUEUE_OUT', $request->LogacreMqQueueOut);

        $this->updateValue('SUSALUD.CATALOGO_MQ_HOST', $request->CatalogoMqHost);
        $this->updateValue('SUSALUD.CATALOGO_MQ_PORT', $request->CatalogoMqPort);
        $this->updateValue('SUSALUD.CATALOGO_MQ_MANAGER', $request->CatalogoMqManager);
        $this->updateValue('SUSALUD.CATALOGO_MQ_CHANNEL', $request->CatalogoMqChannel);
        $this->updateValue('SUSALUD.CATALOGO_MQ_QUEUE_IN', $request->CatalogoMqQueueIn);
        $this->updateValue('SUSALUD.CATALOGO_MQ_QUEUE_OUT', $request->CatalogoMqQueueOut);
    }

    public function getSusaludAttribute($request)
    {
        return (object)[
            'PasarelaUrl' => $this->getValue('SUSALUD.PASARELA_URL'),
            'PasarelaUsername' => $this->getValue('SUSALUD.PASARELA_USERNAME'),
            'PasarelaPassword' => $this->getValue('SUSALUD.PASARELA_PASSWORD'),

            'RegafiUrl' => $this->getValue('SUSALUD.REGAFI_URL'),
            'RegafiUsername' => $this->getValue('SUSALUD.REGAFI_USERNAME'),
            'RegafiPassword' => $this->getValue('SUSALUD.REGAFI_PASSWORD'),

            'LogacreMqHost' => $this->getValue('SUSALUD.LOGACRE_MQ_HOST'),
            'LogacreMqPort' => $this->getValue('SUSALUD.LOGACRE_MQ_PORT'),
            'LogacreMqManager' => $this->getValue('SUSALUD.LOGACRE_MQ_MANAGER'),
            'LogacreMqChannel' => $this->getValue('SUSALUD.LOGACRE_MQ_CHANNEL'),
            'LogacreMqQueueIn' => $this->getValue('SUSALUD.LOGACRE_MQ_QUEUE_IN'),
            'LogacreMqQueueOut' => $this->getValue('SUSALUD.LOGACRE_MQ_QUEUE_OUT'),

            'CatalogoMqHost' => $this->getValue('SUSALUD.CATALOGO_MQ_HOST'),
            'CatalogoMqPort' => $this->getValue('SUSALUD.CATALOGO_MQ_PORT'),
            'CatalogoMqManager' => $this->getValue('SUSALUD.CATALOGO_MQ_MANAGER'),
            'CatalogoMqChannel' => $this->getValue('SUSALUD.CATALOGO_MQ_CHANNEL'),
            'CatalogoMqQueueIn' => $this->getValue('SUSALUD.CATALOGO_MQ_QUEUE_IN'),
            'CatalogoMqQueueOut' => $this->getValue('SUSALUD.CATALOGO_MQ_QUEUE_OUT'),
        ];
    }

    public function getLogosAttribute() 
    {
        return (object)[
            'App' => $this->getImageB64($this->getValue('IMAGEN.APP')),
            'Hospital' => $this->getImageB64($this->getValue('IMAGEN.HOSPITAL')),
            'Region' => $this->getImageB64($this->getValue('IMAGEN.REGION')),
            'Cabecera' => $this->getImageB64($this->getValue('IMAGEN.CABECERA')),
        ];
    }

    public function getGeneralAttribute()
    {
        return (object)[
            'Nombre' => $this->getValue('DATOS_GENERALES.NOMBRE'),
            'Direccion' => $this->getValue('DATOS_GENERALES.DIRECCION'),
            'Telefono' => $this->getValue('DATOS_GENERALES.TELEFONO'),
            'Codigo' => $this->getValue('DATOS_GENERALES.CODIGO'),
            'Categoria' => $this->getValue('DATOS_GENERALES.CATEGORIA'),
            'Ruc' => $this->getValue('DATOS_GENERALES.RUC_EESS'),
            'NombreAnio' => $this->getValue('DATOS_GENERALES.NOMBRE_ANIO'),
        ];
    }

    public function getReniecAttribute()
    {
        return (object)[
            'App' => $this->getValue('RENIEC.APP'),
            'Usuario' => $this->getValue('RENIEC.USUARIO'),
            'Clave' => $this->getValue('RENIEC.CLAVE'),
        ];
    }

    public function getConsultaSisAttribute()
    {
        return (object)[
            'Url' => $this->getValue('CONSULTA_SIS.URL'),
            'Dni' => $this->getValue('CONSULTA_SIS.DNI'),
            'Usuario' => $this->getValue('CONSULTA_SIS.USUARIO'),
            'Clave' => $this->getValue('CONSULTA_SIS.CLAVE'),
        ];
    }

    public function getFacturacionAttribute()
    {
        return (object)[
            'Url' => $this->getValue('FACTURACION.URL'),
            'Token' => $this->getValue('FACTURACION.TOKEN'),
        ];
    }

    public function getSoasisAttribute()
    {
        return (object)[
            'Webservice' => $this->getValue('SOASIS.WEBSERVICE'),
            'Canal' => $this->getValue('SOASIS.CANAL'),
            'Usuario' => $this->getValue('SOASIS.USUARIO'),
            'Autorizacion' => $this->getValue('SOASIS.AUTORIZACION'),
            'PasswordZip' => $this->getValue('SOASIS.PASSWORD_ZIP'),
            'SetisisUrl' => $this->getValue('SOASIS.SETISIS_URL'),
        ];
    }

    public function getRefconAttribute()
    {
        return (object)[
            'IpClient' => $this->getValue('REFCON.IP_CLIENT'),
            'Username' => $this->getValue('REFCON.USERNAME'),
            'UrlInterop' => $this->getValue('REFCON.URL_INTEROP'),
            'UrlIntegra' => $this->getValue('REFCON.URL_INTEGRA'),
            'Password' => $this->getValue('REFCON.PASSWORD'),
        ];
    }

    public function getPkCenterAttribute()
    {
        $client = $this->getValue('PKCENTER.OAUTH_CLIENT_SERVER');
        $token = $this->getValue('PKCENTER.OAUTH_CLIENT_SERVER_TOKEN');

        return (object)[
            'Url' => $this->getValue('PKCENTER.URL'),
            'Token' => $this->getValue('PKCENTER.TOKEN'),
            'OAuthClientServer' => $client,
            'OAuthClientServerToken' => $token,
            // 'OAuthClientServer' => json_decode($client, true),
            // 'OAuthClientServerToken' => json_decode($token, true),
        ];
    }

    public function getArfsisAttribute()
    {
        return (object)[
            'Url' => $this->getValue('ARFSIS.URL'),
            'Usuario' => $this->getValue('ARFSIS.USUARIO'),
            'Clave' => $this->getValue('ARFSIS.CLAVE'),
            'Activo' => $this->getValue('ARFSIS.ACTIVO'),
            'PkocActivo' => $this->getValue('ARFSIS.PKOC_ACTIVO'),
            'PkocUrl' => $this->getValue('ARFSIS.PKOC_URL'),
        ];
    }

    public function getDiabetesAttribute()
    {
        return (object)[
            'ClientId' => $this->getValue('CDC_DIABETES.ClientId'),
            'ClientSecret' => $this->getValue('CDC_DIABETES.ClientSecret'),
            'GrantType' => $this->getValue('CDC_DIABETES.GrantType'),
            'UrlAuth' => $this->getValue('CDC_DIABETES.UrlAuth'),
            'UrlService' => $this->getValue('CDC_DIABETES.UrlService'),
        ];
    }

    public function getMigracionesAttribute()
    {
        return (object)[
            'Url' => $this->getValue('MIGRACIONES.URL'),
            'Username' => $this->getValue('MIGRACIONES.USERNAME'),
            'Password' => $this->getValue('MIGRACIONES.PASSWORD'),
            'Ip' => $this->getValue('MIGRACIONES.IP'),
            'NivelAcceso' => $this->getValue('MIGRACIONES.NIVELACCESO'),
        ];
    }

    public function getHisMinsaAttribute()
    {
        return (object)[
            'ListarPeriodos' => $this->getValue('HISMINSA.LISTARPERIODOS'),
            'ConsultarPeriodo' => $this->getValue('HISMINSA.CONSULTARPERIODO'),
            'RegistrarAtencion' => $this->getValue('HISMINSA.REGISTRARATENCION'),
            'EliminarAtencion' => $this->getValue('HISMINSA.ELIMINARATENCION'),
            'Username' => $this->getValue('HISMINSA.USERNAME'),
            'IpClient' => $this->getValue('HISMINSA.IPCLIENT'),
        ];
    }


    public function getFirmaAttribute()
    {
        return (object)[
            'ClientId' => $this->getValue('FIRMA.CLIENT_ID'),
            'ClientSecret' => $this->getValue('FIRMA.CLIENT_SECRET'),
            'TokenUrl' => $this->getValue('FIRMA.TOKEN_URL'),
        ];
    }

    public function getImageB64($path)
    {
        if( trim($path)!=="" && Storage::disk('public')->exists($path)){
            $ext = explode('.', $path)[1];
            $content64 = base64_encode(Storage::disk('public')->get($path));
            return "data:image/{$ext};base64,{$content64}";
        }else {
            return null;
        }
    }

    public function saveImage($base64Image, $name)
    {
        if(!$name) $name = 'image_' . time();

        $ext = explode('/', mime_content_type($base64Image))[1];

        $content64 = explode(',', $base64Image)[1];

        $filename = "{$name}.{$ext}";

        $path = "logo/{$filename}";

        Storage::disk('public')->put($path, base64_decode($content64));

        return $path;
    }


    public function saveImageLogo($base64Image, $name)
    {
        // eliminar logo anterior
        $path = $this->getValue('IMAGEN.LOGO_'.strtoupper($name));
        if(Storage::disk('public')->exists($path)) Storage::disk('public')->delete($path);

        $name = $name.'_'. time();

        $ext = explode('/', mime_content_type($base64Image))[1];

        $content64 = explode(',', $base64Image)[1];

        $filename = "{$name}.{$ext}";

        $path = "logo/{$filename}";

        Storage::disk('public')->put($path, base64_decode($content64));

        return $path;
    }
}
