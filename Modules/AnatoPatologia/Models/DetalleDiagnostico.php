<?php

namespace Modules\AnatoPatologia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\Empleado;

//DIAGNOSTICO DE LA SOLICITUD
class DetalleDiagnostico extends ModelSIGH
{
    // Especificar la tabla asociada a este modelo
    protected $table = 'SIGH.dbo.AnatoDetalleDiagnostico';

    // Especificar el nombre de la clave primaria si no es "id"
    protected $primaryKey = 'IdAnatoDetalleDiagnostico';

    // Desactivar las marcas de tiempo si no existen en la tabla
    public $timestamps = false;

    // Especificar los campos que se pueden asignar en masa
    protected $fillable = [
        'IdAnatoDetalleBiopsia',
        'IdDiagnostico',
        'Descripcion',
        'Codigo',
        'Tipo'
    ];

    protected $casts = [
        'IdAnatoDetalleBiopsia' => 'integer',
        'IdDiagnostico' => 'integer',
        // 'FechaColposcopia' => 'date:Y-m-d', // Asegura el formato correcto
        // 'UltimaRegla' => 'date:Y-m-d',
    ];

    public function saveData($request)
    {
        $this->CodigoMuestra = $request->CodigoMuestra;

        $this->IdTipoSolicitud = $request->IdTipoSolicitud;
        $this->IdAtencion = $request->IdAtencion;
        $this->FechaRegistro = $request->FechaRegistro;
        $this->IdUsuario = $request->IdUsuario;

        $this->save();

        return $this;
    }

    public function deleteData()
    {
        return $this->delete();
        return true;
    }

    public function tipoDiagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'IdDiagnostico');
    }

}
