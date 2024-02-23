<?php

namespace Modules\Common\Models;

use App\Models\ModelBase;
use App\Services\FTPSrv;
use App\SIGH\Models\Common\Atencion;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Ramsey\Uuid\Nonstandard\UuidV6;

class AtencionFile extends ModelBase
{

    use SoftDeletes;

    protected $table = "atencion_files";

    protected $fillable = [
        'IdCuenta',
        'IdPuntoCarga',
        'IdReceta',
        'BasePath',
        'RelativePath',
        'Nombre',
        'Extension',
        'uuid',
        'IdGrupoFile',
    ];

    protected $casts = [
        'IdCuenta' => 'integer',
        'IdPuntoCarga' => 'integer',
        'IdReceta' => 'integer',
        'IdGrupoFile' => 'integer',
    ];

    const BASE_PATH = "/HC_ELECTRONICA";

    public function atencion(): BelongsTo
    {
        return $this->belongsTo(Atencion::class);
    }

    public function grupo() : BelongsTo
    {
        return $this->belongsTo(GrupoFile::class, 'IdGrupoFile')->withDefault();
    }

    public static function createAndSend(array $attributes = [])
    {
        $file = $attributes['file'];
        $attributes['Nombre'] = $attributes['fileName'] ?? $file->getClientOriginalName();
        $attributes['Extension'] = $file->getClientOriginalExtension();
        $attributes['uuid'] = UuidV6::uuid6()->toString();
        $attributes['BasePath'] = self::createFile($file, $attributes['uuid'], $attributes['IdCuenta']);
        /*remove file from attributes*/
        unset($attributes['file']);
        return parent::create($attributes);
    }

    public static function createFile($file, $uuid, $IdCuenta)
    {
        /*save temp file*/
        $temp_dir = sys_get_temp_dir();
        $extension = $file->getClientOriginalExtension();
        $filename = $uuid . '.' . $extension;
        $local_path = $temp_dir . '/' . $filename;
        $file->move($temp_dir, $filename);
        /*build ftp path*/
        $atencion = Atencion::where('IdCuentaAtencion', $IdCuenta)->first();
        $paciente = $atencion->paciente;
        $remote_dir = self::BASE_PATH . '/' . $paciente->NroHistoriaClinica . '/' . $IdCuenta;
        $remote_path = $remote_dir . '/' . $uuid . '.' . $extension;
        /*save file to ftp*/
        $ftp = new FTPSrv();
        $ftp->mkdir($remote_dir);
        $ftp->put($local_path, $remote_path);
        return $remote_dir;
    }

    public function getFile($watermark = null){
        $temp_dir = sys_get_temp_dir();
        $filename = $this->uuid . '.' . $this->Extension;
        $temp = $temp_dir . '/' . $filename;
        $ftp = new FTPSrv();
        $path = $this->BasePath . '/' . $filename;
        $ftp->get($path, $temp);
        if ($watermark && $this->Extension == 'pdf') {
            $temp_wm = $temp_dir . '/' ."wm-". $filename;
            $res = watermark($temp, $temp_wm, $watermark, 0.1);
            if(optional($res)->error){
                return $temp;
                throw new \Exception($res->error, 1);
            }
            return $temp_wm;
        }

        return $temp;
    }
}
