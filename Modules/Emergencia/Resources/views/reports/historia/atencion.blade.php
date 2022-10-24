<h4 class="text-center">HISTORIA CLINICA DE EMERGENCIA</h4>
    <table class="table table-condensed">
        <tr>
            <td class="td-label">N° Historia</td>
            <td>{{ $paciente->NroHistoriaClinica }}</td>
            <td class="td-label">N° Cuenta</td>
            <td>{{ $atencion->IdCuentaAtencion }}</td>
        </tr>
        <tr>
            <td class="td-label">Apellidos y Nombres</td>
            <td colspan="3">{{ $paciente->ApellidosNombres }}</td>
        </tr>
        <tr>
            <td class="td-label">Fecha Ingreso</td>
            <td>{{ $atencion->FechaIngreso->format('d/m/Y') }}</td>
            <td class="td-label">Edad</td>
            <td>{{ $atencion->Edad }} {{$atencion->tipoEdad->Descripcion }}</td>
        </tr>
        <tr>
            <td class="td-label">Hora Ingreso</td>
            <td>{{ $atencion->HoraIngreso }}</td>
            <td class="td-label">F.Nacimiento</td>
            <td>{{ $paciente->FechaNacimiento->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td class="td-label">Consultorio Medico</td>
            <td>{{ $atencion->servicioIngreso->Nombre }}</td>
            <td class="td-label">Sexo</td>
            <td>{{ $paciente->sexo->Descripcion }}</td>
        </tr>
        <tr>
            <td class="td-label">Medico</td>
            <td colspan="3">{{ $atencion->medicoIngreso->empleado->ApellidosNombres }}</td>
        </tr>
        <tr>
            <td class="td-label">Telefono</td>
            <td colspan="3">{{ $atencion->paciente->Telefono}}</td>
        </tr>
        <tr>
            <td class="td-label">Direccion</td>
            <td colspan="3">{{ $atencion->paciente->DireccionDomicilio }}</td>
        </tr>
        <tr>
            <td class="td-label">Departamento</td>
            <td>{{ $paciente->distritoDomicilio->provincia->departamento->Nombre }}</td>
            <td class="td-label">Provincia</td>
            <td>{{ $paciente->distritoDomicilio->provincia->Nombre }}</td>
        </tr>
        <tr>
            <td class="td-label">Distrito</td>
            <td>{{ $paciente->distritoDomicilio->Nombre }}</td>
            <td class="td-label">Centro Poblado</td>
            <td>{{ $paciente->centroPobladoDomicilio->Nombre }}</td>
        </tr>
        <tr>
            <td class="td-label">Acompaniante</td>
            <td colspan="3">{{ $atencion->datosAdicionales->NombreAcompaniante }}</td>
        </tr>
    </table>