@php
    $usuarioImprime     = getUserAuth()->ApellidosNombres ?? 'Desconocido';
    $logoHospital       = logoHospital('base64');
    $datosGenerales     = \Modules\Common\Models\Parametro::where('Tipo', 'DATOS_GENERALES')->get();
    $getValue = function($codigo) use($datosGenerales) {
        return $datosGenerales->firstWhere('Codigo', $codigo)->ValorTexto ?? '';
    };
@endphp
<html>
    <link rel="stylesheet" href="css/style_pdf_print.css">
    
<style>
    body{
       /*font-family: Arial, sans-serif !important;*/
        font-family: 'Roboto', sans-serif !important;*/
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
  <header>
    <table width="100%">
        <tr>
            <td width="15%" rowspan="3" class="border-bottom">
                @if ($logoHospital)
                    <img src="{{ $logoHospital }}" alt="Logo" style="width: 80px; height: 60px;">
                @endif
                <!--img src="img/logo/hospi.png" alt=""
                    style="width: 150px; height: 60px;"-->
            </td>
            <td width="70%" class="text-center border-bottom">
                <strong>{{ $getValue('NOMBRE') }}</strong> <br>
                <strong>SERVICIO DE INTEROPERABILIDAD CON RENIEC</strong> <br>
                <strong>CONSULTA EN LÍNEA - PAKAMUROS SOFT</strong> <br>
            </td>
            <td width="15%" class="border-bottom mr-0">
                <img src="img/logo/grc.png" alt=""
                    style="width: 80px; height: 60px;">
            </td>
        </tr>
    </table>
</header>
  <br>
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
                <td>{{ $data['numero_dni'] }} - {{ $data['digito_verificacion']}}</td>
                <td style="font-size: 10px"><strong>Foto del Ciudadano</strong></td>
                
            </tr>
            <tr>
                <td><strong>Apellido Paterno:</strong> </td>
                <td>{{ $data['apellido_paterno'] }}</td>
                <td rowspan="8">
                    <img src="data:image/jpeg;base64,{{ $data['imagen']}}" width="13%">
                </td>
            </tr>
            <tr>
                <td><strong>Apellido Materno:</strong> </td>
                <td>{{ $data['apellido_materno'] }}</td>
            </tr>
            <tr>
                <td><strong>Nombres:</strong> </td>
                <td>{{ $data['nombres'] }}</td>
            </tr>
            <tr>
                <td><strong>Sexo:</strong> </td>
                <td>{{ $data['sexo'] == '1' ? 'MASCULINO' : 'FEMENINO' }}</td>
            </tr>
            <tr>
                <td><strong>Fecha Nacimiento:</strong> </td>
                <td>{{ $data['fecha_naci'] }}</td>
            </tr>
            <tr>
                <td><strong>Departamento de Nacimiento:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</strong> </td>
                <td>{{ $data['depa_naci'] }}</td>
            </tr>
            <tr>
                <td><strong>Provincia de Nacimiento:</strong> </td>
                <td>{{ $data['prov_naci'] }}</td>
            </tr>
            <tr>
                <td><strong>Dsitrito de Nacimiento:</strong> </td>
                <td colspan="2">{{ $data['dist_naci'] }}</td>
            </tr>
            @if ($data['estado_civil'] == '1' | $data['estado_civil']== '2')
            <tr>
                <td><strong>Estado Civil:</strong> </td>
                <td colspan="2">{{ $data['estado_civil'] =='1' ? 'SOLTERO' : 'CASADO' }}</td>
                
            @endif
            
            <tr>
                <td><strong>Nombre del Padre:</strong> </td>
                <td colspan="2">{{ $data['nombre_padre'] }}</td>
            </tr>
            </tr>
            <tr>
                <td><strong>Nombre de la Madre:</strong> </td>
                <td colspan="2">{{ $data['nombre_madre'] }}</td>
            </tr>
            <tr>
                <td><strong>Fecha de Emisión:</strong> </td>
                <td colspan="2">{{ $data['fecha_expedicion'] }}</td>
            </tr>
            <tr>
                <td><strong>Departamento de Domicilio:</strong> </td>
                <td colspan="2">{{ $data['depa_domi'] }}</td>
            </tr>
            <tr>
                 <td><strong>Provincia de Domicilio:</strong> </td>
                 <td colspan="2">{{ $data['prov_domi'] }}</td>
            </tr>
            <tr>
                <td><strong>Distrito de Domicilio:</strong> </td>
                <td colspan="2">{{ $data['dist_domi'] }}</td>
            </tr>
            <tr>
                <td><strong>Dirección:</strong> </td>
                <td colspan="2">{{ $data['direccion'] }} {{$data['numero_direccion']}} {{$data['etapa']}}</td>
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