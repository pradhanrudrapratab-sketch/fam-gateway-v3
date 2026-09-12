<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'FamAPI') }} - Authentication</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:300,400,600,700,800,900&display=swap" rel="stylesheet" />
        <link href="https://fonts.bunny.net/css?family=space-mono:400,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body { font-family: 'Outfit', sans-serif; background-color: #050505; color: #ffffff; }
            .font-mono { font-family: 'Space Mono', monospace; }
            .bg-mesh {
                background-color: #050505;
                background-image: 
                    radial-gradient(at 0% 0%, rgba(245, 158, 11, 0.15) 0px, transparent 50%),
                    radial-gradient(at 100% 100%, rgba(245, 158, 11, 0.1) 0px, transparent 50%),
                    radial-gradient(at 50% 50%, rgba(0, 0, 0, 1) 0px, transparent 100%);
                background-attachment: fixed;
            }
            .form-input {
                background-color: rgba(255, 255, 255, 0.03) !important;
                border: 1px solid rgba(255, 255, 255, 0.08) !important;
                color: white !important;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06) !important;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            }
            .form-input:focus, .form-input:hover {
                background-color: rgba(255, 255, 255, 0.05) !important;
                border-color: rgba(245, 158, 11, 0.5) !important;
            }
            .form-input:focus {
                box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.15), 0 0 20px rgba(245, 158, 11, 0.1) !important;
            }
            
            @keyframes blob {
                0% { transform: translate(0px, 0px) scale(1); }
                33% { transform: translate(30px, -50px) scale(1.1); }
                66% { transform: translate(-20px, 20px) scale(0.9); }
                100% { transform: translate(0px, 0px) scale(1); }
            }
            .animate-blob {
                animation: blob 7s infinite;
            }
            .animation-delay-2000 {
                animation-delay: 2s;
            }
            .animation-delay-4000 {
                animation-delay: 4s;
            }
        </style>
    </head>
    <body class="antialiased selection:bg-amber-500/30 selection:text-white bg-mesh h-screen w-screen flex relative overflow-hidden">
        
        <!-- Left Side: Image & Brand (hidden on mobile) -->
        <div class="hidden lg:flex lg:w-1/2 relative flex-col justify-between p-12 h-full">
            <!-- Background Image with smooth animation -->
            <div class="absolute inset-0 z-0">
                <img src="/images/auth-bg.png" alt="Background" class="w-full h-full object-cover opacity-70" style="animation: pulse 10s cubic-bezier(0.4, 0, 0.6, 1) infinite;">
                <div class="absolute inset-0 bg-gradient-to-r from-transparent to-[#050505]"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-[#050505] via-transparent to-transparent"></div>
            </div>

            <!-- Content overlay on left side -->
            <div class="relative z-10">
                <a href="/" class="flex items-center gap-1 group mb-8">
                    <span class="text-4xl font-black tracking-tighter text-white">
                        FAM<em class="text-amber-500 not-italic">API</em>
                    </span>
                </a>
            </div>
            
            <div class="relative z-10 mt-auto max-w-md">
                <h2 class="text-4xl font-black text-white mb-4 leading-tight">The ultimate payment gateway for developers.</h2>
                <p class="text-slate-400 text-lg">Integrate seamless IMAP-based payment detection into your applications in minutes.</p>
            </div>
        </div>

        <!-- Right Side: Form Container -->
        <div class="w-full lg:w-1/2 h-full overflow-y-auto flex flex-col relative z-10 bg-transparent p-6 sm:p-12">
            
            <div class="m-auto w-full max-w-md flex flex-col relative">
                <!-- Animated Background Orbs for the right side -->
                <div class="absolute top-0 -left-4 w-72 h-72 bg-amber-500/10 rounded-full mix-blend-screen filter blur-[100px] opacity-70 animate-blob pointer-events-none"></div>
                <div class="absolute top-0 -right-4 w-72 h-72 bg-rose-500/10 rounded-full mix-blend-screen filter blur-[100px] opacity-70 animate-blob animation-delay-2000 pointer-events-none"></div>

                <!-- Back to home -->
                <div class="mb-8 flex justify-end">
                    <a href="/" class="flex items-center gap-2 text-sm font-semibold text-slate-400 hover:text-white transition-colors group z-20">
                        <svg class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Back to Home
                    </a>
                </div>

                <!-- Logo for mobile only -->
                <div class="lg:hidden w-full text-center mb-8">
                    <a href="/" class="inline-flex items-center gap-1 group justify-center">
                        <span class="text-3xl font-black tracking-tighter text-white">
                            FAM<em class="text-amber-500 not-italic">API</em>
                        </span>
                    </a>
                </div>

                <!-- The Form Box -->
                <div class="w-full bg-[#0a0a0a]/60 backdrop-blur-2xl border border-white/10 p-8 sm:rounded-[2rem] rounded-xl shadow-[0_8px_32px_rgba(0,0,0,0.5)] relative z-10">
                    {{ $slot }}
                </div>

                <div class="mt-8 text-center text-xs text-slate-500 font-medium z-10">
                    &copy; {{ date('Y') }} FamAPI. All rights reserved.
                </div>
            </div>
        </div>
    </body>
</html>
