<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex items-center justify-center min-h-screen p-0 bg-gray-100">
    <div
        class="bg-white shadow-lg rounded-lg p-6 w-full max-w-md md:max-w-lg 
            md:mx-auto md:block md:relative md:top-0 md:left-0 md:right-0 
            md:m-auto md:border md:border-gray-300 md:p-8"
    >
        <form method="POST" action="{{ route('oauth.logout') }}">
            @csrf
            <input
                name="client_id"
                type="hidden"
                class="form-control
                @error('client_id') is-invalid @enderror"
                value="{{ $client_id }}"
            >
            <input
                name="redirect_uri"
                type="hidden"
                class="form-control
                @error('redirect_uri') is-invalid @enderror"
                value="{{ $redirect_uri }}"
            >
            <input
                name="access_token"
                type="hidden"
                class="form-control
                @error('access_token') is-invalid @enderror"
                value="{{ $access_token }}"
            >

            <h2 class="text-xl font-semibold text-gray-800 text-center">Cerrar sesión</h2>
            <p class="text-gray-600 mt-4 text-center">
                ¿Desea cerrar sesión en su cuenta de <br> <strong>Pakamuros Soft</strong>?
            </p>

            <div class="mt-6 flex flex-col sm:flex-row md:justify-center gap-4">
                <button class="w-full md:w-auto bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded-md" type="submit">
                    Aceptar
                </button>
                <a class="w-full md:w-auto bg-gray-400 hover:bg-gray-500 text-white py-2 px-4 rounded-md text-center items-center justify-center" href="{{ $previous_url }}">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</body>

</html>
