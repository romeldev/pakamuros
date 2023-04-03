@extends('enfermeria::layouts.master')

@section('content')
    <table width="100%" border="1">
        <thead>
            <tr>
                <th>Especialidad</th>
                <th>Medicos</th>
                <th>Programaciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($especialidades as $especialidad)
                <tr>
                    <td>{{ $especialidad->Nombre }}</td>
                    <td>{{ $especialidad->medicos->count() }}</td>
                    <td>{{ $especialidad->programaciones->count() }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
