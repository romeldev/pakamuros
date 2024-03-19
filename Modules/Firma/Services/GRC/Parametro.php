<?php

namespace Modules\Firma\Services\GRC;

use Illuminate\Database\Eloquent\Model;

class Parametro extends Model
{
    public $IdOrden;

    public $estab;

    public function __construct($IdOrden=null)
    {
        $this->IdOrden = $IdOrden;
    }

    public $fillable = [
        //	Cadena	Un token de acceso para las 3 URLS
        'token',

        //	Cadena	Fecha del servidor firmante, formato: Y-m-d H:M:S
        'fecha',

        //	Cadena	RUC de la institución para validar la firma.
        'ruc',

        //	Cadena	Número de DNI de la persona que va a firmar.
        'dni',

        //	Entero	Número de página donde firmará. Normalmente es la 1 cuando se tiene que colocar nomenclatura. Ej. OFICIO N° D001-SIGLAS.
        'pagina',

        //	Cadena	Número de Expediente para colocar en el documento al firmar.
        'expedientestamp',

        //	Cadena	Nomenclatura del documento para colocar al firmar
        'numerostamp',

        //	Cadena	Conformada por el nombre del lugar y la fecha: Cajamarca, 11 de abril de 2023
        'fechastamp',

        //	Cadena	Siglas que se componen del lugar donde se realiza la firma. Ej. SEDE – ADM – Abog.
        'local',

        //	Cadena	Lo mismo que local pero más completo. Ej. Sede Regional – Administración – Abogada
        'localfull',

        //	Booleano	Indica si lo que se está enviando a firmar son varios documentos o no
        'firmamasiva',

        //	Booleano	Indica si el documento que se está firmando es único a nivel de toda la Entidad.
        'firmatitularavanzada',

        //	Booleano	Indica si el documento que se va a firmar es múltiple. Por Ej. Oficio Múltiple
        'esmultiple',

        //	Booleano	Indica si el documento que se va a firmar tiene múltiples destinos
        'esmultipledestino',

        //	Cadena	FT: Firma Titular FE: Firma por Encargo
        'modo',

        //	Cadena	Soy el Autor del Documento Por Encargo
        'razon',

        //	Booleano	Indica si se coloca la numeración en la firma. Esto se usa para plantillas donde se hacen autorizaciones, en ese caso no se numera.
        'numerar',

        //	Booleano	Indica si la firma se va a posicionar en algún lugar en especial.
        'stampposxy',

        //	Entero	Indica la posición X de la firma
        'firmax',
        
        //	Entero	Indica la posición Y de la firma
        'firmay',

        //	Entero	Ancho de la firma
        'firmaw',

        //	Entero	Alto de la firma
        'firmah',

        //	Cadena	Es la url de donde se va a descargar el archivo.
        'rutabajada',

        //	Cadena	Es la url donde se va a subir el archivo una vez firmado.
        'rutasubida',

        //	Cadena	Es la url que será llamada en caso de error al cerrar el firmador.
        'rutaerror',

        //	Cadena	Es la url desde donde se van a descargar los logos según el caso. Si se van a usar los logos del firmador, puede enviar este parámetro en blanco.
        'rutalogos',

        //	JSON	Es  un  diccionario  con  datos  de  los  logos,  esto  se complementa con la rutalogos: "firma": url o “”, "sello_cargo": url o “”, "sello_observado": url o “”, "sello_vb":  url o "", "sello_firma_ad": url o "",
        'logos',

        //	Booleano	True o False
        'visible',

        'novalidarfirmante',

        'codigo',
        'titulo',
    ];

    // Establecer valores por defecto
    public $attributes = [
        'token' => null,
        'fecha' => null,
        'ruc' => null,
        'dni' => null,
        'pagina' => null,
        'expedientestamp' => null,
        'numerostamp' => null,
        'fechastamp' => null,
        'local' => null,
        'localfull' => null,
        'firmamasiva' => false,
        'firmatitularavanzada' => false,
        'esmultiple' => false,
        'esmultipledestino' => false,
        'modo' => 'FT',
        'razon' => "Soy el autor del documento",
        'numerar' => false,
        'stampposxy' => false,
        'firmax' => null,
        'firmay' => null,
        'firmaw' => null,
        'firmah' => null,
        'rutabajada' => null,
        'rutasubida' => null,
        'rutaerror' => null,
        'rutalogos' => "https://testmad3.hospitaljaen.gob.pe",
        'logos' => [
            "firma" => "/media/001047/firmas/firma.png",
            "sello_cargo" => "/media/001047/firmas/sello_cargo.png",
            "sello_observado" => "/media/001047/firmas/sello_observado.png",
            "sello_vb" => "/media/001047/firmas/sello_vb.png",
            "sello_firma_ad" => "/media/001047/firmas/sello_firma_ad.png"
        ],
        'novalidarfirmante' => false,
        'visible' => false,
        'codigo' => null,
        // 'titulo' => 'Ninguno',
    ];

    public function setIdOrden($IdOrden)
    {
        $this->IdOrden = $IdOrden;
    }

    public function getRutabajadaAttribute($value)
    {
        if($this->IdOrden) {
            return url("/api/firma/ordenes/{$this->IdOrden}/bajar");
        }else {
            return $value;
        }
    }

    public function getRutasubidaAttribute($value)
    {
        if($this->IdOrden) {
            return url("/api/firma/ordenes/{$this->IdOrden}/subir");
        }else {
            return $value;
        }
    }

    public function getRutaerrorAttribute($value)
    {
        if($this->IdOrden) {
            return url("/api/firma/ordenes/{$this->IdOrden}/error");
        }else {
            return $value;
        }
    }


}
