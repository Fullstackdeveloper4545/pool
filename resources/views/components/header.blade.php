<nav x-data="{ open: false }"
     class="fixed top-0 left-0 right-0 z-50 bg-white border-b border-gray-200">

    <div class="max-w-7xl mx-auto px-6">
        <div class="flex items-center justify-between h-16">

            <!-- Logo -->
            <a href="{{ route('app') }}" class="flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                     class="text-cyan-500">
                    <path d="M2 6c.6.5 1.2 1 2.5 1C7 7 7 5 9.5 5c2.6 0 2.4 2 5 2 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/>
                    <path d="M2 12c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 2.6 0 2.4 2 5 2 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/>
                    <path d="M2 18c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 2.6 0 2.4 2 5 2 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/>
                </svg>
                <span class="font-bold text-xl text-gray-900">PoolVision</span>
            </a>

            <!-- Desktop Nav -->
            <div class="hidden md:flex items-center gap-8 text-sm font-medium">

                <a href="#features" class="text-gray-600 hover:text-gray-900">Features</a>
                <a href="#gallery" class="text-gray-600 hover:text-gray-900">Gallery</a>
                <a href="#pricing" class="text-gray-600 hover:text-gray-900">Pricing</a>

                @guest
                    <a href="{{ route('login') }}"
                       class="text-gray-700 hover:text-gray-900 transition">
                        Sign In
                    </a>

                    <a href="{{ route('register') }}"
                       class="bg-cyan-500 hover:bg-cyan-400 text-white font-semibold px-5 py-2 rounded-lg shadow transition">
                        Get Started
                    </a>
                @endguest

                @auth

                    <!-- Logout -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="text-red-500 hover:text-red-600 font-semibold transition">
                            Logout
                        </button>
                    </form>
                @endauth

            </div>

            <!-- Mobile Button -->
            <button @click="open = !open"
                    class="md:hidden text-gray-700 focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                     fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round">
                    <line x1="4" y1="6" x2="20" y2="6"/>
                    <line x1="4" y1="12" x2="20" y2="12"/>
                    <line x1="4" y1="18" x2="20" y2="18"/>
                </svg>
            </button>

        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-cloak
         x-show="open"
         x-transition
         @click.outside="open = false"
         class="md:hidden bg-white border-t border-gray-200">

        <div class="px-6 py-4 space-y-4 text-sm">

            <a href="#features" class="block text-gray-700 hover:text-gray-900">Features</a>
            <a href="#gallery" class="block text-gray-700 hover:text-gray-900">Gallery</a>
            <a href="#pricing" class="block text-gray-700 hover:text-gray-900">Pricing</a>

            @guest
                <a href="{{ route('login') }}" class="block text-gray-700">
                    Sign In
                </a>

                <a href="{{ route('register') }}"
                   class="block text-center bg-cyan-500 hover:bg-cyan-400 text-white font-semibold py-2 rounded-lg">
                    Get Started
                </a>
            @endguest

            @auth
                <a href="{{ route('designer') }}" class="block text-gray-700">
                    Designer
                </a>

                <!-- Mobile Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full text-left text-red-500 font-semibold">
                        Logout
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>

<!-- Header Spacer -->
<div class="h-16"></div>
