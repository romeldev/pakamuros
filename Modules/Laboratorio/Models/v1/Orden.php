<?php

namespace Modules\Laboratorio\Models\v1;

use App\Events\Laboratorio\OrdenEvent;
use App\User;
use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Maestra\TipoServicio;

class Orden extends ModelBase
{

    protected $table      = 'OrdenesLaboratorio';
    protected $primaryKey = 'IdOrdenLaboratorio';
    public $timestamps = false;

    protected $fillable = [
        // 'IdOrdenLaboratorio',
        'TipoReferencia',
        'CodigoReferencia',
        'IdPaciente',
        'NroHistoriaClinica',
        'NroDocumento',
        'ApellidosNombres',
        'DireccionDomicilio',
        'Sexo',
        'Edad',
        'IdDiagnostico',
        'DescripcionDiagnostico',
        'CodigoCIE10',
        'IdMedicoTratante',
        'DescripcionMedicoTratante',
        'IdTomaMuestra',
        'IdBioquimicaInmunologia',
        'IdHematologiaInmunologiaEco',
        'TriajeCOVID',
        'IdTipoSeguro',
        'TipoSeguro',
        'CodigoSeguro',
        'EstadoImpresion',
        'IdProcedencia',
        'DescripcionProcedencia',
        'IdServicio',
        'DescripcionServicio',
        'Cama',
        'Estado',
        'EsPrograma',
        'NumeroImpresion',
        'id_atencion',
        'empleado_id',
    ];

    protected $casts = [
        'IdPaciente'                    => 'Integer',
        'IdDiagnostico'                 => 'Integer',
        'IdMedicoTratante'              => 'Integer',
        'IdTomaMuestra'                 => 'Integer',
        'IdBioquimicaInmunologia'       => 'Integer',
        'IdHematologiaInmunologiaEco'   => 'Integer',
    ];

    public function empleado()
    {
        return $this->belongsTo(User::class, 'empleado_id', 'IdEmpleado');
    }

    public function areas()
    {
        return $this->hasManyThrough(
            Area::class,
            Examen::class,
            'IdOrdenLaboratorio', // Foreign key on examenes table...
            'IdAreaLaboratorio', // Foreign key on ordenes table...
            'IdOrdenLaboratorio', // Local key on ordeneslabortario table...
            'IdAreaLaboratorio' // Local key on examenes table...
        );
    }

    public function customViews()
    {
        return $this->hasMany(Examen::class, 'IdOrdenLaboratorio', 'IdOrdenLaboratorio')->whereNotNull("custom_view");
    }

    public function examenes()
    {
        return $this->hasMany(Examen::class, 'IdOrdenLaboratorio', 'IdOrdenLaboratorio');
    }

    public function atencion(){
        return $this->belongsTo(Atencion::class, 'id_atencion','IdCuentaAtencion');
    }

    public function tipoServicio()
    {
        return $this->hasOneThrough(
            TipoServicio::class,
            Servicio::class,
            'IdServicio', // Foreign key on servicios table...
            'IdTipoServicio', // Foreign key on orserviciodenes table...
            'IdServicio',
            'IdTipoServicio' // Local key on tipo servicio table...
        );
    }

    public function updateEstado(){
        $estado = 'Completado';
        $examenes = $this->examenes()->get();
        $examenes->each(function($examen) use(&$estado){
            if (!$examen->child) {
                $examen->Childs->each(function($child) use(&$estado){
                    if (!$child->IdEmpleadoValido) {
                        $estado = 'Procesando';
                    }
                });
            }else{
                if (!$examen->IdEmpleadoValido) {
                    $estado = 'Procesando';
                }
            }
        });
        $this->Estado = $estado;
        $this->save();
        if ($estado === "Completado") {
            event(new OrdenEvent($this->IdOrdenLaboratorio, "Completo", auth()->id()));
        }
    }
}
