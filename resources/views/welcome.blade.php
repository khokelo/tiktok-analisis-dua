<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>TikTok Sales Analysis</title>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/css/welcome.css', 'resources/js/app.js'])

    </head>
    <body class="antialiased">
        <div class="hero-section">
            <div class="hero-overlay">
                <div class="relative flex items-top justify-center min-h-screen sm:items-center py-4 sm:pt-0">
                    @if (Route::has('login'))
                        <div class="hidden fixed top-0 right-0 px-6 py-4 sm:block">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="text-sm text-white underline">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="text-sm text-white underline">Log in</a>

                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="ml-4 text-sm text-white underline">Register</a>
                                @endif
                            @endauth
                        </div>
                    @endif

                    <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 text-center text-white">
                        <h1 class="text-5xl font-bold mb-4">TikTok Sales Analysis</h1>
                        <p class="text-xl mb-8">Upload your sales data and get insights into your performance.</p>
                        <a href="{{ route('register') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-full">Get Started</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="py-12 bg-white">
            <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="text-center">
                        <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=2070&auto=format&fit=crop" alt="Data Analytics" class="rounded-lg shadow-lg mb-4">
                        <h3 class="text-2xl font-bold mb-2">Visualize Your Data</h3>
                        <p class="text-gray-600">Gain a deeper understanding of your sales performance with our easy-to-read charts and graphs.</p>
                    </div>
                    <div class="text-center">
                        <img src="https://images.unsplash.com/photo-1521791136064-7986c2920216?q=80&w=2070&auto=format&fit=crop" alt="Collaboration" class="rounded-lg shadow-lg mb-4">
                        <h3 class="text-2xl font-bold mb-2">Collaborate with Your Team</h3>
                        <p class="text-gray-600">Share your insights with your team and work together to improve your sales strategy.</p>
                    </div>
                    <div class="text-center">
                        <img src="https://images.unsplash.com/photo-1560472354-b333cb54393a?q=80&w=1974&auto=format&fit=crop" alt="Secure" class="rounded-lg shadow-lg mb-4">
                        <h3 class="text-2xl font-bold mb-2">Secure and Reliable</h3>
                        <p class="text-gray-600">Your data is safe with us. We use the latest security measures to protect your information.</p>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
