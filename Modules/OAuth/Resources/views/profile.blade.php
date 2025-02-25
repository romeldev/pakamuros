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
        <h3>User Profile</h3>
        {{ auth()->user()->fullname }}
    </div>
</body>

</html>
