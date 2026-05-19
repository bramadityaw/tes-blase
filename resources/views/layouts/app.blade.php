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

        <!-- Icon -->
        <link rel="icon" href="https://assets-application.s3.ap-southeast-3.amazonaws.com/images/logo/favicon.png" type="image/x-icon"/>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('/sw.js').then(function(registration) {
                    console.log('ServiceWorker registration successful with scope: ', registration.scope);
                    }, function(err) {
                    console.log('ServiceWorker registration failed: ', err);
                });
            });
        }
        </script>

    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-[#eff3f8] dark:bg-gray-900">
            @include('layouts.navigation')

            <!-- Page Heading -->
            <div class="flex w-full">
                <aside class="w-md py-6 min-w-md">
                    @include('layouts.side-nav')
                </aside>

                <!-- Page Content -->
                <main class="w-full">
                    <div class="py-6 px-5">
                        <div class="max-w-7xl mx-auto py-2 px-3 sm:py-5 sm:px-6 lg:py-6 lg:px-8 bg-white dark:bg-gray-800 min-h-[80dvh] rounded-md">
                            {{ $slot }}
                        </div>
                    </div>
                </main>
            </div>
        </div>
        @stack('scripts')
    </body>
</html>
