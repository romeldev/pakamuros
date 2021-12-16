<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

class AuditoriaSGP extends Model
{
    public $timestamps = false;
    protected $table = 'Auditoria';
    protected $primaryKey = 'IdAuditoria';
    protected $connection = 'sqlsrv_sigh';
    protected $appends       = ['fecha_creacion_text'];

    protected $casts = [
        'FechaHora' => 'datetime:d-m-Y H:i:s',
    ];


    public function getAbreviaturaFormalAttribute()
    {
        $user = User::find($this->IdEmpleado);
        return $user->abreviatura_formal;
    }

    public function getAccionTextAttribute()
    {
        $text = '';
        switch ($this->Accion) {
            case 'E':
                $text = 'ELIMINO';
                break;
            case 'A':
                $text = 'AGREGO';
                break;
            case 'C':
                $text = 'GENERO';
                break;
            case 'M':
                $text = 'MODIFICO';
                break;
            default:
                $text = $this->Accion;
                break;
        }
        return $text;
    }

    public function getColorAttribute()
    {
        $color = '';
        switch ($this->Accion) {
            case 'E':
                $color = 'error';
                break;
            case 'A':
                $color = 'primary';
                break;
            case 'M':
                $color = 'warning';
                break;
            default:
                if (str_contains(strtolower($this->Accion),'edit')) {
                    $color = 'warning';
                }
                if (str_contains(strtolower($this->Accion),'gener')) {
                    $color = 'deep-purple';
                }
                break;
        }
        return $color;
    }

    public function getAbreviaturaAttribute()
    {
        $user = User::find($this->IdEmpleado);
        return $user->abreviatura;
    }
    public function getFullNameUserAttribute()
    {
        $user = User::find($this->IdEmpleado);
        return $user->full_name;
    }
    public function getFechaCreacionTextAttribute()
    {
        $date = date_create($this->FechaHora);

        return date_format($date, "Y-m-d H:i:s");
    }

    public function scopeWhereTablaAndAccion($query, $tabla, $accion)
    {
        return $query->where([['Tabla', '=', $tabla], ['Accion', '=', $accion]]);
    }

    public function scopeOrWhereTablaAndAccion($query, $tabla, $accion)
    {
        return $query->orWhere([['Tabla', '=', $tabla], ['Accion', '=', $accion]]);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'IdEmpleado');
    }
}
