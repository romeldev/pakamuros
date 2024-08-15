@extends('layouts.app')

@section('content')

 

<div class="login-section">
          
    <img src="{{ asset('img/logo-pakamuros13.jpg') }}" alt="Logo" >


    <h4 style="color: rgb(116, 116, 116); margin: 10px 0px;">Iniciar Sesión</h4>
    <span style="color: rgb(116, 116, 116); font-size: 13px;">Ingrese su usuario y contraseña</span>
    <br>
    {{-- <br> --}}
       

    <form method="POST" action="{{ route('login') }}">
        @csrf  

        <input id="email" placeholder="Usuario" type="text" class="username @error('email') is-invalid @enderror" name="email" value="" required autocomplete="email" autofocus onfocus="this.select()" style="padding-left: 40px; border-radius: 10px;">

        @error('email')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror

        <input id="password" placeholder="Contraseña" type="password" class=" @error('password') is-invalid @enderror" name="password" required value="" autocomplete="current-password" style="padding-left: 40px; border-radius: 10px;">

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

    <p>Av. Pakamuros 1289 </p>

    </div>
    
</div>
<div class="info-section">
    <div class="login-section">
        <img src="{{ asset('img/logoHospi.png') }}"  alt="Logo">
    </div>
</div>


@endsection
