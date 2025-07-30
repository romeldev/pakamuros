<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Maestra\CondicionTrabajo;
use App\SIGH\Models\Maestra\DocIdentidad;
use App\SIGH\Models\Maestra\Pais;
use App\SIGH\Models\Maestra\TipoCargo;
use App\SIGH\Models\Maestra\TipoEmpleado;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\Common\Models\CondicionTrabajo as ModelsCondicionTrabajo;
use Modules\Maestro\Models\TipoSexo;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Empleado extends ModelSIGH implements JWTSubject
{
    protected $table = 'sigh.dbo.Empleados';

    protected $primaryKey = 'IdEmpleado';
    const ESTADO_HABILITADO = 1;

    protected $fillable = [
        'ApellidoPaterno',
        'ApellidoMaterno',
        'Nombres',
        'IdCondicionTrabajo',
        'IdRegimenLaboral',
        'IdTipoEmpleado',
        'DNI',
        'CodigoPlanilla',
        'FechaIngreso',
        'FechaAlta',
        'Usuario',
        'Clave',
        'loginEstado',
        'loginPC',
        'FechaNacimiento',
        'idTipoDestacado',
        'IdEstablecimientoExterno',
        'HisCodigoDigitador',
        'ReniecAutorizado',
        'idTipoDocumento',
        'idSupervisor',
        'esActivo',
        'AccedeVWeb',
        'ClaveVWeb',
        'Ris_estado',
        'telefono',
        'correo',
        'Interconsultas',
        'esAuditor',
        'sexo',
        'pais',
        'AccesoCE',
        'idArea',
        'session_id',
        'password',
        'key_fact',

        'Imagen',
        'Firma',
        'IdTipoSexo',

        'NroDocumento', // (new)
        'api_token', // (new)
    ];

    protected $casts = [
        'IdCondicionTrabajo' => 'integer',
        'IdRegimenLaboral' => 'integer',
        'IdTipoEmpleado' => 'integer',
        'loginEstado' => 'integer',
        'idTipoDestacado' => 'integer',
        'IdEstablecimientoExterno' => 'integer',
        'ReniecAutorizado' => 'boolean',
        'idTipoDocumento' => 'integer',
        'idSupervisor' => 'integer',
        'esActivo' => 'boolean',
        'AccedeVWeb' => 'boolean',

        'FechaIngreso' => 'datetime',
        'FechaAlta' => 'datetime',
        'FechaNacimiento' => 'datetime',

        'Interconsultas' => 'integer',
        'esAuditor' => 'integer',
        'sexo' => 'integer',
        'AccesoCE' => 'integer',
        'idArea' => 'integer',

        'IdTipoSexo' => 'integer',
        'pais' => 'integer',
    ];

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    public function getIdAttribute()
    {
        return $this->IdEmpleado;
    }

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdEmpleado,
                'text'  => $item->ApellidosNombres,
            ];
        });
    }

    public function scopeDisplaySelectHis($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdEmpleado,
                'text'  => $item->ApellidosNombres,
                'Empleado'  => [
                    'IdEmpleado' => $item->IdEmpleado,
                    'Empleado' => $item->ApellidosNombres,
                    'IdSexo' => $item->IdTipoSexo,
                    'NumeroDocumento' => $item->NroDocumento,
                    'IdTipoDocumento' => $item->idTipoDocumento,
                    'IdPais' => $item->pais,
                    'IdTipoEmpleado' => $item->IdTipoEmpleado,
                    'IdCondicion' => $item->IdCondicionTrabajo,
                    'FechaNacimiento' => $item->FechaNacimiento,
                ]
            ];
        });
    }

    public function getApellidosNombresAttribute()
    {
        return trim(implode(" ", [$this->ApellidoPaterno, $this->ApellidoMaterno,  $this->Nombres]));
    }
    public function getApellidosAttribute()
    {
        return trim(implode(" ", [$this->ApellidoPaterno, $this->ApellidoMaterno]));
    }

    public function getApellidosPrimerNombreAttribute()
    {   
        $nombres = explode(" ", $this->Nombres);
        return trim(implode(" ", [$this->ApellidoPaterno, $this->ApellidoMaterno,  $nombres[0]]));
    }

    // public function getNroDocumentoAttribute()
    // {
    //     return trim($this->attributes['DNI']) ?? null;
    // }

    // public function setNroDocumentoAttribute($value)
    // {
    //     $this->attributes['DNI'] = $value;
    // }

    public function tipoEmpleado()
    {
        return $this->belongsTo(TipoEmpleado::class, 'IdTipoEmpleado', 'IdTipoEmpleado')->withDefault();
    }

    public function condicionEmpleado()
    {
        return $this->belongsTo(CondicionTrabajo::class, 'IdCondicionTrabajo', 'IdCondicionTrabajo');
    }
    public function tipoRegimen()
    {
        return $this->belongsTo(RegimenLaboral::class, 'IdRegimenLaboral', 'IdRegimenLaboral');
    }
    public function tipoDocumento()
    {
        return $this->belongsTo(DocIdentidad::class, 'idTipoDocumento', 'IdDocIdentidad')->withDefault();
    }

    public function empleadoCargos()
    {
        return $this->hasMany(EmpleadoCargo::class, 'idEmpleado', 'IdEmpleado');
    }

    public function medico()
    {
        return $this->hasOne(Medico::class, 'IdEmpleado', 'IdEmpleado')->withDefault();
    }

    public function roles()
    {
        return $this->belongsToMany(Rol::class, 'UsuariosRoles', 'IdEmpleado', 'IdRol', 'IdEmpleado', 'IdRol');
    }

    public function cargos()
    {
        return $this->belongsToMany(TipoCargo::class, 'EmpleadosCargos', 'idEmpleado', 'idCargo', 'IdEmpleado', 'idTipoCargo');
    }

    public function lugaresTrabajo()
    {
        return $this->hasMany(EmpleadoLugarTrabajo::class, 'idEmpleado', 'IdEmpleado');
    }

    public function tipoSexo()
    {
        return $this->belongsTo(TipoSexo::class, 'IdTipoSexo', 'IdTipoSexo')->withDefault();
    }

    public function docIdentidad()
    {
        return $this->belongsTo(DocIdentidad::class, 'idTipoDocumento', 'IdDocIdentidad')->withDefault();
    }

    public function paiss()
    {
        return $this->belongsTo(Pais::class, 'pais', 'IdPais');
    }
    public function paisProcedencia()
    {
        return $this->belongsTo(Pais::class, 'pais', 'IdPais')->withDefault();
    }

    public function syncImage()
    {

        if(!$this->Image) return true;

        $identidad = Identidad::search($this->NroDocumento);

        if($identidad) {
            $imageB64 = $identidad->Imagen;

            if($imageB64) {
                $contents = base64_decode($imageB64);
                $name = Str::random(32).'.png';
                $path = 'public/empleados/'.$name;
                Storage::put($path, $contents);
                $this->Image = $path;
                $this->save();
                return true;
            }
        }

        return false;
    }

    public function saveData($request)
    {
        $isNew = $this->IdEmpleado == null;

        $this->ApellidoPaterno = $request->ApellidoPaterno;
        $this->ApellidoMaterno = $request->ApellidoMaterno;
        $this->Nombres = $request->Nombres;
        $this->CodigoPlanilla = $request->Dni;
        $this->NroDocumento = $request->NroDocumento;
        $this->DNI = $request->Dni;
        $this->idTipoDocumento = $request->IdTipoDocumento;
        $this->IdTipoEmpleado = $request->IdTipoEmpleado;
        $this->IdCondicionTrabajo = $request->IdCondicionTrabajo;
        $this->IdRegimenLaboral = $request->IdRegimenLaboral;
        $this->idTipoDestacado = $request->IdTipoDestacado;
        $this->FechaNacimiento = $request->FechaNacimiento;
        $this->correo = $request->Correo;
        $this->telefono = $request->Telefono;
        $this->Usuario = $request->Usuario;
        $this->esActivo = $request->EsActivo;
        $this->Firma = $request->Firma;
        $this->Imagen = $request->Imagen;
        $this->IdTipoSexo = $request->IdTipoSexo;

        $this->pais = $request->pais;

        // Configurar password
        if($isNew){
            $this->esActivo = true;
            $this->AccedeVWeb = true;
            $this->api_token = Str::random(60);
            $this->FechaIngreso = now();
            $this->FechaAlta = now();

            if( $request->Password) {
                $this->Password = \Hash::make($request->Password);
            }else {
                $this->Password = \Hash::make($request->NroDocumento);
            }
        }else {
            if( $request->Password) {
                $this->Password = \Hash::make($request->Password);
            }
        }

        $this->save();
        $this->saveRoles($request->Roles);
        $this->saveCargos($request->Cargos);
        $this->saveLugaresTrabajo($request->LugaresTrabajo);

        $this->saveMedico($request->EsMedico, $request->Medico);
        // dd('empleado', $this->toArray());
        return $this;
    }

    public function deleteData($request)
    {
        $this->Roles()->detach();
        $this->Cargos()->detach();
        $this->LugaresTrabajo()->delete();

        $this->Medico->Especialidades2()->detach();
        $this->Medico()->delete();
        $this->delete();
        return true;

        // $this->esActivo = false;
        // $this->save();
    }

    public function saveRoles($data)
    {
        $data = collect($data)->pluck('IdRol');
        $this->Roles()->sync($data);
    }

    public function saveCargos($data)
    {
        $data = collect($data)->pluck('IdCargo');
        $this->Cargos()->sync($data);
    }

    public function saveLugaresTrabajo($data)
    {
        $data = collect($data)->map(function($item){
            return new EmpleadoLugarTrabajo([
                'idLaboraArea' => $item['IdArea'],
                'idLaboraSubArea' => $item['IdSubArea'],
            ]);
        });

        $this->LugaresTrabajo()->delete();
        $this->LugaresTrabajo()->saveMany($data);
    }

    public function saveMedico($esMedico, $data)
    {
        if($esMedico) {
            $this->Medico->Colegiatura = $data['Colegiatura'];
            $this->Medico->LoteHIS = $data['LoteHis'];
            $this->Medico->idColegioHIS = $data['IdColegioHis'];
            $this->Medico->IdEspecialidad = $data['IdEspecialidad']?? null;
            $this->Medico->rne = $data['Rne'];
            // $this->Medico->egresado = $data['Egresado']?? false;
            $this->Medico->egresado = $this->Medico->IdEspecialidad? ($data['Rne']? false: true): null;
            $this->Medico->save();

            $dataEspecialidades = collect($data['Especialidades'])->pluck('IdEspecialidad');
            $this->Medico->Especialidades2()->sync($dataEspecialidades);
        }else {
            $this->Medico->Especialidades2()->detach();
            $this->Medico->delete();
        }
    }


    public function getUserAbrevAttribute()
    {
        $values[] = explode(' ', $this->Nombres)[0];

        $values[] = " ";

        if($this->ApellidoPaterno) {
            $values[] = mb_substr($this->ApellidoPaterno, 0, 1, 'UTF-8');
        }
        if($this->ApellidoMaterno) {
            $values[] = mb_substr($this->ApellidoMaterno, 0, 1, 'UTF-8');
        }

        return implode('', $values);
    }
}
