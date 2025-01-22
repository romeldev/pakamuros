@extends('layouts.spa')

@section('content')
    @php
        $user = Auth::user()->append(['ApellidosNombres','ApiTokenAuthorization']);
        $user->IdMedico = $user->medico? $user->medico->IdMedico: null;

        $maestras = Modules\Repo\Models\Repo::maestras();

        $empleado = Modules\Common\Models\Empleado::find($user->IdEmpleado);

        $roles = $empleado->roles->map(function($x) {
            return [
                'IdRol' => $x->IdRol,
                'Nombre' => $x->Nombre,
            ];
        });
    @endphp

    <app-component
        :user="{{ json_encode($user) }}"
        :roles="{{ $roles->toJson() }}"

        :items="{{json_encode($user->BarItems()->get())}}"
        :groups="{{json_encode($user->BarGroups()->pluck('Clave')->toArray())}}"
        :cargos="{{json_encode($user->cargos->pluck('Cargo')->toArray())}}"
        :specials="{{json_encode($user->SpecialPermissions()->get())}}"
        :reportes="{{json_encode($user->ReportPermissions()->get())}}"
        :env="{{json_encode(config("app.env"))}}"
        :maestras="{{json_encode($maestras)}}"
        :config="{{ json_encode(App\System::config()) }}"
    />
@endsection
