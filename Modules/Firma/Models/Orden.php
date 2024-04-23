<?php

namespace Modules\Firma\Models;

use App\Core\Pktool;
use App\Models\ModelBase;
use App\Models\ModelDOC;
use App\SIGH\Models\Maestra\Establecimiento;
use Modules\Common\Models\Empleado;
use Modules\Firma\Services\GRC\Parametro;
use Ramsey\Uuid\Uuid;
use Symfony\Component\Filesystem\Filesystem;

class Orden extends ModelDOC {

    protected $table = 'OrdenesFirma';

    protected $primaryKey = 'IdOrden';

    public $timestamps = false;

    protected $fillable = [
        'IdUsuario',
        'FechaCreacion',
        'Info',
        'Uuid',
        'Token',
        'Error',
        'Success',
    ];

    protected $casts = [
        'IdUsuario' => 'integer',
        'Info' => 'array',
        'FechaCreacion' => 'datetime',
        'Error' => 'array',
        'Success' => 'array',
    ];

    public function usuario()
    {
        return $this->belongsTo(Empleado::class, 'IdUsuario', 'IdEmpleado')->withDefault();
    }

    public static function generar($IdUsuario, $IdDocumentos = [])
    {
        $info = [
            'IdDocumentos' => $IdDocumentos,
        ];

        $orden = new self();
        $orden->IdUsuario = $IdUsuario;
        $orden->FechaCreacion = now();
        $orden->Info = $info;
        $orden->Uuid = Uuid::uuid4()->toString();
        $orden->Token = \Str::random(32);
        $orden->save();
        return $orden;
    }

    // public static function findByUuid($uuid)
    // {
    //     return self::where('Uuid', $uuid)->first();
    // }

    public static function generateFolder($prefix='orden')
    {
        $path = 'app/firma/tmp/'.$prefix.'_'. uniqid();
        $folder = storage_path($path);
        if (!file_exists($folder)) mkdir($folder, 0777, true);
        return $folder;
    }

    public function generarPaquete()
    {
        // $documentos = Documento::whereIn('IdDocumento', $this->Info['IdDocumentos'])->get();

        $documentos = collect($this->Info['IdDocumentos'])->map(function($IdDocumento) {
            if(is_numeric($IdDocumento)) {
                return Documento::find($IdDocumento);
            }else {
                return Documento::findByUuid($IdDocumento);
            }
        });


        $estab = Establecimiento::firstWhere('Codigo', param('DATOS_GENERALES.CODIGO'));

        $fechastamp = $estab->Distrito->Nombre . ', ' . now()->locale('es')->isoFormat('LL');

        $ruc = param('DATOS_GENERALES.RUC_EESS');

        $fecha = now()->format('Y-m-d H:i:s');

        // $dni = $this->usuario->NroDocumento;
        $dni = '74436568';

        $local = $estab->Nombre;

        $folder = self::generateFolder();

        $configDocs = [];
        foreach ($documentos as $documento) 
        {
            $docConfig = $documento->Config?? [];
            $titulo = $docConfig['Titulo']?? 'Documento';

            $IdDocumento = $documento->IdDocumento;
            $parametro = new Parametro($this->Uuid);
            $parametro->token = $this->Token;
            $parametro->codigo = $IdDocumento;
            $parametro->fechastamp = $fechastamp;
            $parametro->ruc = $ruc;
            $parametro->fecha = $fecha;
            $parametro->dni = $dni;
            $parametro->local = $local;
            $parametro->localfull = $local;
            $parametro->titulo = $documento->Documentable->Titulo?? 'Ninguno';

            $parametro->pagina = 1;
            $parametro->modo = 'FTauto';
            $parametro->expedientestamp = "";
            $parametro->numerostamp = $titulo;
            $parametro->novalidarfirmante = true;

            $parametro->stampposxy = true;
            $parametro->firmax = -180;
            $parametro->firmay = -100;
            $parametro->firmaw = 50;
            $parametro->firmah = 30;

            // $parametro->numerostamp = $documento->Documentable->Titulo?? 'Ninguno';
            // $parametro->numerostamp = 'RECETA';
            // $parametro->visible = true;
            // $parametro->attributes['visible'] = true;

            $param = $parametro->toArray();

            unset($param['visible']);
            unset($param['rutabajada']);
            unset($param['rutasubida']);
            unset($param['rutaerror']);
            unset($param['rutalogos']);
            unset($param['logos']);

            
            $codigo = "documento_{$IdDocumento}.pdf";
            $contents = $documento->Original;
            $contents = base64_decode($contents);
            file_put_contents($folder . "/{$codigo}", $contents);

            $configDocs[] = $param;
        }

        $config['documentos'] = $configDocs;

        // $config = $this->getDocConfig();
        $config = json_encode($config, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        // $config = json_encode($config, JSON_UNESCAPED_UNICODE, JSON_UNESCAPED_SLASHES);

        file_put_contents($folder . '/config.txt', $config);

        $folder7z = $folder.'.7z';

        Pktool::exec([
            'action' => 'sevenzipped',
            'input' => $folder,
            'output' => $folder7z,
        ]);

        if (file_exists($folder)) {
            $fs = new Filesystem();
            $fs->remove($folder);
        }

        return $folder7z;
    }

    public function config($encode=true)
    {
        $estab = Establecimiento::firstWhere('Codigo', param('DATOS_GENERALES.CODIGO'));
        $fechastamp = $estab->Distrito->Nombre . ', ' . now()->locale('es')->isoFormat('LL');
        $ruc = param('DATOS_GENERALES.RUC_EESS');
        $fecha = now()->format('Y-m-d H:i:s');
        // $dni = $this->usuario->NroDocumento;
        $dni = '74436568';
        $local = $estab->Nombre;

        $parametro = new Parametro($this->Uuid);
        $parametro->token = $this->Token;
        $parametro->fecha = $fecha;
        $parametro->ruc = $ruc;
        $parametro->dni = $dni;
        $parametro->fechastamp = $fechastamp;
        $parametro->modo = 'FTauto';
        $parametro->local = $local;
        $parametro->localfull = $local;
        $parametro->pagina = 1;
        $parametro->firmamasiva = true;
        $parametro->stampposxy = true;
        $parametro->firmax = -200;
        $parametro->firmay = 500;
        $parametro->firmaw = 140;
        $parametro->firmah = 34;
        $parametro->novalidarfirmante = true;
        $parametro->expedientestamp = "";
        $parametro->numerostamp = "";
        $parametro->attributes['visible'] = true;

        $config = $parametro->toArray();
        // unset($config['visible']);
        // unset($config['codigo']);

        if($encode) {
            return base64_encode(json_encode($config, JSON_UNESCAPED_SLASHES));
        }

        return $config;
    }
}
