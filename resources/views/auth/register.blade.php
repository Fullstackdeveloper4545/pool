@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-white flex items-center justify-center relative overflow-hidden">

    <!-- 🌈 Background Glow Effects -->
    <div class="absolute inset-0 pointer-events-none">
        <!-- Top glow -->
        <div class="absolute -top-40 left-1/2 -translate-x-1/2
                    w-[700px] h-[700px]
                    bg-gradient-to-r from-cyan-300/40 to-teal-300/40
                    rounded-full blur-[160px] opacity-70"></div>

        <!-- Left glow -->
        <div class="absolute top-1/3 left-1/4
                    w-96 h-96 bg-cyan-300/30
                    rounded-full blur-3xl"></div>

        <!-- Right glow -->
        <div class="absolute bottom-1/4 right-1/4
                    w-80 h-80 bg-teal-300/30
                    rounded-full blur-3xl"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-md mx-auto">

            <!-- Back to home -->
            <a href="{{ route('app') }}"
               class="inline-flex items-center gap-2 text-gray-500 hover:text-gray-900 mb-8">
                ← Back to home
            </a>

            <!-- Card -->
            <div class="bg-white/80 backdrop-blur-xl
                        border border-gray-200
                        rounded-2xl shadow-2xl p-8">

                <!-- Logo -->
                <div class="flex items-center gap-2 justify-center mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-cyan-500"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M2 6c.6.5 1.2 1 2.5 1C7 7 7 5 9.5 5c2.6 0 2.4 2 5 2
                                 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/>
                        <path d="M2 12c.6.5 1.2 1 2.5 1
                                 2.5 0 2.5-2 5-2 2.6 0 2.4 2 5 2
                                 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/>
                        <path d="M2 18c.6.5 1.2 1 2.5 1
                                 2.5 0 2.5-2 5-2 2.6 0 2.4 2 5 2
                                 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/>
                    </svg>
                    <span class="text-2xl font-bold text-gray-900">PoolVision</span>
                </div>

                <h1 class="text-2xl font-bold text-center mb-2 text-gray-900">
                    Create your account
                </h1>
                <p class="text-gray-500 text-center mb-8">
                    Start designing your dream pool
                </p>

                <!-- Form -->
                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <!-- Name -->
                    <div>
                        <label class="text-sm font-medium text-gray-700">Full Name</label>
                        <div class="relative mt-1">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-muted-foreground"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                            </span>
                            <input type="text" name="name" required
                                   class="w-full h-11 rounded-lg border border-gray-300
                                          pl-10 pr-4 bg-gray-50
                                          focus:ring-2 focus:ring-cyan-400 focus:outline-none"
                                   placeholder="John Doe">
                        </div>
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="text-sm font-medium text-gray-700">Email</label>
                        <div class="relative mt-1">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-muted-foreground"><rect width="20" height="16" x="2" y="4" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg>
                            </span>
                            <input type="email" name="email" required
                                   class="w-full h-11 rounded-lg border border-gray-300
                                          pl-10 pr-4 bg-gray-50
                                          focus:ring-2 focus:ring-cyan-400 focus:outline-none"
                                   placeholder="you@example.com">
                        </div>
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="text-sm font-medium text-gray-700">Password</label>
                        <div class="relative mt-1">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-lock absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-muted-foreground"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                            </span>
                            <input type="password" name="password" required
                                   class="w-full h-11 rounded-lg border border-gray-300
                                          pl-10 pr-4 bg-gray-50
                                          focus:ring-2 focus:ring-cyan-400 focus:outline-none"
                                   placeholder="••••••••">
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label class="text-sm font-medium text-gray-700">Confirm Password</label>
                        <div class="relative mt-1">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-lock absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-muted-foreground"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                            </span>
                            <input type="password" name="password_confirmation" required
                                   class="w-full h-11 rounded-lg border border-gray-300
                                          pl-10 pr-4 bg-gray-50
                                          focus:ring-2 focus:ring-cyan-400 focus:outline-none"
                                   placeholder="••••••••">
                        </div>
                    </div>

                    <!-- Submit -->
                    <button type="submit"
                            class="w-full h-14 rounded-xl
                                   bg-gradient-to-r from-cyan-500 to-teal-400
                                   text-white font-bold text-lg
                                   shadow-lg shadow-cyan-400/30
                                   hover:shadow-cyan-400/50 hover:scale-105 transition">
                        Create Account
                    </button>
                </form>

                <p class="text-center text-gray-500 mt-6">
                    Already have an account?
                    <a href="{{ route('login') }}"
                       class="text-cyan-500 font-semibold hover:underline">
                        Sign in
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
