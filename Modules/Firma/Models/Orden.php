<?php

namespace Modules\Firma\Models;

use App\Core\Pktool;
use App\Models\ModelBase;
use App\SIGH\Models\Maestra\Establecimiento;
use Modules\Common\Models\Empleado;
use Modules\Firma\Services\GRC\Parametro;
use Ramsey\Uuid\Uuid;
use Symfony\Component\Filesystem\Filesystem;

class Orden extends ModelBase {

    protected $table = 'FirmaOrdenes';

    protected $primaryKey = 'IdOrden';

    public $timestamps = false;

    protected $fillable = [
        'IdUsuario',
        'FechaCreacion',
        'Info',
        'Uuid',
        'Token',
    ];

    protected $casts = [
        'IdUsuario' => 'integer',
        'Info' => 'array',
        'FechaCreacion' => 'datetime',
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
        $orden->save();
        return $orden;
    }

    public static function findByUuid($uuid)
    {
        return self::where('Uuid', $uuid)->first();
    }

    public function generateFolder()
    {
        $folder = storage_path('app/firma/tmp/orden_'. uniqid());
        if (!file_exists($folder)) mkdir($folder, 0777, true);
        return $folder;
    }

    public function generate7z()
    {
        $documentos = Documento::whereIn('IdDocumento', $this->Info['IdDocumentos'])->get();

        $estab = Establecimiento::firstWhere('Codigo', param('DATOS_GENERALES.CODIGO'));

        $fechastamp = $estab->Distrito->Nombre . ', ' . now()->locale('es')->isoFormat('LL');

        $ruc = param('DATOS_GENERALES.RUC_EESS');

        $fecha = now()->format('Y-m-d H:i:s');

        $dni = $this->usuario->NroDocumento;

        $local = $estab->Nombre;

        $folder = $this->generateFolder();

        $configDocs = [];
        foreach ($documentos as $documento) 
        {
            $IdDocumento = $documento->IdDocumento;
            $parametro = new Parametro($this->Uuid);
            $parametro->codigo = $IdDocumento;
            $parametro->fechastamp = $fechastamp;
            $parametro->ruc = $ruc;
            $parametro->fecha = $fecha;
            $parametro->dni = $dni;
            $parametro->local = $local;
            $parametro->localfull = $local;
            $parametro->titulo = $documento->Documentable->Titulo?? 'Ninguno';
            // $parametro->numerostamp = $documento->Documentable->Titulo?? 'Ninguno';
            // $parametro->numerostamp = 'RECETA';
            
            $codigo = "documento_{$IdDocumento}.pdf";
            $contents = $documento->Original;
            file_put_contents($folder . "/{$codigo}", $contents);

            $configDocs[] = $parametro->toArray();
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

    public function config()
    {
        $estab = Establecimiento::firstWhere('Codigo', param('DATOS_GENERALES.CODIGO'));
        $fechastamp = $estab->Distrito->Nombre . ', ' . now()->locale('es')->isoFormat('LL');
        $ruc = param('DATOS_GENERALES.RUC_EESS');
        $fecha = now()->format('Y-m-d H:i:s');
        $dni = $this->usuario->NroDocumento;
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

        return $parametro->toArray();
    }
}
