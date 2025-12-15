<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            .gradient-bg {
                background: linear-gradient(135deg, #4c1d95 0%, #0f172a 100%);
            }
            .glass-effect {
                backdrop-filter: blur(16px);
                background: rgba(255, 255, 255, 0.06);
                border: 1px solid rgba(255, 255, 255, 0.15);
            }
            .text-gradient {
                background: linear-gradient(135deg, #ff6b6b, #4ecdc4, #45b7d1);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }
            /* Force readable form controls */
            input[type="text"],
            input[type="email"],
            input[type="password"],
            select,
            textarea {
                color: #000 !important;
                background-color: #fff !important;
            }
            /* Autofill fixes */
            input:-webkit-autofill,
            input:-webkit-autofill:hover,
            input:-webkit-autofill:focus,
            textarea:-webkit-autofill,
            select:-webkit-autofill {
                -webkit-text-fill-color: #000 !important;
                transition: background-color 5000s ease-in-out 0s;
                box-shadow: 0 0 0px 1000px #fff inset !important;
                -webkit-box-shadow: 0 0 0px 1000px #fff inset !important;
            }
        </style>
    </head>
    <body class="font-sans antialiased min-h-screen gradient-bg">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-10 sm:pt-12">
            <div class="mb-6 text-center">
                <a href="/" class="inline-flex items-center gap-2">
                    <x-application-logo class="w-12 h-12 fill-current text-white" />
                    <span class="text-2xl font-bold text-white"><span class="text-gradient">Bloom</span> Future</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-2 px-6 py-6 glass-effect shadow-xl overflow-hidden rounded-2xl text-white">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
