<html>

<body>
    @php
        $logoHospital = logoHospital('base64');
    @endphp
    <header>
        <table width="100%">            
            <tr>
                
                <td width="15%" rowspan="3" class="border-bottom">
                    <img src="{{ asset(isset($logoHospital) ? $logoHospital : 'img/logo/escudo.png') }}" alt=""
                        style="width: 125px; height: 60px;">
                </td>
                <td width="70%" class="text-center border-bottom">
                    <strong>GOBIERNO REGIONAL DE CAJAMARCA </strong> <br>
                    <strong>DIRECCIÓN REGIONAL DE SALUD</strong> <br>
                    <strong>HOSPITAL GENERAL DE JAÉN</strong> <br>
                    <strong>{{ isset($departamento) ? $departamento : '' }}</strong> <br>
                    <strong>{{ isset($servicio) ? $servicio : '' }}</strong>
                </td>
                <td width="15%" class="border-bottom mr-0">
                    <img src="{{ asset(isset($img_2) ? $img_2 : 'img/logo/grc.png') }}" alt=""
                        style="width: 80px; height: 60px;">
                </td>
            </tr>
        </table>
    </header>

</body>
