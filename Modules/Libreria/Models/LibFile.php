<?php

namespace Modules\Libreria\Models;

use App\Models\ModelBase;
use App\Services\FTPSrv;
use Ramsey\Uuid\Nonstandard\UuidV6;
use Illuminate\Database\Eloquent\SoftDeletes;

class LibFile extends ModelBase
{
    use SoftDeletes;
    protected $table = 'LibFiles';
    protected $primaryKey = 'IdFile';
    protected $fillable = [
        'Uuid',
        'BasePath',
        'Nombre',
        'Extension',
        'Descripcion',
    ];

    const BASE_PATH = "/LIBRERIA";

    public function etiquetas()
    {
        return $this->belongsToMany(Etiqueta::class, 'LibEtiquetaFile', 'IdFile', 'IdEtiqueta', 'IdFile', 'IdEtiqueta');
    }

    public function saveData(array $attributes = [])
    {
        if (!isset($this->IdFile)) {
            $file = $attributes['File'];
            $this->Nombre = $attributes['FileName'] ?? $file->getClientOriginalName();
            $this->Extension = $attributes['File']->getClientOriginalExtension();
            $this->Uuid = UuidV6::uuid6()->toString();
            $this->BasePath = self::createFile($file, $this->Uuid);
            $this->IdUsuario = auth()->user()->IdUsuario;
        }
        $this->Descripcion = $attributes['Descripcion'];
        $this->save();
        //check if is array
        if (isset($attributes['EtiquetasId']) && is_array($attributes['EtiquetasId'])) {
            $EtiquetasId = $attributes['EtiquetasId'];
        } else {
            $EtiquetasId = explode(',', $attributes['EtiquetasId']);
        }
        $this->etiquetas()->sync($EtiquetasId);

        return $this;
    }

    public static function createFile($file, $uuid)
    {
        /*save temp file*/
        $temp_dir = sys_get_temp_dir();
        $extension = $file->getClientOriginalExtension();
        $filename = $uuid . '.' . $extension;
        $local_path = $temp_dir . '/' . $filename;
        $file->move($temp_dir, $filename);
        /*build ftp path*/
        $remote_dir = self::BASE_PATH;
        $remote_path = $remote_dir . '/' . $uuid . '.' . $extension;
        /*save file to ftp*/
        $ftp = new FTPSrv();
        $ftp->mkdir($remote_dir);
        $ftp->put($local_path, $remote_path);
        return $remote_dir;
    }

    public function getFile($watermark = null)
    {
        $temp_dir = sys_get_temp_dir();
        $filename = $this->Uuid . '.' . $this->Extension;
        $temp = $temp_dir . '/' . $filename;
        $ftp = new FTPSrv();
        $path = $this->BasePath . '/' . $filename;
        $ftp->get($path, $temp);
        if ($watermark && $this->Extension == 'pdf') {
            $temp_wm = $temp_dir . '/' . "wm-" . $filename;
            $res = watermark($temp, $temp_wm, $watermark, 0.1);
            if (optional($res)->error) {
                return $temp;
                throw new \Exception($res->error, 1);
            }
            return $temp_wm;
        }

        return $temp;
    }
}
