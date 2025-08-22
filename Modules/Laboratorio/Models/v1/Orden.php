<?php

namespace Modules\Laboratorio\Models\v1;

use App\Events\Laboratorio\OrdenEvent;
use App\Models\FuenteFinanciamiento;
use App\Models\Medico;
use App\User;
use App\Models\ModelBase;
use App\Models\Paciente;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\RecetaDetalle;
use App\SIGH\Models\Common\RecetaServ;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Maestra\TipoServicio;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\Laboratorio\Http\Resources\v1\OrdenListResources;
use Modules\Laboratorio\Models\InterLabCabecera;
use Modules\Laboratorio\Models\InterLabDetalle;

class Orden extends ModelBase
{

    protected $table      = 'SISJAEN.dbo.OrdenesLaboratorio';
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
        'IdReceta',
        'IdUsuarioReg',
        'EsExterna',
    ];

    protected $casts = [
        'IdPaciente'                    => 'Integer',
        'IdDiagnostico'                 => 'Integer',
        'IdMedicoTratante'              => 'Integer',
        'IdTomaMuestra'                 => 'Integer',
        'IdBioquimicaInmunologia'       => 'Integer',
        'IdHematologiaInmunologiaEco'   => 'Integer',
        'IdTipoSeguro'                  => 'Integer',
        'IdProcedencia'                 => 'Integer',
        'IdServicio'                    => 'Integer',
        'id_atencion'                   => 'Integer',
        'IdUsuarioReg'                  => 'Integer',
        'EsExternar'                    => 'Boolean',
    ];

    public function getGenerarCodigoEdicionAttribute()
    {
        $emp = $this->empleadoRegistra;
        return $emp->abreviatura_formal . "-" . $emp->IdEmpleado;
    }

    public function scopeWhereCodigoRef($query, $codigo)
    {
        $value = trim($codigo);
        if (esEntero($codigo)) {
            $value = (int) $codigo;
            return $query->where(DB::raw("TRY_CAST(CodigoReferencia AS BIGINT)"), $value);
        } else {
            return $query->where(DB::raw("RTRIM(LTRIM(CodigoReferencia))"), $value)
                ->whereNotNull('CodigoReferencia');
        }
    }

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
    public function pruebas()
    {
        return $this->hasManyThrough(
            Prueba::class,  // Modelo de destino (Pruebas)
            Examen::class,  // Modelo intermedio (Examenes)
            'IdOrdenLaboratorio', // Clave foránea en Examen (que lo relaciona con OrdenesLaboratorio)
            'IdExamen', // Clave foránea en Pruebas (que lo relaciona con Examen)
            'IdOrdenLaboratorio', // Clave primaria local en OrdenesLaboratorio
            'IdExamen' // Clave primaria local en Examen
        );
    }


    public function fuenteFinanciamiento()
    {
        return $this->belongsTo(FuenteFinanciamiento::class, 'IdTipoSeguro', 'IdFuenteFinanciamiento')->withDefault();
    }

    public function customViews()
    {
        return $this->hasMany(Examen::class, 'IdOrdenLaboratorio', 'IdOrdenLaboratorio')->whereNotNull("custom_view");
    }

    public function examenes()
    {
        return $this->hasMany(Examen::class, 'IdOrdenLaboratorio', 'IdOrdenLaboratorio');
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'id_atencion', 'IdCuentaAtencion');
    }

    public function interLabCabecera()
    {
        return $this->hasOne(InterLabCabecera::class, 'num_orden', 'IdOrdenLaboratorio')->withDefault();
    }

    public function receta()
    {
        return $this->belongsTo(RecetaServ::class, 'IdReceta', 'idReceta')->withDefault();
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente')->withDefault();
    }

    public function medico()
    {
        return $this->belongsTo(Medico::class, 'IdMedicoTratante', 'IdMedico')->with('empleado');
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'IdServicio', 'IdServicio');
    }

    public function empleadoRegistra()
    {
        return $this->belongsTo(User::class, 'IdUsuarioReg', 'IdEmpleado');
    }

    public function recogidas()
    {
        return $this->hasMany(OrdenRecogida::class, 'id_orden', 'IdOrdenLaboratorio');
    }

    public function ultimaRecogida()
    {
        return $this->hasOne(OrdenRecogida::class, 'id_orden', 'IdOrdenLaboratorio')->orderBy('id', 'desc');
    }

    public function tomoMuestra()
    {
        return $this->belongsTo(User::class, 'IdTomaMuestra', 'IdEmpleado')->withDefault();
    }

    public function examenesAutomaticos()
    {
        $exams = $this->examenes()->whereHas('plantilla', function ($q) {
            $q->where('automatico', 1);
        })->with('plantilla')->without(['pruebas', 'empleadoVerifico', 'empleadoValido'])->get();
        return  $exams;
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

    public function getEstadoColorTextAttribute()
    {
        $data = [
            'Procesando' => 'warning',
            'Completado' => 'success',
            'Ingresado' => 'primary',
            'Pendiente Pago' => 'error',
        ];
        return $this->Estado ? $data[$this->Estado] : 'error';
    }

    public function storeData($data)
    {
        //1. Guarda datos de la orden
        $this->TipoReferencia            = $data['TipoReferencia'];
        $this->CodigoReferencia          = $data['CodigoReferencia'];
        $this->IdPaciente                = $data['IdPaciente'];
        $this->NroHistoriaClinica        = $data['NroHistoriaClinica'];
        $this->NroDocumento              = $data['NroDocumento'];
        $this->ApellidosNombres          = $data['ApellidosNombres'];
        $this->DireccionDomicilio        = $data['DireccionDomicilio'];
        $this->Sexo                      = $data['Sexo'];
        $this->Edad                      = $data['Edad'];
        $this->IdMedicoTratante          = $data['IdMedicoTratante'];
        $this->DescripcionMedicoTratante = $data['DescripcionMedicoTratante'];
        $this->IdTomaMuestra             = $data['IdTomaMuestra'];
        $this->IdTipoSeguro              = $data['IdTipoSeguro'];
        $this->TipoSeguro                = $data['TipoSeguro'];
        $this->IdServicio                = $data['IdServicio'];
        $this->DescripcionServicio       = $data['DescripcionServicio'];
        $this->IdProcedencia             = $data['IdProcedencia'];
        $this->DescripcionProcedencia    = $data['DescripcionProcedencia'];
        $this->TriajeCOVID               = false;
        $this->Estado                    = $data['Estado'];
        $this->EsPrograma                = $data['EsPrograma'];
        $this->id_atencion               = $data['id_atencion'];
        $this->empleado_id               = auth()->id();
        $this->IdUsuarioReg              = auth()->id();
        $this->IdReceta                  = $data['IdReceta'] ?? $data['orden_id'] ?? null;
        $this->EsExterna                 = $data['EsExterna'] ?? false;
        if (!isset($this->IdOrdenLaboratorio)) {
            $this->EstadoImpresion = 'No Impreso';
        }

        $this->save();

        //2. Guarda examenes
        foreach ($data['examenes'] as $examen) {
            $NroExamen = $examen['NroExamen'] ?? 1;
            Examen::saveData($examen['IdExamenPlantilla'], $this->IdOrdenLaboratorio, null, $NroExamen);
        }

        //3. Actializa estado de la orden
        $this->despacharReceta();

        //4. Inserta en interfazado
        $this->insertInInterfazado();

        //5. Registra en auditoria
        auditStore($this, 'Registrar');

        //6. Dispara evento
        event(new OrdenEvent($this->IdOrdenLaboratorio, "Registrar", auth()->id()));
        return $this;
    }

    public function updateExamenes($examenes)
    {
        $examenes = collect($examenes)->sortBy('child');
        $examenesArr = $examenes->pluck('IdExamenPlantilla')->toArray();
        $examenesReg = $this->examenes->load('childs');
        $examenesRegArr = $examenesReg->pluck('clave_e')->toArray();
        $examenesAdd = [];
        $examenesRm = [];

        //Agregar nuevos examenes a una orden
        foreach ($examenesArr as $examen) {
            if (in_array($examen, $examenesRegArr)) continue;
            $temp = Examen::saveData($examen, $this->IdOrdenLaboratorio);
            $examenesAdd[] = $temp->Descripcion;
        }

        //Eliminar examenes
        foreach ($examenesReg->toArray() as $examen) {
            if ($examen['examen_id'] || in_array($examen['clave_e'], $examenesArr)) continue;
            $examenesRm[] = $examen['Descripcion'];
            $audReg = Examen::generateToAuditoriaExamen($examen);
            if ($examen['child']) {
                DB::delete("DELETE FROM SISJAEN.dbo.Pruebas WHERE IdExamen = ?", [$examen['IdExamen']]);
                DB::delete("DELETE FROM SISJAEN.dbo.Examenes WHERE IdExamen = ?", [$examen['IdExamen']]);
            } else {
                $childs = $examen['childs'];
                foreach ($childs as $child) {
                    DB::delete("DELETE FROM SISJAEN.dbo.Pruebas WHERE IdExamen = ?", [$child['IdExamen']]);
                }
                DB::delete("DELETE FROM SISJAEN.dbo.Examenes WHERE child = 1 and examen_id = ?", [$examen['IdExamen']]);
                DB::delete("DELETE FROM SISJAEN.dbo.Examenes WHERE IdExamen = ?", [$examen['IdExamen']]);
            }
            auditStore("Examenes", "Eliminar", $examen['IdExamen'], json_encode($audReg));
        }

        $this->updateEstado();
        $this->insertInInterfazado();
        auditStore($this, 'EditarExamenes');
        $message = ['added' => $examenesAdd, 'removed' => $examenesRm];
        event(new OrdenEvent($this->IdOrdenLaboratorio, "EditarExamenes", auth()->id(), true, $message));

        return $this;
    }

    public function updateEstado()
    {
        $estado = 'Completado';
        $examenes = $this->examenes()->get();
        $examenes->each(function ($examen) use (&$estado) {
            if (!$examen->child) {
                $examen->Childs->each(function ($child) use (&$estado) {
                    if (!$child->IdEmpleadoValido) {
                        $estado = 'Procesando';
                    }
                });
            } else {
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

    public function despacharReceta()
    {
        if ($this->EsExternar) return;
        if ($this->TipoReferencia != 'N° Orden') return;
        $receta = $this->receta;
        if (!$receta->idReceta) return;
        $receta->idEstado = 2;
        $receta->save();

        $recetaDetalle = $receta->detalles;
        $this->load('examenes.servicioByCodigoSis');
        foreach ($this->examenes as $key => $examen) {
            if (!$examen->servicioByCodigoSis) continue;
            $recetaDetalle->where('idItem', $examen->servicioByCodigoSis->IdProducto)->each(function ($detalle) {
                RecetaDetalle::where('idReceta', $detalle->idReceta)
                    ->where('idItem', $detalle->idItem)
                    ->update(['idEstadoDetalle' => 2]);
            });
        }
    }

    public function revertirReceta()
    {
        if ($this->EsExternar) return;
        if ($this->TipoReferencia != 'N° Orden') return;
        $receta =  $this->receta;
        if (!$receta->idReceta) return;
        $receta->idEstado = 1;
        $receta->save();

        $recetaDetalle = $receta->detalles;
        $this->load('examenes.servicioByCodigoSis');
        foreach ($this->examenes as $key => $examen) {
            if (!$examen->servicioByCodigoSis) continue;
            $recetaDetalle->where('idItem', $examen->servicioByCodigoSis->IdProducto)->each(function ($detalle) use (&$items) {
                RecetaDetalle::where('idReceta', $detalle->idReceta)
                    ->where('idItem', $detalle->idItem)
                    ->update(['idEstadoDetalle' => 1]);
            });
        }
    }

    public function insertInInterfazado()
    {

        $examenes = $this->examenesAutomaticos();
        if (count($examenes)) {
            $interCab = InterLabCabecera::where('num_orden', $this->IdOrdenLaboratorio)->first();
            if (!$interCab) {
                $interCab = $this->insertInterLabCabecera();
            }
            $current_exams = $interCab->detalles()->pluck('cptCodigo')->toArray();
            $examenes = $examenes->filter(function ($item) use ($current_exams) {
                return !in_array($item->plantilla->codigo, $current_exams);
            });
            $detalles = $examenes->map(function ($item) {
                $plant = $item->plantilla;
                $interDet = new InterLabDetalle();
                $interDet->cptCodigo = $plant->codigo;
                $interDet->cpt = $item->Descripcion;
                $interDet->DNI = '00000000';
                $interDet->item = $item->Descripcion;
                $interDet->idEstado = 1;
                $interDet->und = "S/N";
                return $interDet;
            });

            $interCab->detalles()->saveMany($detalles);
            return $interCab;
        }
        return null;
    }

    public function insertInterLabCabecera()
    {
        $paciente = $this->paciente;
        $medico = $this->medico;
        $servicio = $this->servicio;
        $userMedico = $medico->empleado ?? null;

        $interCab = new InterLabCabecera;
        $interCab->num_orden = $this->IdOrdenLaboratorio;
        if ($paciente->IdPaciente) {
            $interCab->aPaterno = $paciente->ApellidoPaterno;
            $interCab->aMaterno = $paciente->ApellidoMaterno;
            $interCab->primerNombre = $paciente->PrimerNombre;
            $sNombre = $paciente->SegundoNombre . ' ' . $paciente->TercerNombre;
            $interCab->segundoNombre = trim($sNombre);
            $interCab->sexo = $paciente->IdTipoSexo == 1 ? 'M' : 'F';
            $interCab->Historia = $paciente->NroHistoriaClinica;
        } else {
            $interCab->Historia = $this->NroHistoriaClinica;
            $partes = explode(' ', $this->ApellidosNombres);
            $interCab->aPaterno = $partes[0];
            $interCab->aMaterno = $partes[1];
            $interCab->primerNombre = $partes[2];
            $sNombre = '';
            if (count($partes) > 3) {
                $sNombre = implode(" ", array_slice($partes, 3));
            }
            $interCab->segundoNombre = $sNombre;
            $interCab->sexo = str_contains(strtoupper($this->PacienteNombre), 'FEMENINO') ? 'F' : 'M';
        }
        $paciente = needle($paciente);
        $interCab->PacienteEmail = $paciente->Email ?? "S/N";
        $interCab->PacienteId = $paciente->IdPaciente ?? "00";
        $interCab->PacienteTipoDocumento = $paciente->IdDocIdentidad ?? 1;
        $interCab->PacienteDocumento = $paciente->NroDocumento ?? $this->NroDocumento;
        $interCab->fnacimiento = $paciente->FechaNacimiento ?? Carbon::now()->format('Y-m-d');


        $interCab->PacienteFiliacion = '00';
        $interCab->cama = "00";
        $interCab->dxCodigo = "00";
        $interCab->dx = "S/N";
        $interCab->medicoDNI = optional($userMedico)->DNI ? substr($userMedico->DNI, 0, 8) : 'S/N';
        $interCab->medicoDocIdent = $userMedico->DNI ?? 'S/N';
        $interCab->medico = $userMedico->FullName ?? 'S/N';
        $interCab->medicoColegiatura = $medico->Colegiatura ?? 'S/N';
        $interCab->servicioCodigo = $servicio->Codigo ?? 'S/N';
        $interCab->servicio = $servicio->Nombre ?? 'S/N';
        $interCab->isEstado = true;
        $interCab->fechaHoraMuestra = Carbon::now()->format('Y-m-d H:i:s');
        $interCab->save();
        return $interCab;
    }

    public static function storeInCita($IdCuenta, $IdOrden, $IdTomaMuestra, $EsPrograma)
    {
        $cuenta = Atencion::where('IdCuentaAtencion', $IdCuenta)->first();
        $ordenMed = RecetaServ::where('IdReceta', $IdOrden)->with(['Detalles.Item'])->first();
        $paciente = $cuenta->paciente;
        // $orden = new Orden();
        $orden = [];
        $esExterna = $cuenta->OrdenExterna;
        $servicio = $esExterna ? $cuenta->servicioIngreso : $ordenMed->servicio;
        $generaPago = $cuenta->tipoFinanciamiento->GeneraReciboPago;
        $estado = $generaPago ? 'Pendiente Pago' : 'Ingresado';
        $orden['TipoReferencia'] = $generaPago ? 'N° Boleta' : 'N° Orden';
        $orden['CodigoReferencia'] = $generaPago ? null : $IdOrden;
        $orden['IdPaciente'] = $paciente->IdPaciente;
        $orden['NroHistoriaClinica'] = $paciente->NroHistoriaClinica;
        $orden['NroDocumento'] = $paciente->NroDocumento;
        $orden['ApellidosNombres'] = $paciente->ApellidosNombres;
        $orden['DireccionDomicilio'] = $paciente->DireccionDomicilio;
        $orden['Sexo'] = $paciente->Sexo->Descripcion;
        $orden['Edad'] = $paciente->EdadText;
        $orden['IdMedicoTratante'] = $esExterna ? null : $ordenMed->idMedicoReceta;
        $orden['DescripcionMedicoTratante'] = $esExterna ? null : $ordenMed->medico->empleado->ApellidosNombres;
        $orden['IdTomaMuestra'] = $IdTomaMuestra;
        $orden['IdTipoSeguro'] = $cuenta->idFuenteFinanciamiento;
        $orden['TipoSeguro'] = $cuenta->fuenteFinanciamiento->Descripcion;
        $orden['IdServicio'] = $servicio->IdServicio;
        $orden['DescripcionServicio'] = $servicio->Nombre;
        $orden['IdProcedencia'] = $servicio->IdTipoServicio;
        $orden['DescripcionProcedencia'] = $servicio->tipoServicio->Descripcion;
        $orden['TriajeCOVID'] = false;
        $orden['Estado'] = $estado;
        $orden['EsPrograma'] = $EsPrograma;
        $orden['id_atencion'] = $IdCuenta;
        $orden['empleado_id'] = auth()->id();
        $orden['IdUsuarioReg'] = auth()->id();
        $orden['IdReceta'] = $esExterna ? null : $IdOrden;
        $orden['EstadoImpresion'] = 'No Impreso';
        $orden['EsExterna'] = $esExterna;
        $orden['examenes'] = [];
        if ($cuenta->OrdenExterna) {
            $procedimientos = $cuenta->admisionProcedimientos;
            $examenes = ExamenPlantilla::query()->IsActive()->whereIn('codigo', $procedimientos->pluck('Item.Codigo')->toArray())->get();
            foreach ($examenes as  $value) {
                $detalle = $procedimientos->where('Item.Codigo', $value->codigo)->first();
                for ($i = 0; $i < $detalle->CantidadSolicitada; $i++) {
                    $orden['examenes'][] = ['IdExamenPlantilla' => $value['IdExamenPlantilla'], 'NroExamen' => $i + 1];
                }
            }
        } else {
            //save examenes
            if ($ordenMed) {
                $detalles = $ordenMed->Detalles;
                $examenes = ExamenPlantilla::query()->IsActive()->whereIn('codigo', $detalles->pluck('Item.Codigo')->toArray())->get();
                foreach ($examenes as  $value) {
                    $detalle = $detalles->where('Item.Codigo', $value->codigo)->first();
                    for ($i = 0; $i < $detalle->CantidadPedida; $i++) {
                        $orden['examenes'][] = ['IdExamenPlantilla' => $value['IdExamenPlantilla'], 'NroExamen' => $i + 1];
                    }
                }
            }
        }

        $new = (new Orden())->storeData($orden);
        return $new;
    }

    public function anular()
    {
        $userId = auth()->id();
        $user = User::find($userId);
        $id = $this->IdOrdenLaboratorio;
        $ordenRes = OrdenListResources::make($this)->resolve();
        $event = new OrdenEvent($id, "Eliminar", auth()->id());
        $identificador = $this->interLabCabecera->identificador;
        if ($this->Estado === "Completado" && !$user->canCargo("Respons.Laboratorio")) {
            throw new \Exception("No tienes permisos para eliminar una orden completada");
        }
        $examenesValidos = Examen::where('IdOrdenLaboratorio', $id)->whereNotNull('IdEmpleadoValido')->count();
        if ($examenesValidos > 0 && !$user->canCargo("Respons.Laboratorio")) {
            throw new \Exception("No se puede eliminar una orden con examenes validados");
        }
        // REVERTIR ESTADO DE RECETA
        $this->revertirReceta();
        $examenes = Examen::with(['Pruebas', 'Area', 'Valido' => function ($query) {
            $query->select('IdEmpleado', 'ApellidoPaterno', 'ApellidoMaterno', 'Nombres');
        }])
            ->withCount('Pruebas')
            ->where('IdOrdenLaboratorio', $id)
            ->orderBy('pruebas_count', 'asc')
            ->get();

        $examenesGrouped = $examenes->groupBy('Area.Nombre');
        $examenesPurged = Examen::purgarDataParaAuditoria($examenesGrouped);
        $js_detalles = json_encode(['orden' => $ordenRes, 'examenes' => $examenesPurged]);
        auditStore("OrdenesLaboratorio", "Eliminar", $id, $js_detalles);
        DB::delete("delete from Pruebas where EXISTS (select IdExamen from Examenes WHERE IdExamen = Pruebas.IdExamen AND IdOrdenLaboratorio = $id)");
        // DB::delete("delete from Pruebas where IdExamen in (select IdExamen from Examenes WHERE IdOrdenLaboratorio = '$id')");
        DB::delete("delete from Examenes WHERE child = 1 and IdOrdenLaboratorio = '$id'");
        DB::delete("delete from Examenes WHERE child = 0 and IdOrdenLaboratorio = '$id'");
        DB::delete("delete from InterLabDetalle WHERE identificador = '$identificador'");
        DB::delete("delete from InterLabCabecera WHERE num_orden = '$id'");
        DB::delete("delete from OrdenesLaboratorio WHERE IdOrdenLaboratorio = '$id'");
        $this->delete();
        event($event);
        return $ordenRes;
    }
}
