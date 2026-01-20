@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-white relative overflow-hidden">

    <!-- 🌈 Background Glow -->
    <div class="absolute inset-0">
        <div class="absolute -top-40 left-1/2 -translate-x-1/2
                    w-[800px] h-[800px]
                    bg-gradient-to-r from-cyan-200/40 to-teal-200/40
                    blur-[160px] rounded-full"></div>
    </div>

    <div class="container mx-auto px-6 relative z-10 py-20">

        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">
                    Welcome back, {{ $user->name }} 👋
                </h1>
                <p class="text-gray-500 mt-1">
                    Manage your designs and subscription
                </p>
            </div>

            <div class="flex items-center gap-4 mt-4 md:mt-0">
                <!-- Create Design -->
                <a href="{{ route('designer') }}"
                class="inline-flex items-center gap-2
                        bg-gradient-to-r from-cyan-500 to-teal-400
                        text-white font-semibold px-6 py-3 rounded-xl
                        shadow-lg shadow-cyan-400/30
                        hover:shadow-cyan-400/50 hover:scale-105 transition">
                    + Create New Design
                </a>
                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center gap-2
                            px-5 py-3 rounded-xl
                            border border-gray-300 text-gray-700
                            hover:border-red-400 hover:text-red-600
                            hover:bg-red-50 transition font-medium">
                        Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid md:grid-cols-3 gap-6 mb-12">

            <!-- Plan -->
            <div class="bg-white/80 backdrop-blur-xl border border-gray-200 rounded-2xl p-6 shadow">
                <p class="text-sm text-gray-500 mb-1">Current Plan</p>
                <h3 class="text-xl font-bold text-gray-900">
                    {{ optional($user->plan)->name ?? 'Free' }}
                </h3>
            </div>

            <!-- Designs -->
            <div class="bg-white/80 backdrop-blur-xl border border-gray-200 rounded-2xl p-6 shadow">
                <p class="text-sm text-gray-500 mb-1">Total Designs</p>
                <h3 class="text-xl font-bold text-gray-900">
                    0
                </h3>
            </div>

            <!-- Status -->
            <div class="bg-white/80 backdrop-blur-xl border border-gray-200 rounded-2xl p-6 shadow">
                <p class="text-sm text-gray-500 mb-1">Account Status</p>
                <h3 class="text-xl font-bold text-green-600">
                    Active
                </h3>
            </div>

        </div>

        <!-- Quick Actions -->
        <div class="bg-white/80 backdrop-blur-xl border border-gray-200
                    rounded-2xl shadow-xl p-8">

            <h2 class="text-xl font-bold text-gray-900 mb-6">
                Quick Actions
            </h2>

            <div class="grid md:grid-cols-3 gap-6">

                <a href="{{ route('designer') }}"
                   class="p-6 rounded-xl border border-gray-200
                          hover:border-cyan-400 hover:shadow-lg transition">
                    <h3 class="font-semibold text-gray-900 mb-2">3D Designer</h3>
                    <p class="text-gray-500 text-sm">
                        Start designing a new pool in 3D
                    </p>
                </a>

                <a href="/#gallery"
                   class="p-6 rounded-xl border border-gray-200
                          hover:border-cyan-400 hover:shadow-lg transition">
                    <h3 class="font-semibold text-gray-900 mb-2">Gallery</h3>
                    <p class="text-gray-500 text-sm">
                        Explore community pool designs
                    </p>
                </a>

                <a href="/pricing"
                   class="p-6 rounded-xl border border-gray-200
                          hover:border-cyan-400 hover:shadow-lg transition">
                    <h3 class="font-semibold text-gray-900 mb-2">Upgrade Plan</h3>
                    <p class="text-gray-500 text-sm">
                        Unlock premium features
                    </p>
                </a>

            </div>
        </div>

    </div>
</div>

@endsection
