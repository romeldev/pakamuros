@extends('layouts.ticket.ticket')
@php
    $atencion = $receta->Atencion;
    $paciente = $atencion->Paciente;
    $diagnosticos = $receta->Diagnosticos;
    $formatCant = function($cant) {
        //formatear a dos digitos, llenar de ceros a la izquierda si es necesario
        return str_pad($cant, 2, '0', STR_PAD_LEFT);
    };

@endphp
@section('documento','SOLICITUD MÉDICA')
@section('puntoCarga',strtoupper($receta->PuntoCarga->Descripcion))
@section('cupo',$receta->idReceta)

@section('fecha',$receta->FechaReceta ? $receta->FechaReceta->format('d/m/Y'): null)
@section('hora',$receta->FechaReceta ? $receta->FechaReceta->format('h:i A'): null)
@section('consultorio', ucwords(strtolower($atencion->ServicioIngreso->Nombre)))
@section('medico', ucwords(strtolower($atencion->MedicoIngreso->Empleado->ApellidosNombres)))
@section('paciente',ucwords(strtolower($atencion->Paciente->ApellidosNombres)))
@section('edad', $atencion->EdadText)
@section('historia',$atencion->Paciente->NumeroHistoria)
@section('cuenta',$atencion->IdCuenta)
@section('archivo',$atencion->Paciente->NumeroArchivo)
@section('financiamiento',$atencion->TipoFinanciamiento->Descripcion)
@section('otros')
    <div>
        <b>Diagnosticos:</b> <br>
        <div style="margin-left: 10px;">
            @foreach ($diagnosticos as $diagnostico)
                {{ $diagnostico->Codigo.' - '.$diagnostico->Descripcion }} <br>
            @endforeach
        </div>
    </div>
    <hr class="line">
    <div>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>CPMS</th>
                    <th>DESCRIPCIÓN</th>
                    <th>CANT</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($receta->Detalles as $detalle)
                    <tr>
                        <td>{{ $detalle->Item->Codigo }}</td>
                        <td>{{ $detalle->Item->Nombre }}</td>
                        <td class="text-right">{{ $formatCant($detalle->CantidadPedida) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
@section('creadoPor',$atencion->cuenta->UsuarioCrea->Nombres.' '.$atencion->cuenta->UsuarioCrea->ApellidoPaterno)
@section('fechaCrea',$atencion->cuenta->FechaCreacion->format('d/m/Y h:i A'))
@section('mensaje','Conserve su TIKET-CENTRAL')
