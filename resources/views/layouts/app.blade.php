<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        body {
            font-family: 'Figtree', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 antialiased flex flex-col min-h-screen" x-data="{ pageLoaded: false }"
    x-init="window.addEventListener('load', () => { setTimeout(() => pageLoaded = true, 300) })">

    <!-- Creative Page Loader -->
    <div class="page-loader" :class="pageLoaded && 'hidden'">
        <div class="loader-waves">
            <div class="wave"></div>
            <div class="wave"></div>
            <div class="wave"></div>
            <div class="loader-droplet"></div>
        </div>
        <div class="loader-text">Loading...</div>
    </div>

    <nav class="fixed w-full z-50 transition-transform duration-300 bg-white/80 backdrop-blur-md"
        x-data="{ show: true, lastScroll: 0, mobileOpen: false }"
        @scroll.window="let cur = window.pageYOffset; show = (cur < lastScroll) || cur < 10; lastScroll = cur"
        :class="show ? 'translate-y-0' : '-translate-y-full'">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="/" class="flex-shrink-0 flex items-center gap-2 group">
                        <div
                            class="w-8 h-8 rounded-lg bg-primary-600 flex items-center justify-center text-white font-bold text-xl group-hover:scale-110 transition-transform">
                            L
                        </div>
                        <span class="font-bold text-xl text-primary-900 tracking-tight">Larablog</span>
                    </a>
                </div>

                <!-- Desktop Navigation Links -->
                <div class="hidden md:flex md:items-center md:ml-6 gap-6">
                    <a href="/"
                        class="text-gray-800 hover:text-primary-600 font-bold text-lg transition-colors">Home</a>
                    <a href="/categories"
                        class="text-gray-800 hover:text-primary-600 font-bold text-lg transition-colors">Categories</a>
                    @auth
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" @click.away="open = false"
                                class="flex items-center gap-2 text-gray-800 hover:text-primary-600 font-bold text-lg transition-colors focus:outline-none">
                                <span>{{ Auth::user()->name }}</span>
                                <svg class="w-4 h-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>

                            <div x-show="open" x-transition.origin.top.right x-cloak
                                class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-1 z-50">
                                @if(Auth::user()->isAdmin())
                                    <a href="/admin/dashboard"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary-50 hover:text-primary-700">Admin
                                        Dashboard</a>
                                @endif
                                <form method="POST" action="/logout">
                                    @csrf
                                    <button type="submit"
                                        class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">Log
                                        Out</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="/login"
                            class="text-gray-800 hover:text-primary-600 font-bold text-lg transition-colors">Log in</a>
                        <a href="/register"
                            class="px-5 py-2.5 bg-accent-500 text-white rounded-lg font-medium hover:bg-accent-600 transition-colors shadow-sm cursor-pointer">Get
                            Started</a>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center">
                    <button @click="mobileOpen = !mobileOpen" type="button"
                        class="inline-flex items-center justify-center p-2 rounded-lg text-gray-700 hover:text-primary-600 hover:bg-gray-100 focus:outline-none transition-colors">
                        <span class="sr-only">Open main menu</span>
                        <svg x-show="!mobileOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg x-show="mobileOpen" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Drawer -->
        <div x-show="mobileOpen" x-cloak x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="md:hidden bg-white border-t border-gray-100 shadow-lg">
            <div class="px-4 pt-4 pb-6 space-y-3">
                <a href="/"
                    class="block px-4 py-3 rounded-lg text-gray-800 font-semibold hover:bg-primary-50 hover:text-primary-600 transition-colors">Home</a>
                <a href="/categories"
                    class="block px-4 py-3 rounded-lg text-gray-800 font-semibold hover:bg-primary-50 hover:text-primary-600 transition-colors">Categories</a>

                @auth
                    <div class="border-t border-gray-100 pt-3 mt-3">
                        <div class="px-4 py-2 text-sm text-gray-500">Signed in as {{ Auth::user()->name }}</div>
                        @if(Auth::user()->isAdmin())
                            <a href="/admin/dashboard"
                                class="block px-4 py-3 rounded-lg text-gray-800 font-semibold hover:bg-primary-50 hover:text-primary-600 transition-colors">Admin
                                Dashboard</a>
                        @endif
                        <form method="POST" action="/logout">
                            @csrf
                            <button type="submit"
                                class="block w-full text-left px-4 py-3 rounded-lg text-red-600 font-semibold hover:bg-red-50 transition-colors">Log
                                Out</button>
                        </form>
                    </div>
                @else
                    <div class="border-t border-gray-100 pt-3 mt-3 space-y-2">
                        <a href="/login"
                            class="block px-4 py-3 rounded-lg text-gray-800 font-semibold hover:bg-primary-50 hover:text-primary-600 transition-colors">Log
                            in</a>
                        <a href="/register"
                            class="block px-4 py-3 rounded-lg bg-accent-500 text-white text-center font-semibold hover:bg-accent-600 transition-colors">Get
                            Started</a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-grow pt-16">
        @yield('content')
    </main>

    <footer class="bg-secondary-900 text-gray-300 border-t border-secondary-800 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
                <!-- Brand Section -->
                <div class="col-span-1 lg:col-span-1">
                    <a href="/" class="flex items-center gap-2 mb-4 group inline-flex">
                        <div
                            class="w-8 h-8 rounded-lg bg-primary-500 flex items-center justify-center text-white font-bold text-xl group-hover:bg-primary-400 transition-colors">
                            L
                        </div>
                        <span class="font-bold text-xl text-white tracking-tight">Larablog</span>
                    </a>
                    <p class="text-sm text-gray-400 leading-relaxed mb-6">
                        Discover the latest trends in technology, lifestyle, and more. Join our community of avid
                        readers and writers.
                    </p>
                    <div class="flex gap-4">
                        <a href="#" class="text-gray-400 hover:text-white transition-colors" aria-label="Twitter">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z" />
                            </svg>
                        </a>
                        <a href="https://github.com/iamOmarFaruk" target="_blank"
                            class="text-gray-400 hover:text-white transition-colors" aria-label="GitHub">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z" />
                            </svg>
                        </a>
                        <a href="https://www.linkedin.com/in/omar-expert-webdeveloper/" target="_blank"
                            class="text-gray-400 hover:text-white transition-colors" aria-label="LinkedIn">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.238 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Product -->
                <div>
                    <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">Explore</h3>
                    <ul class="space-y-3 text-sm">
                        <li><a href="/" class="hover:text-primary-400 transition-colors">Home</a></li>
                        <li><a href="/categories" class="hover:text-primary-400 transition-colors">Categories</a></li>
                        <li><a href="#recent-posts" class="hover:text-primary-400 transition-colors">Latest Posts</a>
                        </li>
                        <li><a href="#" class="hover:text-primary-400 transition-colors">Trending</a></li>
                    </ul>
                </div>

                <!-- Company -->
                <div>
                    <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">Company</h3>
                    <ul class="space-y-3 text-sm">
                        <li><a href="#" class="hover:text-primary-400 transition-colors">About Us</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition-colors">Contact</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition-colors">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition-colors">Terms of Service</a></li>
                    </ul>
                </div>

                <!-- Newsletter -->
                <div>
                    <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">Newsletter</h3>
                    <p class="text-sm text-gray-400 mb-4">Subscribe to our newsletter for the latest updates.</p>
                    <form class="space-y-2">
                        <div class="relative">
                            <input type="email" placeholder="Enter your email"
                                class="w-full bg-secondary-800 text-white text-sm rounded-lg border border-secondary-700 focus:border-primary-500 focus:ring-1 focus:ring-primary-500 py-2.5 px-4 placeholder-gray-500 transition-colors">
                        </div>
                        <button type="submit"
                            class="w-full bg-primary-600 hover:bg-primary-500 text-white text-sm font-medium py-2.5 px-4 rounded-lg transition-colors cursor-pointer shadow-sm">
                            Subscribe
                        </button>
                    </form>
                </div>
            </div>

            <div
                class="border-t border-secondary-800 pt-8 mt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-gray-500">
                <p>&copy; {{ date('Y') }} Larablog. All rights reserved.</p>
                <div class="flex gap-6">
                    <a href="#" class="hover:text-gray-300 transition-colors">Privacy</a>
                    <a href="#" class="hover:text-gray-300 transition-colors">Terms</a>
                    <a href="#" class="hover:text-gray-300 transition-colors">Cookies</a>
                </div>
            </div>
        </div>
    </footer>
</body>

</html>