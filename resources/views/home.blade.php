@extends('layouts.app')

@section('content')

<section class="relative bg-white overflow-hidden">

    <!-- 🌈 Background Effects -->
    <div class="absolute inset-0 -z-0">

        <!-- Top Center Glow -->
        <div class="absolute top-[-250px] left-1/2 -translate-x-1/2
                    w-[700px] h-[700px]
                    bg-gradient-to-r from-cyan-300/40 to-teal-300/40
                    rounded-full blur-[140px] opacity-70">
        </div>

        <!-- Left Glow -->
        <div class="absolute top-[25%] left-[-200px]
                    w-[500px] h-[500px]
                    bg-gradient-to-br from-cyan-200/40 to-transparent
                    rounded-full blur-[160px] opacity-60">
        </div>

        <!-- Right Glow -->
        <div class="absolute top-[30%] right-[-200px]
                    w-[500px] h-[500px]
                    bg-gradient-to-bl from-teal-200/40 to-transparent
                    rounded-full blur-[160px] opacity-60">
        </div>

        <!-- Subtle Grid Texture (optional premium touch) -->
        <div class="absolute inset-0
                    bg-[radial-gradient(#e5e7eb_1px,transparent_1px)]
                    [background-size:28px_28px]
                    opacity-[0.15]">
        </div>
    </div>

    <!-- 🧠 Hero Content -->
    <div class="container mx-auto px-6 py-32 relative z-10">

        <div class="text-center max-w-5xl mx-auto">

            <!-- Badge -->
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-gray-100 mb-8">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-sparkles w-4 h-4 text-primary"><path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"></path><path d="M20 3v4"></path><path d="M22 5h-4"></path><path d="M4 17v2"></path><path d="M5 18H3"></path></svg>
                <span class="text-sm text-gray-600 font-medium">
                    AI-Powered Pool Design
                </span>
            </div>

            <!-- Heading -->
            <h1 class="font-bold text-5xl md:text-7xl lg:text-8xl leading-tight mb-6 text-gray-900">
                Design Your <br>
                <span class="bg-clip-text text-transparent bg-gradient-to-r from-cyan-500 to-teal-400">
                    Dream Pool
                </span><br>
                in 3D – Instantly
            </h1>

            <!-- Subtext -->
            <p class="text-xl md:text-2xl text-gray-500 mb-12 max-w-3xl mx-auto">
                Customize pool shape, size, color, and style.
                Watch your vision come to life with real-time 3D visualization
                and AI-generated photorealistic renders.
            </p>

            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">

                <a href="{{ auth()->check() ? route('designer') : route('login') }}">
                    <button
                        class="inline-flex items-center gap-2
                               bg-gradient-to-r from-cyan-500 to-teal-400
                               text-white font-bold h-16 px-12 rounded-xl
                               shadow-lg shadow-cyan-400/30
                               hover:shadow-cyan-400/50 hover:scale-105 transition">
                        Start 3D Pool Design
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14"/>
                            <path d="m12 5 7 7-7 7"/>
                        </svg>
                    </button>
                </a>

                <a href="#gallery">
                    <button
                        class="h-16 px-12 rounded-xl border border-gray-300
                               text-gray-700 font-semibold
                               hover:bg-gray-100 transition">
                        View Gallery
                    </button>
                </a>
            </div>

            <!-- Stats -->
            <div class="mt-20 grid grid-cols-3 gap-8 max-w-2xl mx-auto">
                <div class="text-center">
                    <div class="text-3xl md:text-4xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-cyan-500 to-teal-400">
                        10K+
                    </div>
                    <div class="text-sm text-gray-500 mt-1">Pools Designed</div>
                </div>

                <div class="text-center">
                    <div class="text-3xl md:text-4xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-cyan-500 to-teal-400">
                        50+
                    </div>
                    <div class="text-sm text-gray-500 mt-1">Pool Styles</div>
                </div>

                <div class="text-center">
                    <div class="text-3xl md:text-4xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-cyan-500 to-teal-400">
                        4.9★
                    </div>
                    <div class="text-sm text-gray-500 mt-1">User Rating</div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- section-2 -->
<section id="features" class="relative bg-white py-24 overflow-hidden">

    <!-- Soft background glow -->
    <div class="absolute inset-0 -z-0">
        <div class="absolute top-[-180px] left-1/2 -translate-x-1/2
                    w-[600px] h-[600px]
                    bg-gradient-to-r from-cyan-200/40 to-teal-200/40
                    rounded-full blur-[140px] opacity-60"></div>
    </div>

    <div class="container mx-auto px-6 relative z-10">

        <!-- Heading -->
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                Everything You Need to
                <span class="bg-clip-text text-transparent bg-gradient-to-r from-cyan-500 to-teal-400">
                    Design
                </span>
            </h2>
            <p class="text-xl text-gray-500 max-w-2xl mx-auto">
                Powerful tools and features to bring your pool vision to life
            </p>
        </div>

        <!-- Cards -->
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- Card -->
            <div class="feature-card">
                <div class="icon-box">
                    <!-- Box -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/>
                        <path d="m3.3 7 8.7 5 8.7-5"/>
                        <path d="M12 22V12"/>
                    </svg>
                </div>
                <h3>3D Visualization</h3>
                <p>Interactive 3D preview with realistic water effects, lighting, and materials.</p>
            </div>

            <!-- Card -->
            <div class="feature-card">
                <div class="icon-box">
                    <!-- Palette -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="13.5" cy="6.5" r=".5" fill="currentColor"/>
                        <circle cx="17.5" cy="10.5" r=".5" fill="currentColor"/>
                        <circle cx="8.5" cy="7.5" r=".5" fill="currentColor"/>
                        <circle cx="6.5" cy="12.5" r=".5" fill="currentColor"/>
                        <path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.9 0 1.6-.7 1.6-1.6 0-.4-.2-.8-.4-1.1-.3-.3-.4-.7-.4-1.1a1.6 1.6 0 0 1 1.7-1.7h2c3 0 5.5-2.5 5.5-5.6C22 6 17.5 2 12 2z"/>
                    </svg>
                </div>
                <h3>Full Customization</h3>
                <p>Adjust every detail from shape and size to colors, tiles, and water features.</p>
            </div>

            <!-- Card -->
            <div class="feature-card">
                <div class="icon-box">
                    <!-- Sparkles -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9.9 15.5A2 2 0 0 0 8.5 14l-6-1.6 6-1.6A2 2 0 0 0 9.9 8.5l1.6-6 1.6 6a2 2 0 0 0 1.4 1.4l6 1.6-6 1.6a2 2 0 0 0-1.4 1.4l-1.6 6z"/>
                        <path d="M20 3v4"/>
                        <path d="M22 5h-4"/>
                    </svg>
                </div>
                <h3>AI Rendering</h3>
                <p>Generate photorealistic images of your pool design with one click.</p>
            </div>

            <!-- Card -->
            <div class="feature-card">
                <div class="icon-box">
                    <!-- Download -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="7 10 12 15 17 10"/>
                        <line x1="12" y1="15" x2="12" y2="3"/>
                    </svg>
                </div>
                <h3>Export & Share</h3>
                <p>Download high-resolution renders and share with contractors.</p>
            </div>

        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- Card -->
            <div class="feature-card">
                <div class="icon-box">
                    <!-- Box -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-layers w-6 h-6 text-primary"><path d="m12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83Z"></path><path d="m22 17.65-9.17 4.16a2 2 0 0 1-1.66 0L2 17.65"></path><path d="m22 12.65-9.17 4.16a2 2 0 0 1-1.66 0L2 12.65"></path></svg>
                </div>
                <h3>Multiple Styles</h3>
                <p>Choose from modern, luxury, resort, and minimal design presets.</p>
            </div>

            <!-- Card -->
            <div class="feature-card">
                <div class="icon-box">
                    <!-- Palette -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-zap w-6 h-6 text-primary"><path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"></path></svg>
                </div>
                <h3>Instant Preview</h3>
                <p>See changes in real-time as you customize your pool design.</p>
            </div>

            <!-- Card -->
            <div class="feature-card">
                <div class="icon-box">
                    <!-- Sparkles -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-sun w-6 h-6 text-primary"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2"></path><path d="M12 20v2"></path><path d="m4.93 4.93 1.41 1.41"></path><path d="m17.66 17.66 1.41 1.41"></path><path d="M2 12h2"></path><path d="M20 12h2"></path><path d="m6.34 17.66-1.41 1.41"></path><path d="m19.07 4.93-1.41 1.41"></path></svg>
                </div>
                <h3>Lighting Presets</h3>
                <p>Preview your pool in daylight, sunset, or with underwater lighting.</p>
            </div>

            <!-- Card -->
            <div class="feature-card">
                <div class="icon-box">
                    <!-- Download -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-droplets w-6 h-6 text-primary"><path d="M7 16.3c2.2 0 4-1.83 4-4.05 0-1.16-.57-2.26-1.71-3.19S7.29 6.75 7 5.3c-.29 1.45-1.14 2.84-2.29 3.76S3 11.1 3 12.25c0 2.22 1.8 4.05 4 4.05z"></path><path d="M12.56 6.6A10.97 10.97 0 0 0 14 3.02c.5 2.5 2 4.9 4 6.5s3 3.5 3 5.5a6.98 6.98 0 0 1-11.91 4.97"></path></svg>
                </div>
                <h3>Water Features</h3>
                <p>Add fountains, jets, and infinity edges to enhance your design.</p>
            </div>

        </div>
    </div>
</section>

<!-- How it Works Section -->
 <section class="py-24 relative overflow-hidden bg-white">

    <!-- 🌈 Background glow -->
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute -top-48 left-1/2 -translate-x-1/2
                    w-[900px] h-[900px]
                    bg-gradient-to-r from-cyan-300/30 to-teal-300/30
                    rounded-full blur-[180px]"></div>

        <div class="absolute top-1/3 left-1/4
                    w-96 h-96 bg-cyan-300/20
                    rounded-full blur-3xl"></div>

        <div class="absolute bottom-1/4 right-1/4
                    w-80 h-80 bg-teal-300/20
                    rounded-full blur-3xl"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10">

        <!-- Heading -->
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold mb-4 text-gray-900">
                How It <span class="bg-clip-text text-transparent bg-gradient-to-r from-cyan-500 to-teal-400">Works</span>
            </h2>
            <p class="text-xl text-gray-500 max-w-2xl mx-auto">
                From concept to visualization in four simple steps
            </p>
        </div>

        <!-- Connector line -->
        <div class="relative">
            <div class="hidden lg:block absolute top-1/2 left-0 right-0 h-0.5
                        bg-gradient-to-r from-transparent via-cyan-400/40 to-transparent
                        -translate-y-1/2"></div>

            <!-- Steps -->
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">

                <!-- Step 1 -->
                <div class="relative">
                    <div class="bg-white/80 backdrop-blur-xl border border-gray-200
                                rounded-2xl shadow-xl p-8 text-center h-full">

                        <div class="absolute -top-4 left-1/2 -translate-x-1/2
                                    w-8 h-8 rounded-full
                                    bg-gradient-to-r from-cyan-500 to-teal-400
                                    text-white font-bold flex items-center justify-center text-sm">
                            1
                        </div>

                        <div class="w-16 h-16 mx-auto rounded-2xl
                                    bg-gradient-to-br from-cyan-100 to-teal-100
                                    flex items-center justify-center mb-6 mt-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-settings w-8 h-8 text-primary"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        </div>

                        <h3 class="font-semibold text-xl mb-3 text-gray-900">Customize</h3>
                        <p class="text-gray-500">
                            Select pool shape, dimensions, colors, and style preferences
                        </p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="relative">
                    <div class="bg-white/80 backdrop-blur-xl border border-gray-200
                                rounded-2xl shadow-xl p-8 text-center h-full">

                        <div class="absolute -top-4 left-1/2 -translate-x-1/2
                                    w-8 h-8 rounded-full
                                    bg-gradient-to-r from-cyan-500 to-teal-400
                                    text-white font-bold flex items-center justify-center text-sm">
                            2
                        </div>

                        <div class="w-16 h-16 mx-auto rounded-2xl
                                    bg-gradient-to-br from-cyan-100 to-teal-100
                                    flex items-center justify-center mb-6 mt-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-eye w-8 h-8 text-primary"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        </div>

                        <h3 class="font-semibold text-xl mb-3 text-gray-900">Preview in 3D</h3>
                        <p class="text-gray-500">
                            Interact with your design in real-time 3D visualization
                        </p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="relative">
                    <div class="bg-white/80 backdrop-blur-xl border border-gray-200
                                rounded-2xl shadow-xl p-8 text-center h-full">

                        <div class="absolute -top-4 left-1/2 -translate-x-1/2
                                    w-8 h-8 rounded-full
                                    bg-gradient-to-r from-cyan-500 to-teal-400
                                    text-white font-bold flex items-center justify-center text-sm">
                            3
                        </div>

                        <div class="w-16 h-16 mx-auto rounded-2xl
                                    bg-gradient-to-br from-cyan-100 to-teal-100
                                    flex items-center justify-center mb-6 mt-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-sparkles w-8 h-8 text-primary"><path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"></path><path d="M20 3v4"></path><path d="M22 5h-4"></path><path d="M4 17v2"></path><path d="M5 18H3"></path></svg>
                        </div>

                        <h3 class="font-semibold text-xl mb-3 text-gray-900">Generate</h3>
                        <p class="text-gray-500">
                            Create AI-powered photorealistic renders of your pool
                        </p>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="relative">
                    <div class="bg-white/80 backdrop-blur-xl border border-gray-200
                                rounded-2xl shadow-xl p-8 text-center h-full">

                        <div class="absolute -top-4 left-1/2 -translate-x-1/2
                                    w-8 h-8 rounded-full
                                    bg-gradient-to-r from-cyan-500 to-teal-400
                                    text-white font-bold flex items-center justify-center text-sm">
                            4
                        </div>

                        <div class="w-16 h-16 mx-auto rounded-2xl
                                    bg-gradient-to-br from-cyan-100 to-teal-100
                                    flex items-center justify-center mb-6 mt-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-download w-8 h-8 text-primary"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" x2="12" y1="15" y2="3"></line></svg>
                        </div>

                        <h3 class="font-semibold text-xl mb-3 text-gray-900">Download</h3>
                        <p class="text-gray-500">
                            Export high-resolution images and share with contractors
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- Inspiring Designs -->
<section id="gallery" class="py-24 relative bg-white overflow-hidden">

    <!-- 🌈 Soft glow on white background -->
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute -top-40 left-1/2 -translate-x-1/2
                    w-[900px] h-[900px]
                    bg-gradient-to-r from-cyan-300/25 to-teal-300/25
                    rounded-full blur-[160px]"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10">

        <!-- Heading -->
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold mb-4 text-gray-900">
                <span class="bg-clip-text text-transparent bg-gradient-to-r from-cyan-500 to-teal-400">
                    Inspiring
                </span>
                Designs
            </h2>
            <p class="text-xl text-gray-500 max-w-2xl mx-auto">
                Browse our gallery of stunning pool designs created with PoolVision
            </p>
        </div>

        <!-- Gallery Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">

            <!-- CARD -->
            <div class="group relative overflow-hidden rounded-2xl aspect-[4/3]
                        bg-gradient-to-br from-[#1f3f46] to-[#0b161a]
                        border border-white/10 shadow-xl">

                <!-- Center icon -->
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="text-center">
                        <div class="w-20 h-20 mx-auto rounded-full
                                    bg-cyan-500/20 flex items-center justify-center mb-4">
                            <span class="text-4xl">🏊</span>
                        </div>
                        <p class="text-gray-300 text-sm">Modern</p>
                    </div>
                </div>

                <!-- Title -->
                <div class="absolute bottom-0 left-0 right-0 p-4
                            bg-gradient-to-t from-black/70 to-transparent">
                    <h3 class="font-semibold text-white">
                        Modern Infinity Pool
                    </h3>
                </div>

                <!-- Hover CTA -->
                <div class="absolute inset-0 bg-cyan-500/20 opacity-0
                            group-hover:opacity-100 transition
                            flex items-center justify-center">
                    <a href="/designer">
                        <button
                            class="bg-gradient-to-r from-cyan-500 to-teal-400
                                   text-white font-semibold px-6 py-2 rounded-lg
                                   shadow-lg hover:scale-105 transition">
                            Use Template
                        </button>
                    </a>
                </div>
            </div>

            <!-- COPY SAME CARD (change text only) -->
            <div class="group relative overflow-hidden rounded-2xl aspect-[4/3]
                        bg-gradient-to-br from-[#1f3f46] to-[#0b161a]
                        border border-white/10 shadow-xl">
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="text-center">
                        <div class="w-20 h-20 mx-auto rounded-full bg-cyan-500/20
                                    flex items-center justify-center mb-4">
                            <span class="text-4xl">🏊</span>
                        </div>
                        <p class="text-gray-300 text-sm">Luxury</p>
                    </div>
                </div>
                <div class="absolute bottom-0 left-0 right-0 p-4
                            bg-gradient-to-t from-black/70 to-transparent">
                    <h3 class="font-semibold text-white">Luxury Resort Pool</h3>
                </div>
                <div class="absolute inset-0 bg-cyan-500/20 opacity-0
                            group-hover:opacity-100 transition
                            flex items-center justify-center">
                    <a href="/designer">
                        <button class="bg-gradient-to-r from-cyan-500 to-teal-400
                                       text-white font-semibold px-6 py-2 rounded-lg">
                            Use Template
                        </button>
                    </a>
                </div>
            </div>            <div class="group relative overflow-hidden rounded-2xl aspect-[4/3]
                        bg-gradient-to-br from-[#1f3f46] to-[#0b161a]
                        border border-white/10 shadow-xl">
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="text-center">
                        <div class="w-20 h-20 mx-auto rounded-full bg-cyan-500/20
                                    flex items-center justify-center mb-4">
                            <span class="text-4xl">🏊</span>
                        </div>
                        <p class="text-gray-300 text-sm">Resost</p>
                    </div>
                </div>
                <div class="absolute bottom-0 left-0 right-0 p-4
                            bg-gradient-to-t from-black/70 to-transparent">
                    <h3 class="font-semibold text-white">Villa Garden Pool</h3>
                </div>
                <div class="absolute inset-0 bg-cyan-500/20 opacity-0
                            group-hover:opacity-100 transition
                            flex items-center justify-center">
                    <a href="/designer">
                        <button class="bg-gradient-to-r from-cyan-500 to-teal-400
                                       text-white font-semibold px-6 py-2 rounded-lg">
                            Use Template
                        </button>
                    </a>
                </div>
            </div>

            <!-- Repeat for other cards -->
            <!-- Villa Garden / Minimal / Freeform / Rooftop -->
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">

            <!-- CARD -->
            <div class="group relative overflow-hidden rounded-2xl aspect-[4/3]
                        bg-gradient-to-br from-[#1f3f46] to-[#0b161a]
                        border border-white/10 shadow-xl">

                <!-- Center icon -->
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="text-center">
                        <div class="w-20 h-20 mx-auto rounded-full
                                    bg-cyan-500/20 flex items-center justify-center mb-4">
                            <span class="text-4xl">🏊</span>
                        </div>
                        <p class="text-gray-300 text-sm">Minimal</p>
                    </div>
                </div>

                <!-- Title -->
                <div class="absolute bottom-0 left-0 right-0 p-4
                            bg-gradient-to-t from-black/70 to-transparent">
                    <h3 class="font-semibold text-white">
                        Minimal Deck Pool
                    </h3>
                </div>

                <!-- Hover CTA -->
                <div class="absolute inset-0 bg-cyan-500/20 opacity-0
                            group-hover:opacity-100 transition
                            flex items-center justify-center">
                    <a href="/designer">
                        <button
                            class="bg-gradient-to-r from-cyan-500 to-teal-400
                                   text-white font-semibold px-6 py-2 rounded-lg
                                   shadow-lg hover:scale-105 transition">
                            Use Template
                        </button>
                    </a>
                </div>
            </div>

            <!-- COPY SAME CARD (change text only) -->
            <div class="group relative overflow-hidden rounded-2xl aspect-[4/3]
                        bg-gradient-to-br from-[#1f3f46] to-[#0b161a]
                        border border-white/10 shadow-xl">
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="text-center">
                        <div class="w-20 h-20 mx-auto rounded-full bg-cyan-500/20
                                    flex items-center justify-center mb-4">
                            <span class="text-4xl">🏊</span>
                        </div>
                        <p class="text-gray-300 text-sm">Luxury</p>
                    </div>
                </div>
                <div class="absolute bottom-0 left-0 right-0 p-4
                            bg-gradient-to-t from-black/70 to-transparent">
                    <h3 class="font-semibold text-white">Freeform Paradise</h3>
                </div>
                <div class="absolute inset-0 bg-cyan-500/20 opacity-0
                            group-hover:opacity-100 transition
                            flex items-center justify-center">
                    <a href="/designer">
                        <button class="bg-gradient-to-r from-cyan-500 to-teal-400
                                       text-white font-semibold px-6 py-2 rounded-lg">
                            Use Template
                        </button>
                    </a>
                </div>
            </div>            <div class="group relative overflow-hidden rounded-2xl aspect-[4/3]
                        bg-gradient-to-br from-[#1f3f46] to-[#0b161a]
                        border border-white/10 shadow-xl">
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="text-center">
                        <div class="w-20 h-20 mx-auto rounded-full bg-cyan-500/20
                                    flex items-center justify-center mb-4">
                            <span class="text-4xl">🏊</span>
                        </div>
                        <p class="text-gray-300 text-sm">Modern</p>
                    </div>
                </div>
                <div class="absolute bottom-0 left-0 right-0 p-4
                            bg-gradient-to-t from-black/70 to-transparent">
                    <h3 class="font-semibold text-white">Rooftop Urban Pool</h3>
                </div>
                <div class="absolute inset-0 bg-cyan-500/20 opacity-0
                            group-hover:opacity-100 transition
                            flex items-center justify-center">
                    <a href="/designer">
                        <button class="bg-gradient-to-r from-cyan-500 to-teal-400
                                       text-white font-semibold px-6 py-2 rounded-lg">
                            Use Template
                        </button>
                    </a>
                </div>
            </div>

            <!-- Repeat for other cards -->
            <!-- Villa Garden / Minimal / Freeform / Rooftop -->
        </div>

        <!-- CTA -->
        <div class="text-center">
            <a href="/designer">
                <button
                    class="border border-gray-300 bg-white
                           hover:bg-gray-50 hover:border-cyan-400
                           text-gray-900 font-semibold
                           h-14 px-10 rounded-xl
                           transition">
                    Create Your Own Design
                </button>
            </a>
        </div>
    </div>
</section>

<!-- section -->
 <section class="py-24 relative bg-white overflow-hidden">

    <!-- 🌈 Soft background glow -->
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute -top-40 left-1/2 -translate-x-1/2
                    w-[900px] h-[900px]
                    bg-gradient-to-r from-cyan-300/25 to-teal-300/25
                    rounded-full blur-[160px]"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10">

        <!-- Heading -->
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold mb-4 text-gray-900">
                Built For
                <span class="bg-clip-text text-transparent bg-gradient-to-r from-cyan-500 to-teal-400">
                    Everyone
                </span>
            </h2>
            <p class="text-xl text-gray-500 max-w-2xl mx-auto">
                Whether you're dreaming or designing, PoolVision helps you visualize
            </p>
        </div>

        <!-- Cards -->
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- Homeowners -->
            <div class="group bg-gradient-to-br from-[#1a2327] to-[#0b1215]
                        border border-white/10 rounded-2xl p-8 text-center
                        shadow-xl hover:border-cyan-400/40 transition">
                <div class="w-20 h-20 mx-auto rounded-2xl
                            bg-gradient-to-br from-blue-500/25 to-cyan-500/25
                            flex items-center justify-center mb-6
                            group-hover:scale-110 transition">
                    <!-- icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-house w-10 h-10 text-foreground"><path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"></path><path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path></svg>
                </div>
                <h3 class="text-white text-xl font-semibold mb-3">Homeowners</h3>
                <p class="text-gray-400">
                    Visualize your dream backyard pool before making any decisions.
                </p>
            </div>

            <!-- Architects -->
            <div class="group bg-gradient-to-br from-[#1a2327] to-[#0b1215]
                        border border-white/10 rounded-2xl p-8 text-center
                        shadow-xl hover:border-purple-400/40 transition">
                <div class="w-20 h-20 mx-auto rounded-2xl
                            bg-gradient-to-br from-purple-500/25 to-pink-500/25
                            flex items-center justify-center mb-6
                            group-hover:scale-110 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-building2 w-10 h-10 text-foreground"><path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"></path><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"></path><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"></path><path d="M10 6h4"></path><path d="M10 10h4"></path><path d="M10 14h4"></path><path d="M10 18h4"></path></svg>
                </div>
                <h3 class="text-white text-xl font-semibold mb-3">Architects</h3>
                <p class="text-gray-400">
                    Present stunning pool concepts to clients with photorealistic renders.
                </p>
            </div>

            <!-- Pool Builders -->
            <div class="group bg-gradient-to-br from-[#1a2327] to-[#0b1215]
                        border border-white/10 rounded-2xl p-8 text-center
                        shadow-xl hover:border-orange-400/40 transition">
                <div class="w-20 h-20 mx-auto rounded-2xl
                            bg-gradient-to-br from-orange-500/25 to-yellow-500/25
                            flex items-center justify-center mb-6
                            group-hover:scale-110 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-wrench w-10 h-10 text-foreground"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>
                </div>
                <h3 class="text-white text-xl font-semibold mb-3">Pool Builders</h3>
                <p class="text-gray-400">
                    Streamline project planning with accurate 3D visualizations.
                </p>
            </div>

            <!-- Designers -->
            <div class="group bg-gradient-to-br from-[#1a2327] to-[#0b1215]
                        border border-white/10 rounded-2xl p-8 text-center
                        shadow-xl hover:border-teal-400/40 transition">
                <div class="w-20 h-20 mx-auto rounded-2xl
                            bg-gradient-to-br from-green-500/25 to-teal-500/25
                            flex items-center justify-center mb-6
                            group-hover:scale-110 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-palette w-10 h-10 text-foreground"><circle cx="13.5" cy="6.5" r=".5" fill="currentColor"></circle><circle cx="17.5" cy="10.5" r=".5" fill="currentColor"></circle><circle cx="8.5" cy="7.5" r=".5" fill="currentColor"></circle><circle cx="6.5" cy="12.5" r=".5" fill="currentColor"></circle><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z"></path></svg>
                </div>
                <h3 class="text-white text-xl font-semibold mb-3">Designers</h3>
                <p class="text-gray-400">
                    Experiment with unlimited design variations in real-time.
                </p>
            </div>

        </div>
    </div>
</section>
<!-- pricing -->
<section id="pricing" class="py-24 bg-white relative overflow-hidden">

    <!-- soft glow -->
    <div class="absolute -top-64 left-1/2 -translate-x-1/2
                w-[900px] h-[900px]
                bg-gradient-to-r from-cyan-300/30 to-teal-300/30
                blur-[180px] rounded-full"></div>

    <div class="container mx-auto px-4 relative z-10">

        <!-- Heading -->
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                Simple, Transparent
                <span class="bg-clip-text text-transparent bg-gradient-to-r from-cyan-500 to-teal-400">
                    Pricing
                </span>
            </h2>
            <p class="text-xl text-gray-500 max-w-2xl mx-auto">
                Choose the plan that fits your needs. Upgrade or downgrade anytime.
            </p>
        </div>

        <!-- Pricing Cards -->
        <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">

@foreach($plans as $plan)

<div
    @class([
        'rounded-2xl p-8 text-white shadow-xl',
        'relative bg-gradient-to-br from-[#162a30] to-[#0b1215] border border-cyan-400/50 ring-2 ring-cyan-400/30 scale-105'
            => $plan->tag === 'most_popular',
        'bg-gradient-to-br from-[#1a2327] to-[#0b1215] border border-white/10'
            => $plan->tag !== 'most_popular',
    ])
>

    {{-- Most Popular Badge --}}
    @if($plan->tag === 'most_popular')
        <span class="absolute -top-4 left-1/2 -translate-x-1/2
                     bg-cyan-500 text-black text-sm px-4 py-1
                     rounded-full font-semibold">
            Most Popular
        </span>
    @endif

    <h3 class="text-2xl font-bold mb-2">{{ $plan->name }}</h3>

    <div class="flex items-end gap-1 mb-2">
        <span class="text-4xl font-bold">${{ $plan->price }}</span>
        <span class="text-gray-400">/{{ $plan->billing }}</span>
    </div>

    <p class="text-gray-400 mb-6">
        @if($plan->name === 'Free')
            Perfect for trying out PoolVision
        @elseif($plan->name === 'Pro')
            For serious pool enthusiasts
        @else
            For professionals & teams
        @endif
    </p>

    <ul class="space-y-3 mb-8 text-gray-300">
        @foreach($plan->features as $feature)
            <li class="flex items-start gap-2">
                ✔ {{ $feature }}
            </li>
        @endforeach
    </ul>

    @if($plan->name === 'Pro')
        <button class="w-full h-12 rounded-xl
                       bg-gradient-to-r from-cyan-500 to-teal-400
                       text-black font-bold hover:opacity-90 transition">
            Start Pro Trial
        </button>
    @elseif($plan->name === 'Business')
        <button class="w-full h-12 rounded-xl border border-white/20 hover:bg-white/10 transition">
            Contact Sales
        </button>
    @else
        <button class="w-full h-12 rounded-xl border border-white/20 hover:bg-white/10 transition">
            Get Started
        </button>
    @endif

</div>

@endforeach
</div>

    </div>
</section>
<!-- before footer -->
 <section class="py-24 bg-white relative overflow-hidden">

    <!-- soft teal glow on white -->
    <div class="absolute -top-64 left-1/2 -translate-x-1/2
                w-[900px] h-[900px]
                bg-gradient-to-r from-cyan-300/30 to-teal-300/30
                blur-[200px] rounded-full"></div>

    <div class="container mx-auto px-4 relative z-10">

        <!-- Glass CTA Card -->
        <div
            class="max-w-4xl mx-auto text-center
                   bg-gradient-to-br from-[#1c3a40] to-[#0b1c20]
                   border border-white/10
                   rounded-3xl
                   p-12 md:p-20
                   shadow-2xl
                   backdrop-blur-xl">

            <!-- Heading -->
            <h2 class="text-4xl md:text-6xl font-bold text-white mb-6">
                Create Your Pool in
                <span class="bg-clip-text text-transparent
                             bg-gradient-to-r from-cyan-400 to-teal-300">
                    3D Now
                </span>
            </h2>

            <!-- Sub text -->
            <p class="text-lg md:text-xl text-gray-300 mb-10 max-w-2xl mx-auto">
                Join thousands of homeowners and professionals who are designing
                stunning pools with PoolVision. Start for free, no credit card required.
            </p>

            <!-- Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">

                <!-- Primary -->
                <a href="/designer">
                    <button
                        class="h-16 px-12 rounded-xl
                               bg-gradient-to-r from-cyan-500 to-teal-400
                               text-black font-bold text-lg
                               shadow-xl shadow-cyan-500/30
                               hover:shadow-cyan-500/50
                               hover:scale-105 transition
                               flex items-center gap-2">
                        Start Designing Free
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14"/>
                            <path d="m12 5 7 7-7 7"/>
                        </svg>
                    </button>
                </a>

                <!-- Secondary -->
                <a href="#pricing">
                    <button
                        class="h-16 px-12 rounded-xl
                               bg-white/10 backdrop-blur
                               border border-white/20
                               text-white font-semibold text-lg
                               hover:bg-white/20 transition">
                        View Pricing
                    </button>
                </a>

            </div>
        </div>
    </div>
</section>

@include('components.footer')

@endsection
