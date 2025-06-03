<?php

namespace Modules\ConsultaExterna\Http\Requests;

use App\Services\ServicioRefcon;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\CuentaAtencion;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\Receta;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Common\TipoFinanciamiento;
use App\SIGH\Models\Maestra\OrigenAtencion;
use App\SIGH\Models\Maestra\Sexo;
use App\SIGH\Models\Maestra\TipoReferencia;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Modules\Common\Models\Parametro;
use Modules\ConsultaExterna\Models\Cita;
use Modules\ConsultaExterna\Models\ProgramacionMedica;
use Modules\Facturacion\Models\CatalogoServicio;
use Modules\Facturacion\Models\PuntoCarga;
use Modules\Facturacion\Models\TipoFinanciamiento as ModelsTipoFinanciamiento;

class AdmisionRequest extends FormRequest
{
    public $admision;

    public function authorize()
    {
        return true;
    }


    public function rules()
    {
        $this->admision = $this->route('admision');
        $origenAtencion = OrigenAtencion::find($this->IdOrigenAtencion);
        $rules = [
            'IdProgramacion' => 'required',
            'IdTipoServicio' => 'required',
            'IdOrigenAtencion' => 'required',
            'IdEspecialidad' => 'required',
            'IdServicioIngreso' => 'required',
            'IdMedicoIngreso' => 'required',
            'FechaIngreso' => 'required|date',
            'IdTipoEdad' => 'required',
            'Edad' => 'required|integer|gte:0',

            'FechaIngreso' => 'required|date|after_or_equal:' . now()->format('Y-m-d'),
            'HoraInicio' => 'required',
            'HoraFin' => 'required',

            'IdFuenteFinanciamiento' => 'required',
            'IdTipoFinanciamiento' => 'required',

            'Paciente.IdPaciente' => 'required',

            'IdEstadoCuenta' => 'required',
            'IdEstadoAtencion' => 'required',
            'IdEstadoCita' => 'required',
            'IdProductoCita' => 'required',

            
            'EsCitaAdicional' => 'nullable|boolean',
            'IntraExtraMural' => 'required',
            
            'Telefono' => [
                'required',
                // 'regex:/^\d{7,9}$/',  // Permitir solo números de 7 a 9 dígitos
                'regex:/^\d{7}$|^\d{9}$/',  // Aceptar exactamente 7 o 9 dígitos
                'min:7', // Longitud mínima de 7
                'max:9', // Longitud máxima de 9
            ],
            

            'NombreSolicitante' => [
                'required',
                'string',
                'min:2',
                'max:50',
                function ($attribute, $value, $fail) {
                    $blockedNames = ['AAA', 'NNN', 'DESCONOCIDO', 'XXXX', 'ZZZZ'];
                    if (in_array(strtoupper($value), $blockedNames)) {
                        $fail('Este nombre es incorrecto.');
                    }
                    if (preg_match('/^([a-zA-Z])\1+$/', $value)) {
                        $fail('Este nombre no puede contener caracteres repetidos.');
                    }
                    // Validación que permite solo letras (tildadas, ñ, ü) y espacios
                    if (preg_match('/[^a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]/', $value)) {
                        $fail('El nombre solo puede contener letras, espacios y caracteres especiales válidos como ñ, ü.');
                    }
                },
                'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/',
            ],

        ];
        

        if($this->IdTipoFinanciamiento== TipoFinanciamiento::SIS) {
            $rules['Filiacion.IdSiaSis'] = 'required';
            $rules['Filiacion.CodigoAsegurado'] = 'required';

        }

        /*if($this->IdTipoReferenciaOrigen) {
            $rules['IdEstablecimientoOrigen'] = 'required';
            $rules['NroReferenciaOrigen'] = 'required|regex:/^\d{3,5}-\d{5}$/';
            $rules['FechaReferencia'] = 'nullable|date';

            if(param('ADMISION.VALIDA_REFERENCIA') && $this->IdTipoReferenciaOrigen==TipoReferencia::MINSA) {
                 $rules['IdReferenciaOrigen'] = 'required';
             }//se quitó 
        }*/

        if($this->IdTipoFinanciamiento==TipoFinanciamiento::SIS) {
            //$codigoEstab = Parametro::findKey('DATOS_GENERALES.CODIGO');
            //if($this->Filiacion['CodigoEstab']!=$codigoEstab){
            
            if($origenAtencion->Codigo === 'R'){
                $rules['IdTipoReferenciaOrigen'] = 'required';
                $rules['IdEstablecimientoOrigen'] = 'required';
                $rules['NroReferenciaOrigen'] = 'required|regex:/^\d{3,5}-\d{5}$/';
                $rules['FechaReferencia'] = 'nullable|date';
                if($this->IdTipoReferenciaOrigen) {
                    if(param('ADMISION.VALIDA_REFERENCIA') && $this->IdTipoReferenciaOrigen==TipoReferencia::MINSA) {
                        $rules['IdReferenciaOrigen'] = 'required';
                    }
                }
            }
        }
        if($this->IdTipoFinanciamiento==TipoFinanciamiento::SIS && $this['Filiacion.FechaCaducidad']) {
            $rules['Filiacion.FechaCaducidad'] = 'nullable|date|after_or_equal:FechaIngreso';
        }
        $servicio = Servicio::find($this->IdServicioIngreso);

        /*$codigoEstabGeneral = Parametro::findKey('DATOS_GENERALES.CODIGO'); // Se agregó - Código del establecimiento general del sistema
        $codigoEstabPaciente = $this->Filiacion['CodigoEstab'] ?? null; // Se agregó - Código del establecimiento de filiación del paciente


        if ($this->IdTipoFinanciamiento == TipoFinanciamiento::SIS) {  // Validar solo si el tipo de financiamiento es SIS
            if ($servicio && $codigoEstabPaciente !== $codigoEstabGeneral) {
                // Verificar el valor de RupturaAdscripcion
                if ($servicio->RupturaAdscripcion == Servicio::RUPTURA_ACTIVA) {
                    // Reglas cuando la ruptura es activa
                    $rules['IdEstablecimientoOrigen'] = 'required';
                    $rules['NroReferenciaOrigen'] = 'required';
                } elseif ($servicio->RupturaAdscripcion == Servicio::RUPTURA_INACTIVA) {
                    // Reglas cuando la ruptura es inactiva
                    unset($rules['IdEstablecimientoOrigen']);
                    unset($rules['NroReferenciaOrigen']);
                }
            }
        } */

        // Verificar el valor de SincronizaLab
        if ($servicio->SincronizaLab == 1) {
            $rules['IdEmpleadoPrueba'] = 'required';
            $rules['EsPrograma'] = 'required';
        }
    
        // Verificar el campo GeneraOrden
        if ($servicio->GeneraOrden) {
            $rules['IdRecetaV'] = 'required';
    
            if ($this->OrdenExterna == '1') {
                $rules['IdRecetaV'] = 'nullable';
                $rules = array_merge($rules, [
                    'Diagnosticos' => 'required|array',
                    'Diagnosticos.*.IdDiagnostico' => 'required',
                    'Diagnosticos.*.IdSubClasificacionDx' => 'required',
                    'Procedimientos' => 'required|array',
                    'Procedimientos.*.IdProducto' => 'required',
                    'Procedimientos.*.IdDiagnostico' => 'required',
                    'Procedimientos.*.Cantidad' => 'required',
                ]);
            }
        }
    

        return $rules;
    }

