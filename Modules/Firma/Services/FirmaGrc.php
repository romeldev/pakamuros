<?php

namespace Modules\Firma\Services;



class FirmaGrc extends Model
{
    // 43707693: persona con tres nombres

    public static function param($IdDocIdentidad, $NroDocumento)
    {
        
    }


    public function paramFactory()
    {
        return [
            //	Cadena	Un token de acceso para las 3 URLS
            'token' => null,                
            //	Cadena	Fecha del servidor firmante, formato: Y-m-d H:M:S
            'fecha' => null,                
            //	Cadena	RUC de la institución para validar la firma.
            'ruc' => null,                  
            //	Cadena	Número de DNI de la persona que va a firmar.
            'dni' => null,                  
            //	Entero	Número de página donde firmará. Normalmente es la 1 cuando se tiene que colocar nomenclatura. Ej. OFICIO N° D001-SIGLAS.
            'pagina' => null,               
            //	Cadena	Número de Expediente para colocar en el documento al firmar.
            'expedientestamp' => null,      
            //	Cadena	Nomenclatura del documento para colocar al firmar
            'numerostamp' => null,          
            //	Cadena	Conformada por el nombre del lugar y la fecha: Cajamarca, 11 de abril de 2023
            'fechastamp' => null,           
            //	Cadena	Siglas que se componen del lugar donde se realiza la firma. Ej. SEDE – ADM – Abog.
            'local' => null,                
            //	Cadena	Lo mismo que local pero más completo. Ej. Sede Regional – Administración – Abogada
            'localfull' => null,            
            //	Booleano	Indica si lo que se está enviando a firmar son varios documentos o no
            'firmamasiva' => null,          
            //	Booleano	Indica si el documento que se está firmando es único a nivel de toda la Entidad.
            'firmatitularavanzada' => null, 
            //	Booleano	Indica si el documento que se va a firmar es múltiple. Por Ej. Oficio Múltiple
            'esmultiple' => null,           
            //	Booleano	Indica si el documento que se va a firmar tiene múltiples destinos
            'esmultipledestino' => null,    
            //	Cadena	FT: Firma Titular FE: Firma por Encargo
            'modo' => 'FTauto',                 
            //	Cadena	Soy el Autor del Documento Por Encargo
            'razon' => "Soy el autor del documento",                
            //	Booleano	Indica si se coloca la numeración en la firma. Esto se usa para plantillas donde se hacen autorizaciones, en ese caso no se numera.
            'numerar' => null,              
            //	Booleano	Indica si la firma se va a posicionar en algún lugar en especial.
            'stampposxy' => null,           
            //	Entero	Indica la posición X de la firma
            'firmax' => null,               
            //	Entero	Indica la posición Y de la firma
            'firmay' => null,               
            //	Entero	Ancho de la firma
            'firmaw' => null,               
            //	Entero	Alto de la firma
            'firmah' => null,               
            //	Cadena	Es la url de donde se va a descargar el archivo.
            'rutabajada' => null,           
            //	Cadena	Es la url donde se va a subir el archivo una vez firmado.
            'rutasubida' => null,           
            //	Cadena	Es la url que será llamada en caso de error al cerrar el firmador.
            'rutaerror' => null,            
            //	Cadena	Es la url desde donde se van a descargar los logos según el caso. Si se van a usar los logos del firmador, puede enviar este parámetro en blanco.
            'rutalogos' => null,            
            //	JSON	Es  un  diccionario  con  datos  de  los  logos,  esto  se complementa con la rutalogos: "firma": url o “”, "sello_cargo": url o “”, "sello_observado": url o “”, "sello_vb":  url o "", "sello_firma_ad": url o "",
            'Logos' => null,                
            //	Booleano	True o False
            'visible' => null,              
        ];

        // "token" => "e999205aa53b55e628a012ed1f939d366e84b655",
        // "fecha" => "2024-03-15 14:42:47",
        // "ruc" => "20453744168",
        // "dni" => "41051886",
        // "pagina" => 1,
        // "expedientestamp" => "",
        // "numerostamp" => "Receta N° 4",
        // "fechastamp" => "Jaén, 18 de marzo de 2024",
        // "local" => "SEDE - DIR. REG. TRANSF. DIG. - Técnico en Informática",
        // "localfull" => "Sede Regional - DIRECCIÓN REGIONAL DE TRANSFORMACIÓN DIGITAL - Técnico en Informática",
        // "firmamasiva" => false,
        // "firmatitularavanzada" => false,
        // "esmultiple" => false,
        // "esmultipledestino" => false,
        // "modo" => "FTauto",
        // "razon" => "Soy el autor del documento",
        // "numerar" => false,
        // "stampposxy" => true,
        // "firmax" => 200,
        // "firmay" => -150,
        // "firmaw" => 140,
        // "firmah" => 34,
        // "novalidarfirmante" => true,
        // "codigo" => 6,
        // "titulo" => "Ninguno"


        // "token" => '123456',
        // "rutabajada" => url("/api/firma/ordenes/$id/bajar"),
        // "rutasubida" => url("/api/firma/ordenes/$id/subir"),
        // "rutaerror" => url("/api/firma/ordenes/$id/error"),
        // "rutalogos" => "https://testmad3.hospitaljaen.gob.pe",
        // "logos" => [
        //     "firma" => "/media/001047/firmas/firma.png",
        //     "sello_cargo" => "/media/001047/firmas/sello_cargo.png",
        //     "sello_observado" => "/media/001047/firmas/sello_observado.png",
        //     "sello_vb" => "/media/001047/firmas/sello_vb.png",
        //     "sello_firma_ad" => "/media/001047/firmas/sello_firma_ad.png"
        // ],
        // "fecha" => "2024-02-07 11:57:27",
        // "ruc" => "20453744168",
        // "dni" => "72918104",
        // "pagina" => 1,
        // "expedientestamp" => "001047-2024-000055",
        // "numerostamp" => "INFORME N° D1-2024-GR.CAJ-DRS-HGJ-A-UCTI/RHDR",
        // "fechastamp" => "Cajamarca, 07 de febrero de 2024",
        // "local" => "Hospital Jaén - UCTI - Ing. Sist. ANALISTA DE DATOS",
        // "localfull" => "Hospital General Jaén - UNIDAD DE COMUNICACIONES Y TECNOLOGIAS DE LA INFORMACION - Ingeniero de Sistemas ANALISTA DE DATOS",
        // "firmamasiva" => false,
        // "firmatitularavanzada" => false,
        // "esmultiple" => false,
        // "esmultipledestino" => false,
        // "modo" => "FT",
        // "razon" => "Soy el autor del documento",
        // "numerar" => true,
        // "stampposxy" => false,
        // "firmax" => -217,
        // "firmay" => 105,
        // "firmaw" => 120,
        // "firmah" => 34,
        // "novalidarfirmante" => true
    }
}
