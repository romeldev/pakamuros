<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>REPORTE DE ENFERMERIA</title>
    {!! cssInline('/css/anestesiologo.css') !!}
</head>
<body>
    <h2 style="padding: 5px; text-align: center;">HOJA DE CHECKLIST DE HISTORIA CLÍNICA</h2>
      <table style="font-size: .7rem">
        <thead>
            <tr>
                <td class="bn" width="15px"></td>
                <td class="bn" width="32px"></td>
                <td class="bn" width="90px"></td>
                <td class="bn"></td>
                <td class="bn"></td>
                <td class="bn"></td>
                <td class="bn"></td>
                <td class="bn" width="40px"></td>
                <td class="bn" width="70px"></td>
                <td class="bn"></td>
                <td class="bn"></td>
                <td class="bn"></td>
                <td class="bn"></td>
            </tr>
        </thead>
        <!-- PACIENTE -->
        <tr style="background-color: #f0f0f0;">
            <td class="cell" colspan="6" style="padding: 5px; text-align: center;"><strong>NOMBRES COMPLETOS</strong></strong></td>
            <td class="cell" colspan="3" style="padding: 5px; text-align: center;"><strong>EDAD</strong></td>
            <td class="cell" colspan="3" style="padding: 5px; text-align: center;"><strong>SEXO</strong></td>
            <td class="cell" colspan="4" style="padding: 5px; text-align: center;"><strong>HC</strong></td>
            <td class="cell" colspan="14" style="padding: 5px; text-align: center;"><strong>SERVICIO</strong></td>
        </tr>
        <tr>
            <td class="cell" colspan="6">{{ $atencion->PacienteCompleto->NombreCompleto }}</td>
            <td class="cell" colspan="3">{{ $atencion->EdadText }}</td>
            <td class="cell" colspan="3">{{ $atencion->PacienteCompleto->Sexo->Descripcion }}</td>
            <td class="cell" colspan="4">{{ $atencion->PacienteCompleto->NumeroHistoria }}</td>
            <td class="cell" colspan="14"></td>
        </tr>
        {{-- <tr style="background-color: #f0f0f0;">
            <td class="cell" colspan="12" style="padding: 5px; text-align: center;"><strong>SERVICIO</strong></td>
            <td class="cell" colspan="12" style="padding: 5px; text-align: center;"><strong>TIPO DE SEGURO</strong></td>
            <td class="cell" colspan="6" style="padding: 5px; text-align: center;"><strong>N° DE SEGURO</strong></td>
        </tr>
        <tr>
            <td class="cell" colspan="12"></td>
            <td class="cell" colspan="12">{{ $atencion->FuenteFinanciamiento }}</td>
            <td class="cell" colspan="6"></td>
        </tr> --}}
    </table>
    {{-- items sin sección --}}
    @if (count($itemsSinSeccion))
        <table style="font-size: .7rem; width: 100%; border-collapse: collapse; margin-top: 15px;" border="1">
            <tr style="background-color: #f0f0f0;">
                <td class="cell" style="padding: 5px; text-align: center;" width="30">N°</td>
                <td class="cell" style="padding: 5px; text-align: center;">ITEMS</td>
                <td class="cell" style="padding: 5px; text-align: center;" width="30">SI</td>
                <td class="cell" style="padding: 5px; text-align: center;" width="30">NO</td>
                <td class="cell" style="padding: 5px; text-align: center;">OBSERVACIONES</td>
            </tr>
            @foreach ($itemsSinSeccion as $index => $item)
                <tr>
                    <td class="cell" style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ $item['Nombre'] ?? '' }}</td>
                    <td class="cell" style="text-align: center;">{{ ($item['Respuesta'] ?? '') == 'SI' ? 'X' : '' }}</td>
                    <td class="cell" style="text-align: center;">{{ ($item['Respuesta'] ?? '') == 'NO' ? 'X' : '' }}</td>
                    <td>{{ $item['Observacion'] ?? '' }}</td>
                </tr>
            @endforeach
        </table>
    @endif
    {{-- items con sección --}}
@foreach ($itemsConSeccion as $grupo)
    <table style="font-size: .7rem; width: 100%; border-collapse: collapse; margin-top: 15px;" border="1">
        <thead>
                <!-- Fila de la sección como título -->
            <tr style="background-color: #dcdcdc;">
                <td colspan="5" style="padding: 8px; font-weight: bold;">{{ $grupo['seccion'] }}</td>
            </tr>
            <tr style="background-color: #f0f0f0;">
                <td class="cell" style="padding: 5px; text-align: center;" width="30">N°</td>
                <td class="cell" style="padding: 5px; text-align: center;">ITEMS</td>
                <td class="cell" style="padding: 5px; text-align: center;" width="30">SI</td>
                <td class="cell" style="padding: 5px; text-align: center;" width="30">NO</td>
                <td class="cell" style="padding: 5px; text-align: center;">OBSERVACIONES</td>
            </tr>
        </thead>
        <tbody>
            @foreach ($grupo['items'] as $index => $item)
                <tr>
                    <td class="cell" style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ $item['Nombre'] ?? '' }}</td>
                    <td class="cell" style="text-align: center;">
                        {{ ($item['Respuesta'] ?? '') == 'SI' ? 'X' : '' }}</td>
                    <td class="cell" style="text-align: center;">
                        {{ ($item['Respuesta'] ?? '') == 'NO' ? 'X' : '' }}</td>
                    <td>{{ $item['Observacion'] ?? '' }}</td>
                </tr>
                @foreach ($item['Subitems'] as $sub)
                    <tr>
                        <td class="cell" style="text-align: center;">-</td>
                        <td>{{ $sub['Nombre'] ?? '' }}</td>
                        <td class="cell" style="text-align: center;">
                            {{ ($sub['Respuesta'] ?? '') == 'SI' ? 'X' : '' }}
                        </td>
                        <td class="cell" style="text-align: center;">
                            {{ ($sub['Respuesta'] ?? '') == 'NO' ? 'X' : '' }}
                        </td>
                        <td>{{ $sub['Observacion'] ?? '' }}</td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>
@endforeach
<table style="border: none; border-collapse: collapse; width: 100%; margin-top:10px">
    <tr>
        <td colspan="4" style="text-align: center; vertical-align: bottom; height: 70px; border: none;">
            <div style="border-top: 2px solid black; width: 50%; margin: 0 auto;"></div>
            <span style="display: block; margin-top: 5px; font-weight: bold;">FIRMA DEL INSTRUMENTISTA</span>
        </td>
        <td colspan="4" style="text-align: center; vertical-align: bottom; height: 70px; border: none;">
            <div style="border-top: 2px solid black; width: 50%; margin: 0 auto;"></div>
            <span style="display: block; margin-top: 5px; font-weight: bold;">FIRMA DE CIRCULANTE</span>
        </td>
        {{-- <td colspan="4" style="text-align: center; vertical-align: bottom; height: 70px; border: none;">
            <div style="border-top: 2px solid black; width: 50%; margin: 0 auto;"></div>
            <span style="display: block; margin-top: 5px; font-weight: bold;">FIRMA DEL RESPONSABLE</span>
        </td>
        <td colspan="4" style="text-align: center; vertical-align: bottom; height: 70px; border: none;">
            <div style="border-top: 2px solid black; width: 50%; margin: 0 auto;"></div>
            <span style="display: block; margin-top: 5px; font-weight: bold;">FIRMA DEL RESPONSABLE</span>
        </td>  --}}
    </tr>
</table>
</body>
</html>