    public function messages()
    {
        return [
            'Filiacion.FechaCaducidad.after_or_equal' => 'La fecha de caducidad debe ser mayor o igual a la fecha de ingreso',
           // 'IdReferenciaOrigen.required' => 'El ID de referencia REFCON es requerido', se quitó

            'NombreSolicitante.required' => 'El nombre es obligatorio.',
            'NombreSolicitante.min' => 'El nombre debe tener al menos 2 caracteres.',
            'NombreSolicitante.max' => 'El nombre no puede tener más de 50 caracteres.',
            'NombreSolicitante.regex' => 'El nombre solo puede contener letras y espacios.',
            'Telefono.regex' => 'El número de teléfono debe tener exactamente 7 (fijo) o 9 (celular) dígitos.',
            
        ];
    }
    public function prepareForValidation()
    {
        $this->merge([
            'Telefono' => preg_replace('/\D/', '', $this->Telefono), // Elimina todos los caracteres no numéricos
            'NombreSolicitante' => preg_replace('/\s+/', ' ', trim($this->NombreSolicitante)),
            'NombreSolicitante' => trim($this->input('NombreSolicitante'))
        ]);
    }
    
    public function withValidator($validator)
    {
        if( !$validator->fails() ) {
            $validator->after(function ($validator) {

                if( !$this->validarCitaAdicionalSiguienteDia($validator)) return;

                if( !$this->validarCuentaVinculadaYOrden($validator)) return;

                // if( !$this->validarReferenciaRefcon($validator) ) return;

                if(!$this->validarQuienAtiendeConsultorio($validator)) return;

                // validar si se puede modificar debido al estado de facturacion
                if( !$this->validarActualizarFacturacion($validator) ) return;

                // validar el numero maximo de citas del paciente en el mes segun financiamiento
                // if( !$this->validarMaxCitasEnMes($validator) ) return;

                // validar que citas del paciente del mismo dia no se crucen
                if( !$this->validarCitaPacienteDiaHora($validator) ) return;

                // validar que el paciente no tenga mas de una cita en el dia para el mismo servicio
                if( !$this->validarCitaUnicaEnElDia($validator) ) return;

                // validar que la hora de inicio y fin no se crucen
                if( !$this->validarHoraInicioFin($validator) ) return;

                //if( !$this->validaCruceProgramacionMedico($validator)) return; 

                // Validar precio para el producto de admision
                $producto = CatalogoServicio::find($this->IdProductoCita);
                $tipoFinanciamiento = ModelsTipoFinanciamiento::find($this->IdTipoFinanciamiento);
                $precio = $producto->Precios()->where('IdTipoFinanciamiento', $this->IdTipoFinanciamiento)->first();
                if($precio===null) {
                    $message = "No se encontro precio para el producto {$producto->Nombre} y el tipo de financiamiento {$tipoFinanciamiento->Descripcion}";
                    $validator->errors()->add('IdProductoCita', $message);
                    return;
                }
            });
        }
    }

