@extends('oauth::layouts.app')

@section('content')

<div class="w-full max-w-sm rounded-lg bg-white p-8 shadow-card">
    <div class="mb-6 flex flex-col items-center">
        {{-- <img src="/img/logo-pakamuros-s.png" class="mb-2 h-18 w-24"> --}}
        <img src="/logo/app-128.png" class="mb-2 h-16 w-16">
        <h2 class="text-xl font-medium text-gray-900">Inicia sesión</h2>
        <p class="text-sm text-gray-500">Usa tu cuenta de Pakamuros</p>
    </div>

    <form method="POST" action="{{ route('oauth.login') }}">
        @csrf
        <div class="mb-4">
            <label for="username" class="mb-1 block text-sm font-medium text-gray-700">
                {{ __('Username') }}
            </label>
            <input
                type="text"
                id="username"
                name="username"
                value="{{ old('username') }}"
                autocomplete="username" autofocus
                class="w-full text-sm text-gray-800 border pl-4 pr-10 py-3 rounded-lg outline-blue-600
                    @error('username') border-red-500 @else border-gray-300 @enderror
                "
            >

            @error('username')
                <span class="text-red-500 text-sm mt-1 ml-3" role="alert">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password" class="text-gray-700 text-sm font-medium mb-2 block">
                {{ __('Password') }}
            </label>
            <div class="relative flex items-center">
                <input
                    name="password"
                    type="password"
                    id="password"
                    autocomplete="current-password"
                    class="w-full text-sm text-gray-800 border pl-4 pr-10 py-3 rounded-lg outline-blue-600
                        @error('password') border-red-500 @else border-gray-300 @enderror
                    "
                />

                <button class="absolute right-4 cursor-pointer hidden" id="togglePassword" type="button">
                    <svg id="eyeClosed" class="w-6 h-6 hidden" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"  viewBox="0 0 24 24" fill="#bbb" >
                        <path d="m4 15.6 3.055-3.056A4.913 4.913 0 0 1 7 12.012a5.006 5.006 0 0 1 5-5c.178.009.356.027.532.054l1.744-1.744A8.973 8.973 0 0 0 12 5.012c-5.388 0-10 5.336-10 7A6.49 6.49 0 0 0 4 15.6Z"/>
                        <path d="m14.7 10.726 4.995-5.007A.998.998 0 0 0 18.99 4a1 1 0 0 0-.71.305l-4.995 5.007a2.98 2.98 0 0 0-.588-.21l-.035-.01a2.981 2.981 0 0 0-3.584 3.583c0 .012.008.022.01.033.05.204.12.402.211.59l-4.995 4.983a1 1 0 1 0 1.414 1.414l4.995-4.983c.189.091.386.162.59.211.011 0 .021.007.033.01a2.982 2.982 0 0 0 3.584-3.584c0-.012-.008-.023-.011-.035a3.05 3.05 0 0 0-.21-.588Z"/>
                        <path d="m19.821 8.605-2.857 2.857a4.952 4.952 0 0 1-5.514 5.514l-1.785 1.785c.767.166 1.55.25 2.335.251 6.453 0 10-5.258 10-7 0-1.166-1.637-2.874-2.179-3.407Z"/>
                    </svg>

                    <svg id="eyeOpen" class="w-6 h-6 hidden" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="#bbb">
                        <path fill-rule="evenodd" d="M4.998 7.78C6.729 6.345 9.198 5 12 5c2.802 0 5.27 1.345 7.002 2.78a12.713 12.713 0 0 1 2.096 2.183c.253.344.465.682.618.997.14.286.284.658.284 1.04s-.145.754-.284 1.04a6.6 6.6 0 0 1-.618.997 12.712 12.712 0 0 1-2.096 2.183C17.271 17.655 14.802 19 12 19c-2.802 0-5.27-1.345-7.002-2.78a12.712 12.712 0 0 1-2.096-2.183 6.6 6.6 0 0 1-.618-.997C2.144 12.754 2 12.382 2 12s.145-.754.284-1.04c.153-.315.365-.653.618-.997A12.714 12.714 0 0 1 4.998 7.78ZM12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" clip-rule="evenodd"/>
                    </svg>
                </button>
            </div>

            @error('password')
                <span class="text-red-500 text-sm mt-1 ml-3" role="alert">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <div class="flex items-center">
                <input
                    type="checkbox"
                    id="remember"
                    name="remember"
                    {{ old('remember') ? 'checked' : '' }}
                    class="h-4 w-4 shrink-0 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                />
                <label for="remember" class="ml-3 block text-sm text-gray-800">
                    {{ __('Remember Me') }}
                </label>
            </div>
        </div>
        

        <div class="!mt-8">
            <button type="submit" class="w-full shadow-xl py-2.5 px-4 text-sm tracking-wide rounded-lg text-white bg-blue-600 hover:bg-blue-700 focus:outline-none">
                {{ __('Login') }}
            </button>
        </div>
        
    </form>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const passwordInput = document.getElementById("password");
        const togglePassword = document.getElementById("togglePassword");
        const eyeOpen = document.getElementById("eyeOpen");
        const eyeClosed = document.getElementById("eyeClosed");

        showBtnEye();

        // Mostrar u ocultar el botón del ojo según el contenido del input
        passwordInput.addEventListener("input", function () {
            showBtnEye();
        });

        // Alternar visibilidad de la contraseña
        togglePassword.addEventListener("click", function () {
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                eyeOpen.classList.add("hidden");
                eyeClosed.classList.remove("hidden");
            } else {
                passwordInput.type = "password";
                eyeOpen.classList.remove("hidden");
                eyeClosed.classList.add("hidden");
            }
        });

        function showBtnEye() {
            if (passwordInput.value.length > 0) {
                togglePassword.classList.remove("hidden");
                eyeOpen.classList.remove("hidden");
                eyeClosed.classList.add("hidden");
            } else {
                togglePassword.classList.add("hidden");
                eyeOpen.classList.add("hidden");
                eyeClosed.classList.remove("hidden");
            }
        }
    });

</script>
@endsection
