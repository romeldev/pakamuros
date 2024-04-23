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
@section('consultorio', ucwords(mb_convert_case($atencion->ServicioIngreso->Nombre, MB_CASE_LOWER, "UTF-8")))
@section('medico', ucwords(mb_convert_case($atencion->MedicoIngreso->Empleado->ApellidosNombres, MB_CASE_LOWER, "UTF-8")))
@section('paciente',ucwords(mb_convert_case($atencion->Paciente->ApellidosNombres, MB_CASE_LOWER, "UTF-8")))
@section('edad', $atencion->EdadText)
@section('historia',$atencion->Paciente->NumeroHistoria)
@section('cuenta',$atencion->IdCuenta)
@section('archivo',$atencion->Paciente->NumeroArchivo)
@section('financiamiento',$atencion->TipoFinanciamiento->Descripcion)
@section('bottom')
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
                    <th>DX</th>
                </tr>
            </thead>
<<<<<<< HEAD
            <tbody style="font-size: 15px">
                @foreach ($receta->Detalles as $detalle)
                    <tr>
                        <td class="text-center">{{ $detalle->Item->Codigo }}</td>
                        <td class="text-center">{{ $detalle->Item->Nombre }}</td>
                        <td class="text-center">{{ $formatCant($detalle->CantidadPedida) }}</td>
                        <td class="text-right">{{$diagnostico->Codigo}}</td>
                    </tr>
                @endforeach
=======
            <tbody>
                @foreach ($receta->Detalles as $detalle)                                       
                    <tr>                   
                        <td style="font-size: 14px">{{ $detalle->Item->Codigo }}</td>
                        <td style="font-size: 14px">                            
                            {{ (strlen($detalle->Item->Nombre)>100)? substr($detalle->Item->Nombre,0,100).'...' : $detalle->Item->Nombre }}<br>
                            {{ !empty($detalle->observaciones) ?  'OBS: '.$detalle->observaciones : ''}}
                        </td>
                        <td style="font-size: 14px" class="text-center">{{ $formatCant($detalle->CantidadPedida) }}</td>                       
                        <td style="font-size: 14px">{{$detalle->Diagnostico->Codigo}}</td>
                    </tr>            
                    @endforeach
>>>>>>> 166601c04e836796aed317076fc8fb0173014678
            </tbody>
        </table>
    </div>
@endsection

@section('mensaje','Conserve su TIKET-CENTRAL')