    public function validarReferenciaRefcon($validator)
    {
        $validarReferenciaCita = true; // DB params

        if($validarReferenciaCita==false) return;

        $servicioRefcon = new ServicioRefcon();

        $paciente = Paciente::find($this['Paciente.IdPaciente']);

        // dd($estab->Codigo, $paciente->IdDocIdentidad, $paciente->NroDocumento);

        $res = $servicioRefcon->consultaReferenciaPaciente(
            param('DATOS_GENERALES.CODIGO'),
            $paciente->IdDocIdentidad,
            $paciente->NroDocumento,
        );

        if($res['success']){
            $referencia = collect($res['data'])->where('numeroReferencia', $this->NroReferenciaOrigen);
            dd('no se puede verificar que el paciente de la cita sea el mismo ya que no se puede consultar la referencia solo con el numero');
        }else {
            dd('no se encontro la referencia');
        }
    }

    public function validarActualizarFacturacion($validator)
    {
        if($this->admision && $this->admision->Cuenta->IdEstado==1) {
            $message = "La cuenta ya no esta aperturada";
            $validator->errors()->add('IdCuenta', $message);
        }

        return true;
    }

    public function validarMaxCitasEnMes($validator)
    {
        if($this->IdTipoFinanciamiento == TipoFinanciamiento::SIS){
            $fechaInicio = Carbon::parse($this->FechaIngreso);
            $citas = Cita::whereYear('Fecha', '=', $fechaInicio->format('Y'))
                ->whereMonth('Fecha', '=', $fechaInicio->format('m'))
                ->where('IdServicio', $this->IdServicioIngreso)
                ->where('IdPaciente', $this->Paciente['IdPaciente'])
                ->when($this->admision && $this->admision->Cita->IdCita, function($query, $value) {
                    return $query->where('IdCita', '<>', $value);
                })
                ->get();

            if($citas->count()>5) {
                $message = "El paciente ya tiene 5 citas en el mes";
                $validator->errors()->add('Paciente.IdPaciente', $message);
                return false;
            }
        }
        return true;
    }

