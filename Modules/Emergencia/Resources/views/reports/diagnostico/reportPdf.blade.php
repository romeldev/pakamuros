@extends('layouts.pdf')

@section('content')
<style>
    /*body {
      font-family: Arial, sans-serif;
      margin: 20px;
    }*/

    h2 {
        font-size: 13px;
        margin-bottom: 0px;
        text-decoration: underline;
    }
        
    p {
      margin: 5px 0px;
    }

    strong {
      font-weight: bold;
    }

    .section {
      margin-bottom:0px;
    }
    .column-container {
      display: flex;
      flex-wrap: wrap;
    }

    .column {
      flex: 0 0 48%; /* Ajusta el ancho de las columnas */
      margin-right: 4%; /* Agrega espacio entre las columnas */
    }

    /*table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    th, td {
      border: 1px solid #ddd;
      padding: 8px;
      text-align: left;
    }

    th {
      background-color: #f2f2f2;
    }*/
  </style>
    <h3 class="text-center">
        <br>
        <strong>FICHA INGRESO EMERGENCIA</strong>
        <!--h1>{{$atencion->IdAtencion}}</h1-->
    </h3>
    <div class="section">
        <h2><strong>INFORMACIÓN PERSONAL<strong></h2>
        <div class="column-container">
          <div class="column">
            <p><strong>Historia Clínica:</strong> {{$atencion->paciente->NroHistoriaClinica}}</p>
            <p><strong>Tipo Numeración:</strong> {{$atencion->paciente->NroDocumento}}</p>
            <p><strong>Apellidos y Nombres:</strong> {{$atencion->paciente->ApellidoPaterno}} {{$atencion->paciente->ApellidoMaterno}} {{$atencion->paciente->PrimerNombre}} {{$atencion->paciente->SegundoNombre}}</p>
            <p><strong>Edad:</strong> {{$atencion->paciente->edadText}}</p>
            <p><strong>Tipo Edad:</strong> {{$atencion->paciente->edadDescripcion}}</p>
            <p><strong>Género:</strong> {{$atencion->paciente->sexo->Descripcion}}</p>
          </div>
          <div class="column">
            <p><strong>Departamento:</strong> {{$atencion->paciente->distritoDomicilio->provincia->departamento->Nombre}}</p>
            <p><strong>Provincia:</strong> {{$atencion->paciente->distritoDomicilio->provincia->Nombre}}</p>
            <p><strong>Distrito:</strong> {{$atencion->paciente->distritoDomicilio->Nombre}}</p>
            <p><strong>Centro Poblado:</strong> {{$atencion->paciente->centroPobladoProcedencia->Nombre}}</p>
          </div>
        </div>
      </div>
      @php
        use Carbon\Carbon;
        $FechaIngreso          = Carbon::parse($atencion->FechaIngreso)->format('Y-m-d');
        $HoraIngreso           = Carbon::parse($atencion->HoraIngreso)->format('H:i:s');
        $FechaEgreso           = Carbon::parse($atencion->FechaIngreso)->format('Y-m-d');
        $HoraEgreso            = Carbon::parse($atencion->HoraEgreso)->format('H:i:s');
      @endphp

    <div class="section">
        <h2><strong>DATOS DE INGRESO Y EGRESO<strong></h2>
        <div class="column-container">
            <div class="column">
                <p><strong>Tipo Seguro:</strong> {{$atencion->FuenteFinanciamiento->Descripcion}}</p>
                <p><strong>Fecha de Ingreso:</strong> {{$FechaIngreso}}</p>
                <p><strong>Hora Ingreso:</strong> {{$HoraIngreso}}</p>
                <p><strong>Especialidad de Ingreso:</strong> {{$atencion->servicioIngreso->especialidad->Nombre}}</p>
                <p><strong>Especialidad Código:</strong> {{$atencion->servicioIngreso->especialidad->IdEspecialidad}}</p>
                <p><strong>Género:</strong> {{$atencion->paciente->sexo->Descripcion}}</p>
            </div>
            <div class="column">
              <p><strong>Fecha de Egreso:</strong> {{$FechaEgreso}}</p>
              <p><strong>Hora de Egreso:</strong> {{$HoraEgreso}}</p>
              <p><strong>Especialidad de Egreso:</strong> {{$atencion->servicioEgreso->especialidad->Nombre}}</p>
              <p><strong>Especialidad Código:</strong> {{$atencion->servicioEgreso->especialidad->IdEspecialidad}}</p>
              <p><strong>Condición de Alta:</strong> {{$atencion->condicionAlta->Descripcion}}</p>
              <p><strong>Tipo de Alta:</strong> {{$atencion->tipoAlta->Descripcion}}</p>
            </div>
          </div>
    </div>
    @php
      /*$total = 0.0; 
        foreach ($atencion->ordenServicioConsumo as $ordenServicio) {
          foreach ($ordenServicio->facturacionServicioDespachos as $servicioDespacho) {
            $total += floatval($servicioDespacho->Total);
          }
        }*/
    @endphp
    <div class="section">
        <h2><strong>DESCRIPCIÓN<strong></h2>
        <div class="column-container">
            <div class="column">
                <p><strong>Cuenta Atención:</strong> {{$atencion->IdCuentaAtencion}}</p>
                <p><strong>Consumo en el Servicio:</strong> {{$atencion->consumoServicio}}</p>
                <p><strong>Usuario Digitación:</strong> {{$atencion->cuenta->usuarioCrea->Usuario}} </p>
                <p><strong>Fecha Digitación:</strong> {{Carbon::parse($atencion->cuenta->FechaCreacion)->format('Y-m-d H:i:s')}}</p>
                <p><strong>Gravedad:</strong> {{$atencion->gravedad->Descripcion}}</p>
                <p><strong>Emergencia N°:</strong> </p>
            </div>
          </div>
    </div>

  <!--div class="section">
    <h2>Resultados de Análisis Clínicos</h2>
    <table>
      <thead>
        <tr>
          <th>Prueba</th>
          <th>Resultado</th>
          <th>Rango Normal</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Hemoglobina A1c</td>
          <td>6.2%</td>
          <td>4.0% - 6.0%</td>
        </tr>
        <tr>
          <td>Colesterol Total</td>
          <td>180 mg/dL</td>
          <td>125 mg/dL - 200 mg/dL</td>
        </tr>
      </tbody>
    </table>
  </div-->

</body>
</html>

@endsection
