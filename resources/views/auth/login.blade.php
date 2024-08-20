@extends('layouts.app')

@section('content')
    <div class="login-section">

        <img src="{{ asset('img/logo-pakamurosN.png') }}" alt="Logo">

 
        
        <h4 style="color: white;font-size: 20px; margin: 2px 0px">Iniciar Sesión</h4>
        <span style="color: white; font-size: 14px;">Ingrese su usuario y contraseña</span>
           
        {{-- <br> --}}


        <form method="POST" action="{{ route('login') }}">
            @csrf

            <input id="email" placeholder="Usuario" type="text" class="username @error('email') is-invalid @enderror"
                name="email" value="" required autocomplete="email" autofocus onfocus="this.select()"
                style="padding-left: 40px; border-radius: 10px;">

            @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror

            <input id="password" placeholder="Contraseña" type="password" class=" @error('password') is-invalid @enderror"
                name="password" required value="" autocomplete="current-password"
                style="padding-left: 40px; border-radius: 10px;">

            @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror


            {{-- <input id="email" class="username" type="text" name="username" placeholder="Usuario" required> --}}
            {{-- <input id="password" type="password" name="password" placeholder="Contraseña" required> --}}
            <br>
            <button type="submit">INICIAR SESIÓN</button>


            @if (Route::has('password.request'))
                <a class="btn btn-link" href="{{ route('password.request') }}" style="color: #1175da;">
                    {{ __('Forgot Your Password?') }}
                </a>
            @endif



        </form>
        <div style="margin-top:20px">

            <p style="color: white;font-size: 13px;"> Software de Gestión Hospitalaria

            </p>
            <p style="color: white;font-size: 16px;"> <b>Pakamuros Soft Version 7.3.9</b>
            </p>
            <p style="color: white;font-size: 13px;">Hospital II - 2 General - Jaén
            </p>



        </div>

    </div>
    <div class="info-section">
        <div class="login-section">
            <img src="{{ asset('img/logoHospi.png') }}" alt="Logo">
        </div>
    </div>
@endsection
