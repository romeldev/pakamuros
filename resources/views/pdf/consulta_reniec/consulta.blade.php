@php
    $usuarioImprime     = getUserAuth()->ApellidosNombres ?? 'Desconocido';
    //dd($data);
@endphp
<html>
    {{-- <link rel="stylesheet" href="css/style_pdf_print.css"> --}}
    {!! cssInLine('css/style_pdf_print.css') !!}

<style>
    body{
        font-family: 'Roboto', sans-serif !important
    }
    strong {
      font-weight: bold;
    }
    .centrado {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh; /* Esto centra verticalmente en la ventana */
  }
  </style>
  <div class="centrado">
    <table style="margin: 10px 50px">
        <tbody>
            <tr>
                <td></td>
                <td style="width: 40%">
                </td>
            </tr>
            <tr>
                <td><strong>CUI:</strong> </td>
                <td>{{ $data['NroDocumento'] }} - {{ $data['DigitoVerificacion'] ?? ''}}</td>
                <td style="font-size: 10px"><strong>Foto del Ciudadano</strong></td>

            </tr>
            <tr>
                <td><strong>Apellido Paterno:</strong> </td>
                <td>{{ $data['ApellidoPaterno'] }}</td>
                <td rowspan="8">
                    <img src="data:image/jpeg;base64,{{ $data['Imagen'] ?? ''}}" width="13%">
                </td>
            </tr>
            <tr>
                <td><strong>Apellido Materno:</strong> </td>
                <td>{{ $data['ApellidoMaterno'] }}</td>
            </tr>
            <tr>
                <td><strong>Nombres:</strong> </td>
                <td>{{ $data['Nombres'] }}</td>
            </tr>
            <tr>
                <td><strong>Sexo:</strong> </td>
                <td>{{ isset($data['Sexo'] ) ? ($data['Sexo']== '1' ? 'MASCULINO' : 'FEMENINO') : '' }}</td>
            </tr>
            <tr>
                <td><strong>Fecha Nacimiento:</strong> </td>
                <td>{{ $data['FechaNacimiento'] ?? '' }}</td>
            </tr>
            <tr>
                <td><strong>Departamento de Nacimiento:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</strong> </td>
                <td>{{ $data['DepartamentoNac'] ?? '' }}</td>
            </tr>
            <tr>
                <td><strong>Provincia de Nacimiento:</strong> </td>
                <td>{{ $data['ProvinciaNac'] ?? '' }}</td>
            </tr>
            <tr>
                <td><strong>Dsitrito de Nacimiento:</strong> </td>
                <td colspan="2">{{ $data['DistritoNac'] ?? '' }}</td>
            </tr>
            @if (isset($data['EstadoCivil']) && ($data['EstadoCivil'] == '1' | $data['EstadoCivil']== '2'))
            <tr>
                <td><strong>Estado Civil:</strong> </td>
                <td colspan="2">{{ $data['EstadoCivil'] =='1' ? 'SOLTERO' : 'CASADO' }}</td>

            @endif

            <tr>
                <td><strong>Nombre del Padre:</strong> </td>
                <td colspan="2">{{ $data['NombrePadre'] ?? '' }}</td>
            </tr>
            </tr>
            <tr>
                <td><strong>Nombre de la Madre:</strong> </td>
                <td colspan="2">{{ $data['NombreMadre'] ?? '' }}</td>
            </tr>
            <tr>
                <td><strong>Fecha de Emisión:</strong> </td>
                <td colspan="2">{{ $data['FechaExpedicion'] ?? '' }}</td>
            </tr>
            <tr>
                <td><strong>Departamento de Domicilio:</strong> </td>
                <td colspan="2">{{ $data['DepartamentoDom'] ?? '' }}</td>
            </tr>
            <tr>
                 <td><strong>Provincia de Domicilio:</strong> </td>
                 <td colspan="2">{{ $data['ProvinciaDom'] ?? '' }}</td>
            </tr>
            <tr>
                <td><strong>Distrito de Domicilio:</strong> </td>
                <td colspan="2">{{ $data['DistritoDom'] ?? '' }}</td>
            </tr>
            <tr>
                <td><strong>Dirección:</strong> </td>
                <td colspan="2">{{ $data['DireccionDomicilio'] ?? '' }}  {{$data['Etapa'] ?? ''}}</td>
            </tr>
        </tbody>
    </table>
  </div>
  <div style="font-size: 12px; position: absolute; bottom: 80px; margin-left: 30px">
    <div style="padding-bottom: 5px"><strong>INFORMACIÓN DE CONSULTA:</strong></div>
    <div><strong>Usuario :</strong> {{ ucwords(mb_convert_case($usuarioImprime,MB_CASE_LOWER, "UTF-8")) }}</div>
    <div><strong>Fecha :</strong> {{ now()->format('d/m/Y') }}</div>
    <div><strong>Hora :</strong> {{ now()->format('h:i A') }}</div>
  </div>

</html>
