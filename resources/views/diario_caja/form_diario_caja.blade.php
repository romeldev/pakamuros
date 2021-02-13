@extends('layouts.spa')

<style>
    .col-sm-6 {
        padding-top: 0px !important;
        padding-bottom: 0px !important;
        padding-right: 0px !important;
        margin: 0px !important;
    }
</style>

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h3>Reporte diario de caja</h3>
                <hr>
                <form action="{{ route('caja.reporte_diario') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="form-label">Seleccione fecha de apertura de caja</label>
                        <input type="date" class="form-control" name="txtFecha" value="{{ old('txtFecha', date('Y-m-d')) }}">
                    </div>

                    <div class="form-group">
                        <label for="form-label">Seleccione cajero</label>
                        <select class="form-control" name="txtIdCajero">
                            @foreach($cajeros as $cajero)
                                <option value="{{ $cajero->id }}" {{ old('txtIdCajero')==$cajero->id?"selected":"" }}>{{ $cajero->value }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-block btn-primary text-white">Buscar cajas aperturadas</button>
                </form>
            </div>
        </div>

        @if(isset($resultados) && count($resultados) >= 0)
            <div class="row">
                <div class="col-12">
                    <h5>Resultados de búsqueda</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped table-sm">
                            <thead>
                            <tr>
                                <th>ID</th>
                                <th>CAJA</th>
                                <th>USUARIO</th>
                                <th>F. APERTURA</th>
                                <th>F. CIERRE</th>
                                <th>-</th>
                            </tr>
                            </thead>

                            <tbody>

                            @empty($resultados)
                                <tr><th colspan="6">Sin resultados para búsqueda.</th></tr>
                            @else
                                @foreach($resultados as $resultado)
                                    <tr>
                                        <td>{{ $resultado->id }}</td>
                                        <td>{{ $resultado->caja }}</td>
                                        <td>{{ $resultado->usuario }}</td>
                                        <td>{{ $resultado->faper }}</td>
                                        <td>{{ $resultado->fcierre }}</td>
                                        <td>
                                            <a href="{{ route('caja.pdf_reporte_diario', $resultado->id) }}" class="btn btn-primary btn-sm text-white"><i class="fa fa-file-pdf"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                            @endempty
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
