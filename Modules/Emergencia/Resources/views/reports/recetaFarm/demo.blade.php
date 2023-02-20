@extends('emergencia::layouts.report')

@section('content')
    {{-- @php
        $atencion = $receta->atencion;
        $paciente = $atencion->paciente;
        $evolucion = $receta->evolucion;

        $detalles = $receta->detalles()->with('Item')->get();

        $IdDiagnosticos = $detalles->pluck('idDiagnostico')->unique()->toArray();
        //TODO: consultar sobre los diagnosticos de la evolucion mas no de la atencion
        // $diagnosticos = $atencion->diagnosticos()->whereIn('IdDiagnostico', $IdDiagnosticos)->get();
        $diagnosticos = $evolucion->evolucionDiagnosticos()
            ->with(['Diagnostico', 'SubClasificacionDx'])
            ->whereIn('IdDiagnostico', $IdDiagnosticos)
            ->get();

    @endphp --}}
@endsection