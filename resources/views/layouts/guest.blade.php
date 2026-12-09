<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'FoodieGo') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="flex min-h-screen">
            <div class="hidden w-1/2 flex-col justify-between bg-gradient-to-br from-violet-600 via-purple-600 to-fuchsia-500 p-12 text-white lg:flex">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/20 text-lg font-black">FG</span>
                    <span class="text-2xl font-extrabold">Foodie<span class="text-purple-100">Go</span></span>
                </a>

                <div class="max-w-md">
                    <h1 class="text-4xl font-extrabold leading-tight">Great food,<br>delivered with a smile.</h1>
                    <p class="mt-4 text-purple-50">Browse the menu, place your order, and track it from the kitchen all the way to your door.</p>
                    <ul class="mt-8 space-y-3 text-sm text-purple-50">
                        <li class="flex items-center gap-3"><span class="h-1.5 w-1.5 rounded-full bg-white"></span> Freshly prepared Filipino favorites</li>
                        <li class="flex items-center gap-3"><span class="h-1.5 w-1.5 rounded-full bg-white"></span> Real-time order tracking</li>
                        <li class="flex items-center gap-3"><span class="h-1.5 w-1.5 rounded-full bg-white"></span> Cash on delivery, no hassle</li>
                    </ul>
                </div>

                <p class="text-sm text-purple-100">&copy; {{ date('Y') }} FoodieGo. All rights reserved.</p>
            </div>

            <div class="flex w-full flex-col justify-center bg-gray-50 px-6 py-10 lg:w-1/2">
                <div class="mx-auto w-full max-w-md">
                    <a href="{{ route('home') }}" class="mb-8 flex items-center justify-center gap-2 lg:hidden">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-violet-600 to-fuchsia-500 text-sm font-black text-white">FG</span>
                        <span class="text-xl font-extrabold text-gray-900">Foodie<span class="text-purple-600">Go</span></span>
                    </a>

                    <div class="rounded-2xl bg-white p-6 shadow-sm sm:p-8">
                        {{ $slot }}
                    </div>

                    <p class="mt-6 text-center text-xs text-gray-400">
                        <a href="{{ route('home') }}" class="font-semibold text-gray-500 hover:text-purple-600">&larr; Back to the menu</a>
                    </p>
                </div>
            </div>
        </div>
    </body>
</html>
