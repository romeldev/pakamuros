<html>

<body>

    {{-- Cabecera del reporte --}}
    <table width="100%">
        <tr>
            <td colspan="4" class="title text-center"> <strong>FORMATO DE SELECCÓN DEL POSTULANTE </strong></td>
        </tr>
        <tr>
            <td colspan="4">PACIENTE: {{ $solicitud->paciente->FullName }}</td>
        </tr>
        <tr>
            <td rowspan="3" width="10%">
                FECHA: <br>
                (aa/mm/dd)
            </td>
            <td rowspan="3" width="15%" class="border-box text-center">
                <strong>{{ $solicitud->fechaSolicitud }}</strong>
            </td>
            <td width="30%" class="pl-2">
                N° POSTULANTE:
            </td>
            <td>
                {{ $solicitud->codigoPostulante }}
            </td>
            <td rowspan="2">
                HEMATOCRITO:
            </td>
        </tr>
        <tr>
            <td width="30%" class="pl-2">
                CÓDIGO DONANTE:
            </td>
            <td>
                {{ $solicitud->codigoPostulante }}
            </td>
        </tr>
        <tr>
            <td width="30%" class="pl-2">
                D.N.I/PASAPORTE/CARNET DE EXTRANJERIA:
            </td>
            <td>
                {{ $solicitud->postulante->paciente->NroDocumento }}
            </td>
            <td rowspan="2">
                G.S Y R.H FENOTIPO
            </td>
        </tr>
        <tr>
            <td class="pt-2" width="10%">
                TIPO DONANTE:
            </td>
            <td class="pt-2">
                <strong>{{ strtoupper($solicitud->tipoDonante->nombre) }}</strong>
            </td>
        </tr>
    </table>

    {{-- Tabla del reporte --}}
    <table width="100%" class="mt-2">

        {{-- Tabla del reporte de consumo: Cabecera --}}
        <thead>
        </thead>

        {{-- Tabla del reporte de consumo: Cuerpo --}}
        <tbody>
        </tbody>
    </table>

</body>

</html>

<style>
    td {
        font-size: 9px;
        /*padding-left: 0.5rem !important;*/
    }

</style>
