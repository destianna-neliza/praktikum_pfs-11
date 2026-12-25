<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Pink Store') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Figtree', sans-serif;
            background: #fff7fa;
            color: #51434a;
        }

        nav {
            background: #ffffff !important;
            border-bottom: 1px solid #f8dce8 !important;
        }

        main {
            min-height: 85vh;
            padding: 35px 20px;
            background: #fff7fa;
        }

        .page-content {
            max-width: 1100px;
            margin: auto;
        }

        .page-content h1,
        .page-content h2,
        .page-content h3 {
            color: #a94f77;
            font-weight: 700;
        }

        .page-content input,
        .page-content select,
        .page-content textarea {
            border: 1px solid #edc5d6 !important;
            border-radius: 10px !important;
            padding: 10px 13px !important;
            background: white !important;
            color: #51434a !important;
        }

        .page-content input:focus,
        .page-content select:focus,
        .page-content textarea:focus {
            border-color: #d979a5 !important;
            outline: 2px solid #f8dce8 !important;
        }

        .page-content button,
        .page-content input[type="submit"] {
            background: #d979a5;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            cursor: pointer;
            font-weight: 600;
        }

        .page-content button:hover,
        .page-content input[type="submit"]:hover {
            background: #c65f8d;
        }

        .page-content .card {
            background: white;
            border: 1px solid #f4dce6;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(190, 110, 145, 0.08);
        }

        .page-content a {
            color: #bd648b;
        }
    </style>
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen">
        @include('layouts.navigation')

        @isset($header)
            <header class="bg-white shadow-sm">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <main>
            <div class="page-content">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
