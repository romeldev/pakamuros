@extends('layouts.app')

@section('content')

    <div class="login-section">

        <div style="position: relative; top:35px;">
            <img src="{{ asset('img/logo-pakamuros-s.png') }}"
                style="display: block; margin: 0 auto 7px;transform: translateY(-27px); font-family: 'Montserrat', Roboto" />
            <h4
                style="color: white; font-size: 15px; margin: 0; text-align: center; transform: translateY(-27px); font-family: 'Montserrat', sans-serif; ">
                PAKAMUROS SOFT</h4>

            <p
                style="color: rgb(124 221 252);font-size: 16px; font-family: 'Montserrat', Roboto; margin-top: 2px; transform: translateY(-27px) ">
                <b>V. 8.0.0</b>
                <b style="color: #1cd31c; ">✔</b>
            </p>

            {{-- <h4 style="color: white; font-size: 15px; margin: 0; text-align: center;">PAKAMUROS SOFT</h4> --}}
        </div>

        <div style="margin-top:40px">
            <h4
                style="color: white;font-size: 20px; margin: 0 auto -8px;font-family: 'Montserrat', sans-serif;transform: translateY(-15px) ">
                Iniciar Sesión</h4>

            <p
                style="color: white;font-size: 14px; font-family: 'Montserrat', sans-serif; margin-top: 15px; transform: translateY(-15px)">
                Ingrese su usuario y contraseña</p>
        </div>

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
            {{-- @error('email')
                <span class="invalid-feedback" role="alert"
                    style="display: block; color: rgb(109, 2, 2); display: block; font-weight: 100; font-size: 12px; text-rendering: optimizeLegibility;">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
0 --}}
            <input id="password" placeholder="Contraseña" type="password" class=" @error('password') is-invalid @enderror"
                name="password" required value="" autocomplete="current-password"
                style="padding-left: 15px; border-radius: 10px; font-family: 'Montserrat', sans-serif; transform: translateY(3px)">

            @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror

            <br>
            <button type="submit"
                style=" font-family: 'Montserrat', sans-serif; transform: translateY(5px)">ACCEDER</button>

            @if (Route::has('password.request'))
                <a class="btn btn-link" href="{{ route('password.request') }}" style="color: #1175da; ">
                    {{ __('Forgot Your Password?') }}
                </a>
            @endif

        </form>
        <div style="margin-top:20px">

            <p style="color: white;font-size: 13px; font-family: 'Montserrat', sans-serif; transform: translateY(5px);">
                Software de Gestión Hospitalaria

            </p>
            {{-- <p style="color: white;font-size: 16px; font-family: 'Montserrat', Roboto; "> <b>V. 7.3.9</b> --}}
            </p>
            <p style="color: white;font-size: 13px; font-family: 'Montserrat', sans-serif; transform: translateY(5px);  ">
                Desarrollado por: Hospital II - 2 General - Jaén
            </p>
            {{-- <img src="{{ asset('img/copyy.png') }}" class="custom-logo"/>text-indent: 32px;  --}}
            <p
                style="color: white; font-size: 11px; font-family: 'Montserrat', sans-serif;   transform: translateY(10px);   ">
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
        $getValue = function ($codigo) use ($datosGenerales) {
            return $datosGenerales->firstWhere('Codigo', $codigo)->ValorTexto ?? '';
        };

        $nombre = $getValue('NOMBRE');
        $ruc = $getValue('RUC_EESS');
        $direccion = $getValue('DIRECCION');
        $telefono = $getValue('TELEFONO');

    @endphp

    <div class="info-section">

        <img src="{{ asset('storage/' . $Parametro->ValorTexto) }}" alt="Logo" style="width:80%">
        <p
            style="color: rgb(5, 33, 114);font-size: 14px; font-family: 'Montserrat', Roboto; margin-top: 15px; transform: translateY(20px) ; 
            text-decoration: underline; text-align: center;">
            {{ $nombre }}
        </p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if ($errors->any())
        Swal.fire({
        title: "<h3 style='font-size: 18px;'>Credenciales Incorrectas</h3>",
        // html: "<p style='font-size: 16px;'>Credenciales Incorrectas</p>",
        // icon: "warning",
        iconHtml: `<div class="custom-icon">X</div>`,  // Usa un div con una clase personalizada para la "X"
        width: '300px',    // Reduce el ancho del modal
        padding: '1.5rem', // Reduce el padding interno
        customClass: {
        popup: 'small-swal-popup',  // Aplica estilos personalizados para reducir el alto
        icon: 'no-icon',            // Clase personalizada para ocultar el ícono predeterminado
        confirmButton: 'custom-confirm-button'  // Aplica una clase personalizada al botón de confirmación

        },
    });
        
        @endif
    </script>

@endsection

<style scoped>
    .small-swal-popup {
        font-size: 12px;  /* Tamaño de las letras */
        height: auto;     /* Ajuste automático del alto */
        max-height: 240px; /* Limita la altura máxima del modal */

    }
    .swal2-icon {
        width: 40px;      /* Ajusta el ancho del ícono */
        height: 40px;     /* Ajusta el alto del ícono */
          /* border: none; */
    }


    .no-icon .swal2-icon {
        display: none; /* Oculta el ícono predeterminado */
    }
     .swal2-icon.swal2-error {
        background: none; /* Elimina el fondo del círculo */
        border: none;     
        box-shadow: none; /* Elimina cualquier sombra del círculo */
    }

    .custom-icon {
        font-size: 40px;  /* Tamaño de la "X" */
        color: #ff6f6f;   /* Color de la "X" */
        font-weight: bold; /* Peso de la fuente */
        display: flex;    /* Flex para centrar el ícono */
        align-items: center; /* Alinea verticalmente */
        justify-content: center; /* Centra horizontalmente */
        height: 48px;    /* Ajusta la altura si es necesario */
        width: 48px;     /* Ajusta el ancho si es necesario */
        border-radius: 50%; /* Redondea el contenedor si es necesario, cámbialo a 0 para quitar el círculo */
    }
    .custom-confirm-button {
        background-color: #ff0000;  /* Color de fondo del botón */
        color: #fff;                /* Color del texto del botón */
        border: none;               /* Sin borde */
        border-radius: 5px;         /* Bordes redondeados */
        padding: 8px 16px;          /* Padding interno */
        font-size: 12px;            /* Tamaño del texto */
    }

    /* Cambia el color del botón cuando se pasa el mouse por encima */
    .custom-confirm-button:hover {
        background-color: #ff0000;  /* Color de fondo en estado hover */
    }
</style>