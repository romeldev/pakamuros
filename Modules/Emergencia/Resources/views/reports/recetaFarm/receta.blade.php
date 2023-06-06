<style>
    .table-details  {
        border-collapse: collapse !important;
        border: 1px solid black;
        width: 100%;

        border-left: none;
        border-right: none;
    }

    .table-details th, .table-details td {
        border-left: none;
        border-right: none;
    }
</style>

@php
    $esPrescripcion = isset($esPrescripcion)? $esPrescripcion : false;

    $title = $esPrescripcion? 'PRESCRIPCIÓN MÉDICA': 'RECETA MÉDICA';

    $atencion = $receta->atencion;
    $paciente = $atencion->paciente;
    $evolucion = $receta->evolucion;


    $detalles = $receta->detalles()->with('Item')->get();

    $IdDiagnosticos = $detalles->pluck('idDiagnostico')->unique()->toArray();
    //TODO: consultar sobre los diagnosticos de la evolucion mas no de la atencion
    // $diagnosticos = $atencion->diagnosticos()->whereIn('IdDiagnostico', $IdDiagnosticos)->get();

    if($evolucion) {
        $diagnosticos = $evolucion->evolucionDiagnosticos()
            ->with(['Diagnostico', 'SubClasificacionDx'])
            ->whereIn('IdDiagnostico', $IdDiagnosticos)
            ->get();
    }else {
        $diagnosticos = $atencion->atencionDiagnosticos()
            ->with(['Diagnostico', 'SubClasificacionDx'])
            ->whereIn('IdDiagnostico', $IdDiagnosticos)
            ->get();
    }

    $esSis = $atencion->FuenteFinanciamiento->IdFuenteFinanciamiento==3;
    $CodigoAsegurado = $esSis? $atencion->DatosAdicionales->SisFiliacion->CodigoAsegurado: 'x';


    // dd($receta->idReceta);

@endphp

<table border="0" class="table" >
    {{-- cabecera --}}
    <tr>
        <td colspan="2">
            <table border="0" class="table">
                <tr>
                    <td>
                        @include('emergencia::reports.recetaFarm.headerHospital')
                    </td>
                    <td width="100px" class="text-center">
                        <table width="80px" border="1" style="margin: 0 auto; border-collapse: collapse !important;">
                            <tr><th>N° de Receta</th></tr>
                            <tr><th>{{$receta->idReceta}}</th></tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    <tr><th colspan="2">{{ $title }}</th></tr>
    {{-- body --}}
    {{-- <tr><td colspan="2" style="height: 15px;"></td></tr> --}}
    <tr>
        <td>F.Atencion:</td>
        <td>{{ $atencion->FechaIngreso->format('d/m/Y') }}</td>
    </tr>
    <tr>
        <td>F.Vigencia:</td>
        <td>{{ $receta->fechaVigencia->format('d/m/Y') }}</td>
    </tr>
    <tr>
        <td width="80px">Paciente:</td>
        <td>{{ $paciente->ApellidosNombres }}</td>
    </tr>
    <tr>
        <td>Financiamiento:</td>
        <td>{{ $atencion->FuenteFinanciamiento->Descripcion }} | {{ $CodigoAsegurado }}</td>
    </tr>
    <tr>
        <td>Cuenta:</td>
        <td>{{ $atencion->IdCuenta }} | Historia: {{$paciente->NroHistoriaClinica}} | Edad: {{$atencion->EdadText }}</td>
    </tr>
    <tr>
        <td>Servicio:</td>
        <td>{{ $atencion->TipoServicio->Descripcion }}</td>
    </tr>
    <tr>
        <td>Consultorio:</td>
        <td>{{ $receta->Servicio->Nombre }}</td>
    </tr>
    <tr>
        <td>Especialidad:</td>
        <td>{{ $receta->Servicio->Especialidad->Nombre }}</td>
    </tr>
    
    @if ($esPrescripcion)
        <tr><td colspan="2" style="height: 15px;"></td></tr>
        {{-- prescripciones --}}
        <tr>
            <td colspan="2">
                <table class="table-details" border="1">
                    <thead>
                        <tr class="text-center">
                            <th>PRESCRIPCION</th>
                            <th width="50px">Dosis</th>
                            <th width="50px">Via</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($detalles as $detalle)
                            <tr>
                                <td>
                                    {{ $detalle->Item->Nombre }}
                                    @if ($detalle->Frecuencia )
                                        <br>
                                        <span>Frecuencia: {{$detalle->Frecuencia}}</span>
                                    @endif
                                </td>
                                <td class="text-center">{{ $detalle->Dosis->NumeroDosis }}</td>
                                <td>{{ $detalle->Via->Descripcion }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </td>
        </tr>
    @else
        <tr><td colspan="2" style="height: 15px;"></td></tr>
        {{-- detalles --}}
        <tr>
            <td colspan="2">
                <table class="table-details" border="1">
                    <thead>
                        <tr class="text-center">
                            <td>Medicamento o insumo - Concentración - Form.Farmac.</td>
                            <td width="50px">Cantidad</td>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($detalles as $detalle)
                            <tr>
                                <td>{{ $detalle->Item->Nombre }}</td>
                                <td class="text-center">{{ $detalle->CantidadPedida }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </td>
        </tr>

        <tr><td colspan="2" style="height: 15px;"></td></tr>
        {{-- diagnosticos --}}
        <tr>
            <td colspan="2">
                <table class="table-details" border="1">
                    <thead>
                        <tr class="text-center">
                            {{-- <td>Codigo</td> --}}
                            <th colspan="2">DIAGNOSTICOS</th>
                            <th>Tipo</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($diagnosticos as $recetaDiagnostico)
                            <tr>
                                <td width="40px">{{ $recetaDiagnostico->Diagnostico->Codigo }}</td>
                                <td>{{ $recetaDiagnostico->Diagnostico->Descripcion }}</td>
                                <td width="50px">{{ $recetaDiagnostico->SubClasificacionDx->Descripcion }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </td>
        </tr>
    @endif

    {{-- medico --}}
    <tr>
        <td colspan="2" style="height: 90px; vertical-align: bottom;" class="text-center">
            <span style="border-top: 1px solid">
                {{ $receta->Medico->Empleado->ApellidosNombres }}
            </span>
        </td>
    </tr>
</table>