    public function validarCitaPacienteDiaHora($validator)
    {
        $fechaIngreso = Carbon::parse($this->FechaIngreso);
        $citas = Cita::whereDate('Fecha', $fechaIngreso->format('Y-m-d'))
            ->where('IdPaciente', $this->Paciente['IdPaciente'])
            ->when($this->admision && $this->admision->Cita->IdCita, function($query, $value) {
                return $query->where('IdCita', '<>', $value);
            })
            ->get();

        $fechaInicio = Carbon::parse($this->FechaIngreso.' '.$this->HoraInicio);
        $fechaFin = Carbon::parse($this->FechaIngreso.' '.$this->HoraFin);

        $citasCruce = $citas->filter(function($cita) use ($fechaInicio, $fechaFin) {
            $fechaInicioCita = $cita->FechaInicio;
            $fechaFinCita = $cita->FechaFin;
            return $fechaInicio->between($fechaInicioCita, $fechaFinCita->addMinutes(-1)) || $fechaFin->between($fechaInicioCita->addMinutes(1), $fechaFinCita);
        });
        if($citasCruce->count()>0) {
            $message = "Ya tiene cita que se cruza con este horario";
            $validator->errors()->add('FechaIngreso', $message);
            return false;
        }
            
        return true;
    }

    public function validarCitaUnicaEnElDia($validator)
    {
        $fechaIngreso = Carbon::parse($this->FechaIngreso);
        $citas = Cita::whereDate('Fecha', $fechaIngreso->format('Y-m-d'))
            ->where('IdServicio', $this->IdServicioIngreso)
            ->where('IdPaciente', $this->Paciente['IdPaciente'])
            ->when($this->admision && $this->admision->Cita->IdCita, function($query, $value) {
                return $query->where('IdCita', '<>', $value);
            })
            ->get();

        if($citas->count()>0) {
            $message = "El paciente ya tiene una cita para el servicio en la fecha {$fechaIngreso->format('d/m/Y')}";
            $validator->errors()->add('Paciente.IdPaciente', $message);
            return false;
        }
        return true;
    }

    public function validarHoraInicioFin($validator)
    {
        $citas = Cita::whereDate('Fecha', $this->FechaIngreso)
            ->where('IdServicio', $this->IdServicioIngreso)
            ->where('IdMedico', $this->IdMedicoIngreso)
            ->when($this->admision && $this->admision->Cita->IdCita, function($query, $value) {
                return $query->where('IdCita', '<>', $value);
            })
            ->get();

        $fechaInicio = Carbon::parse($this->FechaIngreso.' '.$this->HoraInicio);
        $fechaFin = Carbon::parse($this->FechaIngreso.' '.$this->HoraFin);

        $citasCruce = $citas->filter(function($cita) use ($fechaInicio, $fechaFin) {
            $fechaInicioCita = $cita->FechaInicio;
            $fechaFinCita = $cita->FechaFin;
            return $fechaInicio->between($fechaInicioCita, $fechaFinCita->addMinutes(-1)) || $fechaFin->between($fechaInicioCita->addMinutes(1), $fechaFinCita);
        });

        if($citasCruce->count()>0) {
            $nroCitas = $citasCruce->count();
            $message = "La hora de inicio y/o fin se cruza con ({$nroCitas}) citas";
            $validator->errors()->add('FechaIngreso', $message);
            return false;
        }
        return true;
    }

    public function validaCruceProgramacionMedico($validator){
        $fechaFormateada = date('Y-m-d', strtotime($this->FechaIngreso)); 
        $horaInicio= Carbon::parse($this->HoraInicio);
        $horaFin= Carbon::parse($this->HoraFin);
        
        $programacionMedico = ProgramacionMedica::whereDate("Fecha", $fechaFormateada)
              ->where('IdMedico', $this->IdMedicoIngreso)
              ->get();

        $programacion = $programacionMedico->first(function($prog) use($horaInicio,$horaFin){
            $progInicio    = Carbon::parse($prog->HoraInicio);
            $progFin       = Carbon::parse($prog->HoraFin);
            return $horaInicio->between($progInicio, $progFin->addMinutes(-1)) || $horaFin->between($progInicio->addMinutes(1), $progFin)
                    || $progInicio->between($horaInicio, $horaFin->addMinutes(-1)) || $progFin->between($horaInicio->addMinutes(1), $horaFin);
        });
        
        if($programacion){
            $message = "El Profesional tiene programación con ({$programacion->Servicio->Nombre}) en este horario";
            $validator->errors()->add('FechaIngreso', $message);
            return false;
        }
        return true;    
    }

