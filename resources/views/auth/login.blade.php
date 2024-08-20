@extends('layouts.app')

@section('content')
<div class="container-fluid p-0" style="height: 100vh; margin: 0;">
    <div class="row no-gutters h-100">
        <!-- Sección Izquierda: Logo, Descripción y Mesa de Ayuda -->
        <div class="col-lg-3 d-none d-lg-flex flex-column justify-content-center align-items-center p-4" style="background: linear-gradient(135deg, #0033A0, #00A1E0); color: white; position: relative;">
            <img src="{{ asset('images/logo3.jpeg') }}" alt="Hospital Logo" style="height: 120px; margin-bottom: 20px; border-radius: 8px;">
            <!-- <h2 class="text-center" style="font-weight: bold; font-size: 1.8rem;">PAKAMUROS SOFT</h2>-->
            <p class="text-center" style="font-size: 1rem; color: #e0e0e0;">
            Es un sistema integrado de administración clínica compuesto por paquetes informáticos de gestión y almacén de datos hospitalarios del Hospital General De Jaén.
            Con este aporte a la gestión de los servicios de salud a nivel nacional, el Hospital General de Jaén facilitará a todas las instituciones que lo requieran el uso gratuito en sus instituciones.
            </p>
            
            <!-- Enlaces sociales debajo del texto -->
            <div class="d-flex justify-content-center mt-4">
                <a href="https://www.facebook.com/Hospitalgeneraldejaen" target="_blank" class="text-light mx-4" title="Facebook">
                    <i class="fab fa-facebook-f fa-lg"></i>
                </a>
                <a href="https://www.instagram.com/Hospitalgeneraldejaen" target="_blank" class="text-light mx-4" title="Instagram">
                    <i class="fab fa-instagram fa-lg"></i>
                </a>
                <a href="https://www.gob.pe/hospitaljaen" target="_blank" class="text-light mx-4" title="Gob.pe">
                    <i class="fas fa-globe fa-lg"></i>
                </a>
                <a href="#" target="_blank" class="text-light mx-4" title="Portal de Transparencia">
                    <i class="fas fa-search fa-lg"></i>
                </a>
                <a href="#" target="_blank" class="text-light mx-4" title="Indicadores Hospitalarios">
                    <i class="fas fa-chart-line fa-lg"></i>
                </a>
            </div>

            <!-- Mesa de Ayuda -->
            <div class="mt-4 text-center" style="position: absolute; bottom: 120px; width: 100%;">
                <h4 style="font-size: 1.2rem;">Mesa de Ayuda</h4>
                <p style="font-size: 0.9rem; color: #e0e0e0;">
                    Para soporte técnico, contáctanos al:
                    <br><a href="mailto:support@hospitaljaen.com" class="text-light" style="text-decoration: underline;">support@hospitaljaen.com</a>
                    <br>O llama al: <a href="tel:+123456789" class="text-light" style="text-decoration: underline;">+123 456 789</a>
                </p>
                <!-- Enlace al chatbot de WhatsApp -->
                <a href="https://wa.me/1234567890?text=Hola,%20necesito%20ayuda" target="_blank" class="d-inline-flex align-items-center text-light mt-2" title="Chatear con nosotros en WhatsApp">
                    <i class="fab fa-whatsapp fa-2x" style="color: #25D366;"></i>
                    <span class="ms-2" style="font-size: 0.9rem;">Chatea con nosotros</span>
                </a>
            </div>

            <div class="d-lg-none text-center mt-4" style="position: absolute; bottom: 20px; width: 100%;">
                <p style="font-size: 0.9rem; color: #ffffff;">Hospital General de Jaén</p>
            </div>
        </div>

        <!-- Sección Derecha: Formulario de Inicio de Sesión -->
        <div class="col-lg-9 d-flex justify-content-center align-items-center p-4" style="background: #f0f4f8; position: relative;">
            <div class="card border-0" style="background: rgba(255, 255, 255, 0.9); border-radius: 10px; padding: 40px 30px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); max-width: 400px; width: 100%;">
                <div class="text-center mb-4">
                    <img src="{{ asset('images/logo.svg') }}" alt="Logo" style="height: 120px; border-radius: 8px;">
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="form-group mb-3">
                            <input id="email" placeholder="Usuario" type="text" class="form-control form-control-lg @error('email') is-invalid @enderror" name="email" required autofocus style="border-radius: 25px; background: rgba(240, 244, 248, 0.8);">
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <input id="password" placeholder="Contraseña" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" name="password" required style="border-radius: 25px; background: rgba(240, 244, 248, 0.8);">
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" checked>
                            <label class="form-check-label" for="remember" style="font-size: 0.9em; color: #333;">
                                Recordar datos
                            </label>
                        </div>

                        <div class="form-group text-center">
                            <button type="submit" class="btn btn-primary" style="width: 100%; border-radius: 25px;">
                                <b>Ingresar</b>
                            </button>
                        </div>

                        @if (Route::has('password.request'))
                            <div class="text-center mt-3">
                                <a class="btn btn-link" href="{{ route('password.request') }}" style="color: #1175da;">
                                    ¿Olvidaste tu contraseña?
                                </a>
                            </div>
                        @endif
                    </form>
                </div>
            </div>

            <!-- Logos en la parte inferior derecha -->
            <div class="position-absolute" style="bottom: 20px; right: 20px; display: flex; gap: 10px;">
                <img src="{{ asset('images/logo4.jpg') }}" alt="Minsa Logo" style="height: 40px; width: auto;">
                <img src="{{ asset('images/logo5.jpeg') }}" alt="Logo 5" style="height: 40px; width: auto;">
            </div>
        </div>
    </div>
</div>

<!-- Agregar FontAwesome para los iconos -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
@endsection


<!-- ORIGINAL

@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card"  style="background: rgba(76, 122, 175, 0.3)">
                <div class="card-header" style="color: white">Pakamuros</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('login') }}" >
                        @csrf

                        <div class="form-group row">

                            <div class="col-md-12">
                                <input id="email" placeholder="USUARIO" type="text" class="form-control @error('email') is-invalid @enderror" name="email" value="" required autocomplete="email" autofocus onfocus="this.select()">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-12">
                                <input id="password" placeholder="CONTRASEÑA" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required value="" autocomplete="current-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" checked>
                                    <label class="form-check-label" for="remember"  style="color: white">
                                        Recordar datos
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn" style="color: #1175da; background: #bef1f9">
                                   <b>INGRESAR</b>
                                </button>

                                @if (Route::has('password.request'))
                                    <a class="btn btn-link" href="{{ route('password.request') }}">
                                        {{ __('Forgot Your Password?') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
-->