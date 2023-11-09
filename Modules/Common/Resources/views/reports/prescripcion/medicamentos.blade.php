<h3 class="text-center">RECETA ÚNICA ESTANDARIZADA</h3>

{{-- Info --}}
<div class="container-info">
    <div class="d-info">
        <b>Paciente:</b> {{$paciente->ApellidosNombres}} <br>
        <b>F.Nacimiento:</b> {{ $paciente->FechaNacimiento? $receta->Paciente->FechaNacimiento->format('d/m/Y') : '' }}<br>
        <b>{{$paciente->DocIdentidad->Descripcion}}:</b> {{ $paciente->NroDocumento }} <br>
        <b>Historia:</b> {{$paciente->NroHistoriaClinica }} <br>
        <b>Cuenta:</b> {{$atencion->IdCuenta }}
    </div>
    <div class="d-info">
        <b>Financiamiento:</b> {{ $atencion->FuenteFinanciamiento->Descripcion }} <br>
        <b>Atencion:</b> {{ $atencion->TipoServicio->Descripcion }} <br>
        <b>Consultorio:</b> {{ $servicio->Nombre }} <br>
        <b>Código del SIS:</b> {{$codigoAsegurado}} <br>
        <b>N° FUA Atención:</b>
    </div>
</div>

{{-- Items --}}
<table border="1" width="100%" style="">
    <thead>
        <tr>
            <th>N°</th>
            <th>DX</th>
            <th>CÓDIGO</th>
            <th>DESCRIPCIÓN</th>
            <th>CONCENTRACIÓN</th>
            <th>FF</th>
            <th>CANT</th>
        </tr>
    </thead>
    <tbody>

        @php
            
            $num = 1;
        @endphp
        @foreach ($receta->Detalles as $key => $detalle)

            @for ($i = 0; $i < 30; $i++)
                <tr class="text-center">
                    <td>{{ $num }}</td>
                    <td>{{$detalle->Diagnostico->Codigo }}</td>
                    <td>{{ $detalle->Item->Codigo }}</td>
                    <td class="text-left">{{ $detalle->Item->Denominacion }}</td>
                    <td>{{ $detalle->Item->Concentracion }}</td>
                    <td>{{ $detalle->Item->FormaFarmaceutica }}</td>
                    <td>{{ $detalle->CantidadPedida }}</td>
                </tr>

                @php
                    $num++;
                @endphp
            @endfor
        @endforeach
    </tbody>
</table>

{{-- diagnosticos --}}
<ul class="ul-diagnosticos">
    <span class="text-bold">DIAGNÓSTICOS</span>
    @foreach ($diagnosticos as $key => $dx)
        <li>{{ $dx->Codigo }}: {{$dx->Descripcion}}</li>
    @endforeach
</ul>

{{-- Acompañante --}}
<div class="container-acompaniante">
    <span>Datos del Acompañante o Persona de Salud</span>
    <span class="line" style="padding-top: 40px"></span>
</div>

<br>

{{-- Firmas --}}
<div class="container-firmas">
    <div class="d-firma">
        <span class="line"></span>
        {{ $receta->Medico->Empleado->ApellidosNombres }}
        <br>
        N° Colegiatura: {{ $receta->Medico->Colegiatura }}
    </div>
    <div class="d-firma">
        <span class="line"></span>
        Responsable De Farmacia
    </div>
    <div class="d-firma">
        <span class="line"></span>
        Firma de Padre o Apoderado
    </div>
</div>

<style>
    table {
        border-collapse: collapse;
        width: 100%;
    }

    th, td {
        border: 1px solid black;
        padding: 4px;
        text-align: left;
        page-break-inside: avoid;
    }

    thead {
        display: table-header-group;
    }
    
    .container-acompaniante {
        display: block;
    }

    .container-firmas {
        display: flex;
        justify-content: space-between;
        margin-top: 60px;
        gap: 40px;
    }

    .d-firma {
        flex: 1; /* Cada div ocupará la misma proporción */
        text-align: center; /* Centra el contenido horizontalmente */
    }

    .container-info {
        display: flex;
        justify-content: space-between;
        gap: 40px;
        margin-bottom: 20px; 
    }

    .d-info {
        flex: 1;
    }
</style>