    public function validarCuentaVinculadaYOrden($validator)
    {   
        if (!empty($this->IdRecetaV) ) {

            // validamos si orden pertenece al paciente
            $receta = Receta::find($this->IdRecetaV);
            if ($receta) {
                                              
                $cuenta = CuentaAtencion::find($receta->idCuentaAtencion);
                
                if(!$cuenta){
                    $validator->errors()->add('IdRecetaV', 'Cuenta de orden no existe'); 
                    return false;
                }

                if($cuenta->IdPaciente != $this->Paciente['IdPaciente']){
                    $validator->errors()->add('IdRecetaV', 'Orden no pertenece al paciente'); 
                    return false;
                }

                $servicio = Servicio::find($this->IdServicioIngreso);
                if($servicio->SincronizaLab == 1){
                    if($receta->IdPuntoCarga != 2){ // punto carga patologia clinica
                        $validator->errors()->add('IdRecetaV', 'Orden no pertenece a Laboratorio'); 
                        return false;
                    }
                }

                if(Atencion::where('IdRecetaV',$this->IdRecetaV)->where('FechaEgreso','<>', null)->first()){
                    $validator->errors()->add('IdRecetaV', 'Orden ya fue vinculada');
                    return false;
                }

                if ($receta->IdPuntoCarga == PuntoCarga::FARMACIA ) {
                    $validator->errors()->add('IdRecetaV', 'Orden pertence a farmacia'); 
                    return false;
                }
                
            }else{

                $validator->errors()->add('IdRecetaV', 'No se encontró orden'); 
                return false;
            }
        }
        return true;
    }

    public function validarQuienAtiendeConsultorio($validator){

        $servicio = Servicio::find($this->IdServicioIngreso);
        $resp = true;
        
        // validamos sexo en el servicio
        if ($servicio->soloTipoSexo == Sexo::MASCULINO || $servicio->soloTipoSexo == Sexo::FEMENINO) {
            if($servicio->soloTipoSexo != $this->Paciente['IdTipoSexo']){
                $message = "El Servicio no atiende a este Sexo";
                $validator->errors()->add('Paciente.IdPaciente', $message);
                $resp = false;
            }
        }

        // validamos dias de atencion en el servicio
        $fechaNacimiento = Carbon::parse($this->Paciente['FechaNacimiento']);
        $fechaIngreso    = Carbon::parse($this->FechaIngreso);
        $edadPacienteDias = $fechaNacimiento->diffInDays($fechaIngreso)-1;

        if ($edadPacienteDias >= $servicio->MinimaEdad && $edadPacienteDias <= $servicio->maximaEdad) {
            $resp = true;
        }else {
            $message = "El Servicio atiende a pacientes con edad en días [". $servicio->MinimaEdad." - ". $servicio->maximaEdad."] el paciente tiene ".$edadPacienteDias.' días';
            $validator->errors()->add('Paciente.IdPaciente', $message);
            $resp = false;
        }

        return $resp;

    }

    public function validarCitaAdicionalSiguienteDia($validator){
        
        $citaAdicional = $this->EsCitaAdicional?? false;

        if($citaAdicional){

            $programacion = ProgramacionMedica::find($this->IdProgramacion);
            $inicio = Carbon::parse($programacion->HoraInicio);
            $fin = Carbon::parse($this->HoraFin);
            
            if ($fin->lessThan($inicio)) {
                $message = "La cita toma el siguiente día";
                $validator->errors()->add('Paciente.IdPaciente', $message);
                return false;
            }
        }

        return true;
    }
}
