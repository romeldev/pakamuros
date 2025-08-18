<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Reporte Exámenes Laboratorio</title>
</head>
<body>
    <table border="1" width="100%">
        <thead>
            <tr>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 6px; white-space: normal; word-wrap: break-word;">N°</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 12px; white-space: normal; word-wrap: break-word;">ID Examen</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 10px; white-space: normal; word-wrap: break-word;">CPMS</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 15px; white-space: normal; word-wrap: break-word;">Fecha Examen</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 25px; white-space: normal; word-wrap: break-word;">Examen</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 12px; white-space: normal; word-wrap: break-word;">N° Orden Laboratorio</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 12px; white-space: normal; word-wrap: break-word;">Estado Receta</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 12px; white-space: normal; word-wrap: break-word;">Punto Carga</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 12px; white-space: normal; word-wrap: break-word;">Catálogo</td>

                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 12px; white-space: normal; word-wrap: break-word;">N° Cuenta</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 12px; white-space: normal; word-wrap: break-word;">N° Historia</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 35px; white-space: normal; word-wrap: break-word;">Paciente</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 12px; white-space: normal; word-wrap: break-word;">Sexo</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 10px; white-space: normal; word-wrap: break-word;">Edad</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 35px; white-space: normal; word-wrap: break-word;">Médico Tratante</td>
                <td style="border: 1px solid #000000; text-align: center; height: 20px; width: 20px; white-space: normal; word-wrap: break-word;">Área</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 20px; white-space: normal; word-wrap: break-word;">Consultorio</td>
                <td style="border: 1px solid #000000; text-align: center; height: 30px; width: 20px; white-space: normal; word-wrap: break-word;">Tipo Servicio</td>
            </tr>
        </thead>
        <tbody>
            @foreach ($examenes as $key => $examen)

                @php
                    $orden = $examen->orden;
                    $historia = $examen->orden->paciente->NroDocumento ?? null;
                    $idPunto = optional($examen->orden->receta)->IdPuntoCarga;
                @endphp

                <tr>
                    <td style="border: 1px solid #000000; text-align: center; hite-space: normal; word-wrap: break-word;">{{ $key +1 }}</td>
                    <td style="border: 1px solid #000000; text-align: center; white-space: normal; word-wrap: break-word;">{{ $examen->IdExamen }}</td>
                    <td style="border: 1px solid #000000; text-align: center; white-space: normal; word-wrap: break-word;">{{ $examen->plantilla->codigo ?? null }}</td>
                    <td style="border: 1px solid #000000; text-align: center; white-space: normal; word-wrap: break-word;">{{ $examen->FechaCreacion }}</td>
                    <td style="border: 1px solid #000000; text-align: left; white-space: normal; word-wrap: break-word;">{{ $examen->Descripcion }}</td>
                    <td style="border: 1px solid #000000; text-align: center; white-space: normal; word-wrap: break-word;">{{ $examen->orden->IdOrdenLaboratorio }}</td>
                    <td style="border: 1px solid #000000; text-align: center; white-space: normal; word-wrap: break-word;">{{ $examen->orden->receta->estado->Estado ?? null }}</td>
                    <td style="border: 1px solid #000000; text-align: center; white-space: normal; word-wrap: break-word;">{{ $examen->orden->receta->puntoCarga->Descripcion ?? null }}</td>
                    <td style="border: 1px solid #000000; text-align: center; white-space: normal; word-wrap: break-word;">{{ $idPunto === null ? null : ($idPunto == 5 ? 'Bienes e Insumos' : 'Servicios') }}</td>
                    <td style="border: 1px solid #000000; text-align: center; white-space: normal; word-wrap: break-word;">{{ $examen->orden->id_atencion ?? null }}</td>

                    <td style="border: 1px solid #000000; text-align: center; white-space: normal; word-wrap: break-word;">{{ $examen->orden->paciente->NroDocumento ?? null }}</td>
                    <td style="border: 1px solid #000000; text-align: left; white-space: normal; word-wrap: break-word;">{{ $examen->orden->paciente->apellidos_nombres ?? null }}</td>
                    <td style="border: 1px solid #000000; text-align: center; white-space: normal; word-wrap: break-word;">{{ $examen->orden->paciente->TipoSexo->Descripcion ?? null }}</td>
                    <td style="border: 1px solid #000000; text-align: center; white-space: normal; word-wrap: break-word;">{{ $examen->orden->Edad ?? null }}</td>
                    <td style="border: 1px solid #000000; text-align: left; white-space: normal; word-wrap: break-word;">{{ $examen->orden->medico->empleado->apellidos_nombres ?? null }}</td>
                    <td style="border: 1px solid #000000; text-align: center; white-space: normal; word-wrap: break-word;">{{ $examen->area->Nombre ?? null }}</td>
                    <td style="border: 1px solid #000000; text-align: center; white-space: normal; word-wrap: break-word;">{{ $examen->orden->servicio->Nombre ?? null }}</td>
                    <td style="border: 1px solid #000000; text-align: center; white-space: normal; word-wrap: break-word;">{{ $examen->orden->servicio->tipoServicio->Descripcion ?? null }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
