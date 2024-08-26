@extends('layouts.app')

@section('content')
    <div class="login-section">
        
  
        {{-- <img src="{{ asset('img/logo-pakamuros-s.png') }}" alt="Logo" style="margin-top: 15px;">
        <h4 style="color: white; font-size: 20px; margin: 0; position: relative; top: -13px;  ">PAKAMUROS SOFT</h4> --}}
        <div style="position: relative; top:35px;">
            <img src="{{ asset('img/logo-pakamuros-s.png') }}"  style="display: block; margin: 0 auto 7px;transform: translateY(-27px); font-family: 'Montserrat', Roboto"/>
                        <h4 style="color: white; font-size: 15px; margin: 0; text-align: center; transform: translateY(-27px); font-family: 'Montserrat', sans-serif; ">PAKAMUROS SOFT</h4>

                      <p style="color: rgb(124 221 252);font-size: 16px; font-family: 'Montserrat', Roboto; margin-top: 2px; transform: translateY(-27px) "> 
                        <b>V. 7.3.9</b>
                        <b style="color: #1cd31c; ">✔</b>
                      </p>

            {{-- <h4 style="color: white; font-size: 15px; margin: 0; text-align: center;">PAKAMUROS SOFT</h4> --}}
          </div>

        <div style="margin-top:40px">
         <h4 style="color: white;font-size: 20px; margin: 0 auto -8px;font-family: 'Montserrat', sans-serif;transform: translateY(-15px) ">Iniciar Sesión</h4>
        {{-- <p style="color: white;font-size: 20px;"> <b>Iniciar Sesión</b></p> --}}

        {{-- <span style="color: white; font-size: 14px;  margin: 2px 0px;">Ingrese su usuario y contraseña</span> --}}
        <p style="color: white;font-size: 14px; font-family: 'Montserrat', sans-serif; margin-top: 15px; transform: translateY(-15px)">Ingrese su usuario y contraseña</p>
        </div>
        {{-- <br> --}}


        <form method="POST" action="{{ route('login') }}">
            @csrf

            <input id="email" placeholder="Usuario" type="text" class="username @error('email') is-invalid @enderror"
                name="email" value="" required autocomplete="email" autofocus onfocus="this.select()"
                style="padding-left: 15px; border-radius: 10px; font-family: 'Montserrat', sans-serif; transform: translateY(3px); text-transform: none; ">

            {{-- @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror --}}
            @error('email')
            <span class="invalid-feedback" role="alert" style="display: block; color: red; display: block; font-family: 'Montserrat', sans-serif; font-size: 10px;">
                <strong>{{ $message }}</strong>
            </span>
        @enderror

            <input id="password" placeholder="Contraseña" type="password" class=" @error('password') is-invalid @enderror"
                name="password" required value="" autocomplete="current-password"
                style="padding-left: 15px; border-radius: 10px; font-family: 'Montserrat', sans-serif; transform: translateY(3px)">

            @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror

            {{-- <input id="email" class="username" type="text" name="username" placeholder="Usuario" required> --}}
            {{-- <input id="password" type="password" name="password" placeholder="Contraseña" required> --}}
            <br>
            <button type="submit"  style=" font-family: 'Montserrat', sans-serif; transform: translateY(5px)">ACCEDER</button>


            @if (Route::has('password.request'))
                <a class="btn btn-link" href="{{ route('password.request') }}" style="color: #1175da; ">
                    {{ __('Forgot Your Password?') }}
                </a>
            @endif



        </form>
        <div style="margin-top:20px">

            <p style="color: white;font-size: 13px; font-family: 'Montserrat', sans-serif; transform: translateY(5px);"> Software de Gestión Hospitalaria

            </p>
            {{-- <p style="color: white;font-size: 16px; font-family: 'Montserrat', Roboto; "> <b>V. 7.3.9</b> --}}
            </p>
            <p style="color: white;font-size: 13px; font-family: 'Montserrat', sans-serif; transform: translateY(5px);  ">Desarrollado por: Hospital II - 2 General - Jaén
            </p>
            {{-- <img src="{{ asset('img/copyy.png') }}" class="custom-logo"/>text-indent: 32px;  --}}
            <p style="color: white; font-size: 11px; font-family: 'Montserrat', sans-serif;   transform: translateY(10px);   ">
                © Hospital General de Jaén. Todos los derechos reservados.
            </p>
            {{-- <b style="display: inline; vertical-align: middle;">Copy</b>
            <img src="{{ asset('img/crght.png') }}" class="custom-logo" style="display: inline; vertical-align: middle;"/>
            <b style="display: inline; vertical-align: middle;">ght</b> --}}


        </div>

    </div>
    @php
    $Parametro = \Modules\Common\Models\Parametro::where('Codigo', 'HOSPITAL')->first();
    // var_dump( $datosGenerales);
    @endphp



    @php
        $datosGenerales = \Modules\Common\Models\Parametro::where('Tipo', 'DATOS_GENERALES')->get();
        $getValue = function($codigo) use($datosGenerales) {
            return $datosGenerales->firstWhere('Codigo', $codigo)->ValorTexto ?? '';
        };

        $nombre =  $getValue('NOMBRE');
        $ruc =  $getValue('RUC_EESS');
        $direccion =  $getValue('DIRECCION');
        $telefono =  $getValue('TELEFONO');

    @endphp



    <div class="info-section">

            <img src="{{ asset('storage/'.$Parametro->ValorTexto) }}" alt="Logo" style="width:65%">
            <p 
            style="color: rgb(5, 33, 114);font-size: 14px; font-family: 'Montserrat', Roboto; margin-top: 15px; transform: translateY(20px); 
            text-decoration: underline;">
            {{$nombre}}
            </p>

    </div>


@endsection
