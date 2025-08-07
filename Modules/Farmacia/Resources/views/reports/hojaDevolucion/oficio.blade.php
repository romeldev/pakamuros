@php
    $motivos = $motivos->implode('text', ', ');
@endphp
@extends('farmacia::layouts.oficio.body')
@section('body')
    <h3 class="text-center">SISTEMA DE DISPENSACIÓN DE MEDICAMENTOS EN DOSIS UNITARIA</h3>
    <table width="100%">
        <tr>
            <td width="17%" class="text-center border-top border-bottom border-left"></td>
            <td class="text-center border-top border-bottom">
                <h3>HOJA DE DEVOLUCÓN</h3>
                DE MEDICAMENTOS, DISPOSITIVOS MÉDICOS Y PRODUCTOS SANITARIOS
            </td>
            <td width="17%" class="text-center border-top border-bottom border-right">
                <strong class="fz-20">
                    N°{{ str_pad($devolucion->IdDevolucion, 7, '0', STR_PAD_LEFT) }}
                </strong>
            </td>
        </tr>
    </table>
    <table width="100%">
        <tr>
            <td width="37%" class="fz-10">
                <strong>ORIGEN: </strong>
                {{ $devolucion->Origen->descripcion }}
            </td>
            <td width="40%" class="fz-10">
                <strong>DESTINO: </strong>
                {{ $devolucion->Destino->descripcion }}
            </td>
            <td width="23%" class="fz-10">
                <strong>FECHA: </strong>
                {{ $devolucion->FechaDevolucion->format('Y-m-d H:i:s') }}
            </td>
        </tr>
        <tr>
            <td colspan="3" class="fz-10">
                <strong>PACIENTE: </strong>
                {{ $devolucion->Paciente->ApellidosNombres }}
            </td>
        </tr>
        <tr>
            <td class="fz-10">
                <strong>N°DOC: </strong>
                {{ $devolucion->Paciente->NroDocumento }}
            </td>
            <td class="fz-10">
                <strong>N°ARCHIVO: </strong>
                {{ $devolucion->Paciente->NroHistoriaClinica }}
            </td>
            <td class="fz-10">
                <strong>N°CAMA: </strong>
                {{ $devolucion->NroCama ?? '---' }}
            </td>
        </tr>
        <tr>
            <td colspan="3" class="border-top">
                <span class="font-size-8">
                    <strong>LEYENDA: </strong> PARA ESCRIBIR EL MOTIVO DE LA DEVOLUCION DEL PRODUCTO FARMACEUTICO,
                    DISPOSITIVO MEDICO O PRODUCTO SANITARIO.
                </span><br>
                <span class="font-size-8">
                    {{ $motivos }}
                </span><br>
                <span class="font-size-8">
                    *F.F = Forma Farmaceutica, *RAM = Reacciones Adversas a Medicamentos, *D.M = Dispositivo Medico,
                </span>
            </td>
        </tr>
    </table>
    <table width="100%" style="page-break-inside: avoid!important;" class="no-collapse with-bg mt-2">
        <tr>
            <th class="fz-10 text-center" width="10%">CODIGO SISMED</th>
            <th class="fz-10 text-left">PRODUCTO</th>
            <th class="fz-10 text-center" width="10%">*F.F.</th>
            <th class="fz-10 text-center" width="10%">CANT</th>
            <th class="fz-10 text-center" width="10%">F.VENC.</th>
            <th class="fz-10 text-center" width="10%">LOTE</th>
            <th class="fz-10 text-center" width="10%">MOTIVO DEVOLUCIÓN</th>
        </tr>
        @foreach ($devolucion->Detalles as $detalle)
            <tr>
                <td class="fz-10 text-center">{{ $detalle->Producto->Codigo }}</td>
                <td class="fz-10 text-left">{{ $detalle->Producto->Nombre }}</td>
                <td class="fz-10 align-top text-center">
                    {{ substr($detalle->Producto->FormaFarmaceutica, 0, 3) }}
                </td>
                <td class="fz-10 align-top text-center">{{ $detalle->Cantidad }}</td>
                <td class="fz-10 align-top text-center">{{ $detalle->FechaVencimiento->format('Y-m-d') }}</td>
                <td class="fz-10 align-top text-center">{{ $detalle->Lote }}</td>
                <td class="fz-10 align-top text-center">{{ $detalle->MotivoDevolucion->Abreviatura }}</td>
            </tr>
        @endforeach
    </table>
    <table width="100%" style="margin-top: 80px;">
        <tr>
            <td class="fz-8 text-center border-top" width="30%">
                SELLO Y FIRMA
            </td>
            <td width="40%"></td>
            <td class="fz-8 text-center border-top" width="30%">
                SELLO Y FIRMA
            </td>
        </tr>
        <tr>
            <td class="fz-8">
                NOMBRES Y APELLIDOS:<br>
                DNI:
            </td>
            <td></td>
            <td class="fz-8">
                NOMBRES Y APELLIDOS:<br>
                DNI:
            </td>
        </tr>
    </table>
@endsection
<style>
    .fz-8 {
        font-size: 8px;
    }

    .fz-9 {
        font-size: 9px;
    }

    .fz-10 {
        font-size: 10px;
    }
    .fz-15 {
        font-size: 15px;
    }
    .fz-20 {
        font-size: 20px;
    }
</style>
