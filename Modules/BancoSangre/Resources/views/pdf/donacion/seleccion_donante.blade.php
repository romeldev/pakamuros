<html>

<body>
    {{-- DATOS GENERALES --}}
    @php
        $post_paciente = $solicitud->postulante;
        $examPreDon = optional($solicitud->examenPreDonacion);
    @endphp

    {{-- Cabecera del reporte --}}
    <table width="100%">
        <tr>
            <td colspan="5" class="title text-center"> <strong>FORMATO DE SELECCIÓN DEL POSTULANTE </strong></td>
        </tr>
        <tr>
            <td colspan="5">PACIENTE: {{ needle($solicitud->paciente)->ApellidosNombres }}</td>
        </tr>
        <tr>
            <td rowspan="3" width="10%">
                FECHA: <br>
                (dd/mm/aa)
            </td>
            <td rowspan="3" width="15%" class="border-box text-center">
                <strong>{{ dateFormat($solicitud->fechaSolicitud, 'd/m/Y') }}</strong>
            </td>
            <td width="30%" class="pl-2">
                N° POSTULANTE:
            </td>
            <td>
                <strong style="font-size: 12">{{ str_pad($solicitud->codigoPostulante, 7, '0', STR_PAD_LEFT) }}</strong>
            </td>
            <td>
                HEMATOCRITO: {{ $examPreDon->hematocrito }}
            </td>
        </tr>
        <tr>
            <td width="30%" class="pl-2">
                CÓDIGO DONANTE:
            </td>
            <td>
                <strong style="font-size: 12">{{ str_pad($solicitud->codigoDonante, 7, '0', STR_PAD_LEFT) }}</strong>
            </td>
            <td>
                HEMOGLOBINA: {{ $examPreDon->hemoglobina }}
            </td>
        </tr>
        <tr>
            <td width="30%" class="pl-2">
                {{ optional($post_paciente->TipoDocIdentidad)->Descripcion }}:
            </td>
            <td>
                {{ $post_paciente->NroDocumento }}
            </td>
            <td>
                G.S Y R.H FENOTIPO:
                {{ implode(' ', [$examPreDon->grupo_sanguineo, $examPreDon->factor_rh, optional(optional($examPreDon)->fenotipo)->nombre]) }}
            </td>
        </tr>
        <tr>
            <td class="pt-2" width="10%">
                TIPO DONANTE:
            </td>
            <td class="pt-2" colspan="2">
                <strong>{{ strtoupper($solicitud->tipoDonante->nombre) }}</strong>
            </td>
            <td class="pt-2">
                TOMO PRUEBA:
            </td>
            <td class="pt-2">
                {{ optional(optional($examPreDon)->tomoPrueba)->FullName }}
            </td>
        </tr>
    </table>

    {{-- DATOS PERSONALES --}}
    @php
        $distrito = $post_paciente->DistritoDomicilio;
        $provincia = $distrito ? $distrito->provincia : null;
        $departamento = $provincia ? $provincia->departamento : null;
    @endphp
    <table width="100%">
        <tr>
            <td colspan="6" class="border-top"><strong>1. DATOS PERSONALES</strong></td>
        </tr>
        <tr>
            <td>APELLIDOS: </td>
            <td colspan="5">{{ $post_paciente->ApellidoPaterno . ' ' . $post_paciente->ApellidoMaterno }}</td>
        </tr>
        <tr>
            <td>NOMBRES: </td>
            <td colspan="2">{{ $post_paciente->Nombres }}</td>
            <td>SEXO: </td>
            <td colspan="2">{{ $post_paciente->tipoSexo->Descripcion }}</td>
        </tr>
        <tr>
            <td>EDAD:</td>
            <td colspan="2">{{ $solicitud->edad_postulante_anos }} AÑOS</td>
            <td>ESTADO CIVIL: </td>
            <td colspan="2">{{ needle($post_paciente->TipoEstadoCivil)->Descripcion }}</td>
        </tr>
        <tr>
            <td>LUGAR NACIMIENTO: </td>
            <td colspan="2">{{ needle($post_paciente->DistritoNacimiento)->Nombre }}</td>
            <td>PROCEDENCIA: </td>
            <td colspan="2">{{ needle($post_paciente->DistritoProcedencia)->Nombre }}</td>
        </tr>
        <tr>
            <td>DIRECCIÓN DOMICILIO: </td>
            <td colspan="5">{{ $post_paciente->DireccionDomicilio }}</td>
        </tr>
        <tr>
            <td width="15%">
                DISTRITO:
            </td>
            <td>
                {{ needle($distrito)->Nombre }}
            </td>
            <td width="15%">
                PROVINCIA:
            </td>
            <td>
                {{ needle($provincia)->Nombre }}
            </td>
            <td width="15%">
                DEPARTAMENTO:
            </td>
            <td>
                {{ needle($departamento)->Nombre }}
            </td>
        </tr>
        <tr>
            <td width="15%">
                OCUPACIÓN:
            </td>
            <td>
                {{ needle($post_paciente->TipoOcupacion)->descripcion }}
            </td>
            <td width="15%">
                TELÉFONO:
            </td>
            <td>
                {{ $post_paciente->Telefono }}
            </td>
            <td width="15%">
                CELULAR:
            </td>
            <td>

            </td>
        </tr>
        <tr>
            <td width="15%">
                E-MAIL:
            </td>
            <td>
                {{ $post_paciente->Email }}
            </td>
            <td width="15%">
                LUGAR TRABAJO:
            </td>
            <td colspan="3">
            </td>
        </tr>
        @foreach (needle($solicitud->postulante)->viajes as $viaje)
            <tr>
                <td width="15%">
                    VIAJE:
                </td>
                <td>
                    {{ $viaje->lugar }}
                </td>
                <td width="15%">
                    PERMANENCIA:
                </td>
                <td>
                    {{ $viaje->valorPermanencia . ' ' . $viaje->permanencia->nombre }}
                </td>
                <td width="15%">
                    FECHA:
                </td>
                <td>
                    {{ dateFormat($viaje->fechaViaje, 'd/m/Y') }}
                </td>
            </tr>
        @endforeach
    </table>

    {{-- EXAMEN FISICO --}}
    @php
        $examenFisico = $solicitud->examenFisico;
    @endphp
    @if ($examenFisico)
        <table width="100%">
            <tr>
                <td colspan="8" class="border-top">
                    <strong>2. EXAMEN FISICO</strong>
                </td>
            </tr>
            <tr>
                <td width="15%">PESO:</td>
                <td>{{ $examenFisico->peso }} Kg.</td>
                <td>TALLA:</td>
                <td>{{ $examenFisico->talla }} mt.</td>
                <td>PRESIÓN ARTERIAL:</td>
                <td>{{ $examenFisico->presion_sistolica }} / {{ $examenFisico->presion_diastolica }} mmHg</td>
            </tr>
            <tr>
                <td width="15%">FREC. CARD. :</td>
                <td>{{ $examenFisico->frec_cardiaca }}</td>
                <td>TEMPERATURA:</td>
                <td>{{ $examenFisico->temperatura }} °C</td>
                <td>INSPECCION BRAZOS (ACCESO VENOSO)</td>
                <td colspan="3">{{ $examenFisico->accesoVenoso->nombre ?? null }}</td>
            </tr>
            <tr>
                <td width="15%">Observaciones:</td>
                <td colspan="7">{{ $examenFisico->observacion }}</td>
            </tr>
            @if ($examenFisico->EstadoexamenfisicoId == 3)
                <tr>
                    <td colspan="8" class="border-top">EN CASO EL POSTULANTE NO CALIFIQUE HASTA ESTE PUNTO, SE DA POR
                        FINALIZADO EL PROCESO DE
                        SELECCIÓN. FIRMANDO EL POSTULANTE EN SEÑAL DE ACEPTACIÓN: (PRE-EXTRACCIÓN)</td>
                </tr>
                <tr>
                    <td colspan="8" class="height-45"></td>
                </tr>
                <tr>
                    <td colspan="3" class="border-top dotted text-center">FIRMA DEL ENTREVISTADOR</td>
                    <td></td>
                    <td colspan="4" class="border-top dotted text-center">FIRMA DEL POSTULANTE</td>
                </tr>
                <tr>
                    <td colspan="3" class="text-center">{{ $examenFisico->especialistaEvalua->FullName ?? null }}
                    </td>
                    <td></td>
                    <td colspan="4" class="text-center">{{ $post_paciente->FullName }}</td>
                </tr>
            @endif
        </table>
    @endif
    {{-- Cuestionario examinador --}}
    @php
        $request = new \Illuminate\Http\Request();
        $respuestasExaminador = Modules\BancoSangre\Http\Resources\Seleccion\RespuestaEncuestaResource::collection(
            $solicitud->respuestasExaminador,
        )->toArray($request);
    @endphp
    @includeWhen(count($respuestasExaminador) > 0, 'bancosangre::pdf.donacion.layouts.cuetionario', [
        'respuestas' => $respuestasExaminador,
    ])
    {{-- Cuestionario entrevistador --}}
    @php
        $request = new \Illuminate\Http\Request();
        $respuestasEntrevistador = Modules\BancoSangre\Http\Resources\Seleccion\RespuestaEncuestaResource::collection(
            $solicitud->respuestasEntrevistador,
        )->toArray($request);
    @endphp
    @includeWhen(count($respuestasEntrevistador) > 0, 'bancosangre::pdf.donacion.layouts.cuetionario', [
        'respuestas' => $respuestasEntrevistador,
    ])

    {{-- PRECALIFICACIÓN --}}
    @if ($solicitud->precalificacionDetalle)
        <table width="100%" class="tbl-breaker">
            <tr>
                <td colspan="4" class="border-top">
                    <strong>PRE-CALIFICACIÓN</strong>
                </td>
            </tr>
            <tr>
                <td class="text-center" colspan="4">
                    <strong>{{ $solicitud->precalificacion->nombre }}</strong>
                </td>
            </tr>
            @if ($solicitud->precalificacion_id == 3)
                <tr>
                    <td width="15%">
                        TIEMPO:
                    </td>
                    <td>
                        {{ $solicitud->precalificacionDetalle->permanencia->nombre }}
                        {{ $solicitud->precalificacionDetalle->tiempo }}
                    </td>

                    <td width="15%">
                        FECHA QUE PUEDE RETOMAR:
                    </td>
                    <td>
                        {{ $solicitud->precalificacionDetalle->fecha_habilitacion }}
                    </td>
                </tr>
            @endif
            </tr>
            @if ($solicitud->precalificacion_id != 2)
                <tr>
                    <td width="15%">
                        MOTIVO:
                    </td>
                    <td colspan="3">
                        {{ $solicitud->precalificacionDetalle->motivo }}
                    </td>
                </tr>
            @endif
            @if (in_array($solicitud->precalificacion_id, [3, 4]))
                <tr>
                    <td colspan="4">EN CASO SE DETERMINE QUE EL POSTULANTE NO CALIFIQUE, SE DA POR FINALIZADO EL
                        PROCESO. FIRMANDO
                        EN SEÑAL DE ACEPTACIÓN</td>
                </tr>

                <tr>
                    <td colspan="4" class="height-45"></td>
                </tr>
                <tr>
                    <td colspan="4" class="height-45"></td>
                </tr>
                <tr>
                    <td class="border-top dotted text-center" colspan="2">FIRMA Y SELLO DEL ENTREVISTADOR</td>
                    <td></td>
                    <td class="border-top dotted text-center">FIRMA DEL POSTULANTE</td>
                </tr>
                <tr>
                    <td class="text-center" colspan="2">{{ optional($solicitud->especialistaValida)->FullName }}
                    </td>
                    <td></td>
                    <td class="text-center">{{ $post_paciente->FullName }}</td>
                </tr>
                <tr>
                    <td class="text-center" colspan="2"></td>
                    <td></td>
                    <td class="text-center"><strong>(PRE-EXTRACCIÓN)</strong></td>
                </tr>
            @endif
            <tr>
                <td> <strong>OBSERVACIONES:</strong></td>
                <td colspan="3"> </td>
            </tr>
        </table>
    @endif
    @if ($solicitud->precalificacion_id == 2)
        <table width="100%" class="tbl-unbreaker">

            <tr>
                <td colspan="5" class="border-top">
                    <strong>CONSENTIMIENTO INFORMADO DEL POSTULANTE (EG05-FR09):</strong>
                </td>
            </tr>
            <tr>
                <td colspan="5">
                    Yo, voluntariamente dono mi sangre y derivados a esta institución. Concedo autorización para que se
                    obtenga la cantidad apropiada de sangre y sea examinada y utilizada en la transfusion sanguínea.He
                    tenido la oportunidad de preguntar sobre este procedimiento, y entiendo lo que es y cuales son sus
                    riesgos y tambien he tenido oportunidad de rechazar que lo realicen. He revisado y entendido la
                    informacion que me dieron referente a la propagación del virus del SIDA a traves de donaciones de
                    sangre, plaquetas o plasma, por lo tanto, yo considero que mi sangre debe ser examinada para los
                    anticuerpos del SIDA y otras enfermedades infeccionas. EN mi consentimiento yo certifico que he
                    contestado con toda veracidad las preguntas que se me realizaron. Yo por medio de la presente eximo
                    de toda responsabilidad a esta institución y a sus miembros de cualquier reclamo o demanda que yo,
                    mis herederos, ejecutores o administradores tengan o puedan tener en contra de cualquier de ellos en
                    lo que se refiere a esta donación y cualquier consecuencia como resultado directo o indirecto de
                    ella.
                </td>
            </tr>

            <tr>
                <td colspan="4" class="height-45"></td>
                <td rowspan="3" class="text-right border-box">
                </td>
            </tr>
            <tr>
                <td colspan="4" class="height-45"></td>
            </tr>
            <tr>
                <td class="border-top dotted text-center" colspan="2">FIRMA Y SELLO DEL ENTREVISTADOR</td>
                <td></td>
                <td class="border-top dotted text-center">FIRMA DEL POSTULANTE</td>
            </tr>
            <tr>
                <td class="text-center" colspan="2">{{ optional($solicitud->especialistaEntrevista)->FullName }}
                </td>
                <td></td>
                <td class="text-center">{{ $post_paciente->FullName }}</td>
                <td width="10%" class="text-center">HUELLA</td>
            </tr>
        </table>
    @endif
    {{-- DIFERIDO --}}
    @if ($solicitud->diferido)
        <strong style="font-size: 10rem;color:red; padding-left: 3rem;">DIFERIDO</strong>
    @endif
</body>

</html>

<style>
    td {
        font-size: 9px;
        /*padding-left: 0.5rem !important;*/
    }
</style>
