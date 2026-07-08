<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            :root {
                --sg-pink: #F5788B;
                --sg-orange: #FFAE56;
                --sg-yellow: #F7E49B;
                --sg-green: #A4CE8B;
                --sg-teal: #86BCBD;
                --sg-ink: #243238;
                --sg-muted: #66757b;
            }

            body {
                font-family: "Plus Jakarta Sans", Figtree, system-ui, sans-serif;
                background:
                    linear-gradient(115deg, rgba(36, 50, 56, .78), rgba(36, 50, 56, .48)),
                    url('https://images.unsplash.com/photo-1542838132-92c53300491e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1800&q=80') center / cover fixed;
            }

            body::before {
                content: "";
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                height: 6px;
                background: linear-gradient(90deg, var(--sg-pink), var(--sg-orange), var(--sg-green), var(--sg-teal));
                z-index: 50;
            }

            .auth-shell {
                background: transparent !important;
            }

            .auth-logo {
                width: 64px;
                height: 64px;
                margin: 0 auto;
                border-radius: 20px;
                background: linear-gradient(135deg, var(--sg-pink), var(--sg-orange));
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-weight: 900;
                box-shadow: 0 16px 34px rgba(245,120,139,.28);
            }

            .auth-card {
                background: linear-gradient(145deg, rgba(255,255,255,.97), rgba(255,248,236,.92)) !important;
                border-radius: 2rem !important;
                padding: 2rem !important;
                box-shadow: 0 30px 90px rgba(0,0,0,.25) !important;
                border: 1px solid rgba(255,255,255,.72);
                position: relative;
                overflow: hidden;
            }

            .auth-card::before {
                content: "";
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 4px;
                background: linear-gradient(90deg, var(--sg-pink), var(--sg-orange), var(--sg-green), var(--sg-teal));
            }

            .auth-card label {
                color: var(--sg-muted);
                font-weight: 700;
            }

            .auth-card input {
                border-radius: 1rem;
                border-color: rgba(36,50,56,.12);
                background: rgba(255,255,255,.86);
            }

            .auth-card input:focus {
                border-color: var(--sg-orange);
                box-shadow: 0 0 0 4px rgba(255, 174, 86, .22);
            }

            .auth-card button {
                background: linear-gradient(135deg, var(--sg-pink), var(--sg-orange)) !important;
                color: white !important;
                border-radius: 999px !important;
                font-weight: 800 !important;
                box-shadow: 0 16px 34px rgba(245,120,139,.28);
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="auth-shell min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
            <div>
                <a href="/">
                    <div class="auth-logo">SG</div>
                </a>
            </div>

            <div class="auth-card w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
