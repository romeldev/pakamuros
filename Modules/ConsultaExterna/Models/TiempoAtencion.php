<?php

namespace Modules\ConsultaExterna\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Atencion;

class TiempoAtencion extends ModelSIGH {

    protected $table = 'TiempoAtencion';

    protected $primaryKey = 'IdTiempoAtencion';

    public $timestamps = false;

    const TIPO_RECURSO_ATENCION = 'Atencion';

    protected $fillable = [
        'TipoRecurso',
        'IdRecurso',
        'UsuarioUnico',
        'IdUsuarioInicio',
        'FechaInicio',
        'IdUsuarioFin',
        'FechaFin',
        'Duracion',
    ];

    protected $casts = [
        'TipoRecurso' => 'string',
        'IdRecurso' => 'integer',
        'UsuarioUnico' => 'boolean',
        'IdUsuarioInicio' => 'integer',
        'IdUsuarioFin' => 'integer',
        'FechaInicio' => 'datetime',
        'FechaFin' => 'datetime',
        'Duracion' => 'integer',
    ];


    public static function registraInicio(string $tipoRecurso, int $idRecurso, int $idUsuario, bool $usuarioUnico = true): ?TiempoAtencion
    {
        $recurso = null;
        $idResponsable = null;

        if($tipoRecurso === self::TIPO_RECURSO_ATENCION) {
            $recurso = Atencion::find($idRecurso);
            $idResponsable = $recurso->MedicoIngreso->IdEmpleado;
        }

        if(!$recurso) return null;

        // 1. verificar que el usuario sea el responsable del recurso
        if($idResponsable !== $idUsuario) return null;


        // 2. verificar si ya existe un registro de tiempo de atención para el recurso
        $registro = self::where('TipoRecurso', $tipoRecurso)
            ->where('IdRecurso', $idRecurso)
            ->orderBy('FechaInicio', 'desc')
            ->first();

        if(!$registro) {
            // 3.1 si no existe, crear un nuevo registro
            $registro = self::create([
                'TipoRecurso' => $tipoRecurso,
                'IdRecurso' => $idRecurso,
                'UsuarioUnico' => $usuarioUnico,
                'IdUsuarioInicio' => $idUsuario,
                'FechaInicio' => now(),
            ]);
        }else {
            // 3.2 Eliminar registros anteriores al ultimo registro de tiempo de atención (junk records)
            self::where('TipoRecurso', $tipoRecurso)
                ->where('IdRecurso', $idRecurso)
                ->where('IdTiempoAtencion', '<>', $registro->IdTiempoAtencion)
                ->delete();
        }

        // 4. Si el registro tiene fecha de fin, el registro ya no se manipula
        if($registro->FechaFin) return null;

        // Actualizar la fecha de inicio
        $registro->FechaInicio = now();
        $registro->save();

        return $registro;
    }

    public static function registraFin(string $tipoRecurso, int $idRecurso, int $idUsuario): ?TiempoAtencion
    {
        $registro = self::where('TipoRecurso', $tipoRecurso)
            ->where('IdRecurso', $idRecurso)
            ->orderBy('FechaInicio', 'desc')
            ->first();


        if(!$registro) return null;

        // 1. verificar si el registro admite usuarioUnico
        if($registro->UsuarioUnico && $registro->IdUsuarioInicio !== $idUsuario) return null;

        // 2. verificar si el registro ya tiene fecha de fin
        if($registro->FechaFin) return null;

        // 3. cerrar tiempo de atencion
        $registro->IdUsuarioFin = $idUsuario;
        $registro->FechaFin = now();
        $registro->Duracion = $registro->FechaFin->diffInMinutes($registro->FechaInicio);
        $registro->save();

        // 4. eliminar registros anteriores al ultimo registro de tiempo de atención (junk records)
        self::where('TipoRecurso', $tipoRecurso)
            ->where('IdRecurso', $idRecurso)
            ->where('IdTiempoAtencion', '<>', $registro->IdTiempoAtencion)
            ->delete();

        return $registro;
    }
}
