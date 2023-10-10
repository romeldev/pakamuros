<!doctype html>
<!--<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">-->
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
{{--    <meta name="viewport" content="user-scalable=no" />--}}
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- CSRF Token -->
    @if (config("app.env") === 'local')
    <link rel="shortcut icon" href="/img/pig.png" />
    @else
    <link rel="shortcut icon" href="/img/hosp-svg.svg" />
    @endif
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <script src="{{ asset('qz/js/qz-tray.js') }}" ></script>

    <!-- Scripts -->
    <script src="{{ mix('/js/app.js') }}" defer></script>
    <!-- Styles -->
    <link href="{{ mix('css/app.css')  }}" rel="stylesheet">


    <script>
        window.dd = (...args) => console.log(...args);
    </script>
</head>

<body>
    @php
        $user = Auth::user()->append(['ApellidosNombres']);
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

    <div id="app">
        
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
    </div>
</body>

</html>
