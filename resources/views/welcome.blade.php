<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $cms['header.brand_name'] }} — Payment Gateway</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=outfit:300,400,600,700,800,900&display=swap" rel="stylesheet" />
    <link href="https://fonts.bunny.net/css?family=space-mono:400,700&display=swap" rel="stylesheet" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #050505; color: #ffffff; }
        .font-mono { font-family: 'Space Mono', monospace; }
        .bg-mesh {
            background-image: radial-gradient(at 0% 0%, hsla(38,100%,50%,0.1) 0px, transparent 50%),
                              radial-gradient(at 100% 0%, hsla(0,0%,15%,1) 0px, transparent 50%);
        }
    </style>
</head>
<body class="antialiased selection:bg-amber-500/30 selection:text-white min-h-screen flex flex-col bg-mesh">

    <!-- Navbar -->
    <nav class="fixed top-0 w-full z-50 bg-black/60 backdrop-blur-xl border-b border-white/10 transition-all">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-2 group min-w-0">
                @if(!empty($cms['header.logo_url']))
                    <img src="{{ $cms['header.logo_url'] }}" alt="{{ $cms['header.brand_name'] }}" class="w-9 h-9 rounded-xl object-cover border border-white/10">
                @endif
                <span class="text-2xl font-black tracking-tighter text-white truncate">{{ $cms['header.brand_name'] }}</span>
            </a>
            
            <div class="hidden md:flex gap-8 items-center text-sm font-semibold text-slate-300">
                @foreach($navigation as $item)
                    <a href="{{ $item['url'] }}" class="hover:text-white transition-colors">{{ $item['label'] }}</a>
                @endforeach
            </div>
            
            <div class="flex gap-4 items-center">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-sm font-bold text-white hover:text-amber-400 transition-colors">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-bold text-slate-300 hover:text-white transition-colors hidden sm:block">Login</a>
                        @if (Route::has('register'))
                            <a href="{{ $cms['header.cta_url'] }}" class="text-sm font-extrabold bg-amber-500 text-black px-6 py-2.5 rounded-full hover:bg-amber-400 hover:-translate-y-0.5 transition-all shadow-[0_0_20px_rgba(245,158,11,0.3)]">
                                {{ $cms['header.cta_text'] }}
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <main class="relative pt-32 pb-24 px-6 lg:pt-48 lg:pb-32 overflow-hidden">
        <div class="max-w-7xl mx-auto grid lg:grid-cols-2 gap-16 items-center relative z-10" data-aos="fade-up">
            
            <!-- Hero Content -->
            <div class="space-y-8 text-center lg:text-left">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-amber-500/30 bg-amber-500/10 text-amber-500 text-xs font-bold uppercase tracking-widest backdrop-blur-sm shadow-[0_0_15px_rgba(245,158,11,0.15)]">
                    <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                    {{ $cms['header.badge'] }}
                </div>
                
                <h1 class="text-5xl lg:text-[5.5rem] font-black tracking-tight text-white leading-[1.05]">
                    The <span class="text-amber-500">100% Free</span><br/>FamPay API.
                </h1>
                
                <p class="text-lg text-slate-400 max-w-lg mx-auto lg:mx-0 leading-relaxed font-medium">
                    Create a FamPay payment link, show a UPI QR, and know exactly when the money arrives. FamAPI gives you a simple path from checkout to confirmation.
                </p>
                
                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-4">
                    <a href="{{ route('register') }}" class="w-full sm:w-auto px-8 py-4 bg-amber-500 hover:bg-amber-400 text-black font-extrabold rounded-full transition-all text-base flex items-center justify-center gap-2 shadow-[0_10px_30px_rgba(245,158,11,0.3)] hover:-translate-y-1">
                        Open Account &rarr;
                    </a>
                    <a href="#" class="w-full sm:w-auto px-8 py-4 bg-transparent text-white font-bold rounded-full hover:bg-white/5 transition-all text-base flex items-center justify-center gap-2 border-2 border-white/20 hover:border-amber-500/50">
                        Read Docs
                    </a>
                </div>
            </div>

            <!-- Hero Graphic: Code Window & Phone Mockup -->
            <div class="relative w-full max-w-lg mx-auto lg:max-w-none hidden sm:block perspective-1000">
                
                <!-- Glow behind -->
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-amber-500/20 rounded-full blur-[100px] pointer-events-none"></div>

                <!-- Code Window -->
                <div class="bg-[#121212] rounded-2xl border border-white/10 shadow-[0_30px_60px_rgba(0,0,0,0.8)] overflow-hidden transform rotate-y-[-10deg] rotate-z-[2deg] hover:rotate-0 transition-transform duration-700">
                    <div class="bg-[#1c1c1c] px-4 py-3 flex items-center gap-2 border-b border-white/5">
                        <div class="flex gap-1.5">
                            <div class="w-3 h-3 rounded-full bg-[#ff5f56]"></div>
                            <div class="w-3 h-3 rounded-full bg-[#ffbd2e]"></div>
                            <div class="w-3 h-3 rounded-full bg-[#27c93f]"></div>
                        </div>
                        <div class="flex-1 text-center font-mono text-[10px] text-slate-500 font-bold">create_order.php</div>
                    </div>
                    <div class="p-6 font-mono text-sm leading-relaxed overflow-x-auto">
<pre class="text-slate-300">
<span class="text-amber-400">$api</span> = <span class="text-[#cba6f7]">new</span> <span class="text-[#89b4fa]">FamAPI</span>(<span class="text-[#a6e3a1]">'FAM_LIVE_KEY'</span>);

<span class="text-amber-400">$order</span> = <span class="text-amber-400">$api</span>-><span class="text-[#89b4fa]">createOrder</span>([
    <span class="text-[#a6e3a1]">'amount'</span> => <span class="text-[#f38ba8]">499.00</span>,
    <span class="text-[#a6e3a1]">'currency'</span> => <span class="text-[#a6e3a1]">'INR'</span>,
    <span class="text-[#a6e3a1]">'receipt'</span> => <span class="text-[#a6e3a1]">'order_rcptid_11'</span>
]);

<span class="text-[#cba6f7]">echo</span> <span class="text-amber-400">$order</span>-><span class="text-white">payment_link</span>;
<span class="text-[#585b70]">// Returns: upi://pay?pa=fam...</span>
</pre>
                    </div>
                </div>

                <!-- Floating Chat Bubble -->
                <div class="absolute -bottom-10 -left-10 bg-[#1a1a1a] p-5 rounded-2xl rounded-bl-sm border border-white/10 shadow-2xl animate-[float_5s_ease-in-out_infinite] z-20 w-64">
                    <div class="text-sm font-medium text-white mb-1">Payment Received! 🎉</div>
                    <div class="text-[10px] text-amber-500 font-mono">Webhook triggered 2s ago</div>
                </div>

            </div>
            
        </div>
    </main>

    <!-- Stats Bar -->
    <section class="border-y border-white/10 bg-black/50 py-12 px-6 backdrop-blur-md relative z-20">
        <div class="max-w-5xl mx-auto flex flex-wrap justify-between items-center gap-8" data-aos="fade-up" data-aos-delay="200">
            <div class="text-center w-full sm:w-auto">
                <div class="text-4xl md:text-5xl font-black text-amber-500 mb-1">0</div>
                <div class="text-sm font-bold text-slate-400 uppercase tracking-widest">API calls required</div>
            </div>
            <div class="hidden sm:block w-px h-16 bg-white/10"></div>
            <div class="text-center w-full sm:w-auto">
                <div class="text-4xl md:text-5xl font-black text-amber-500 mb-1">0%</div>
                <div class="text-sm font-bold text-slate-400 uppercase tracking-widest">Transaction Fees</div>
            </div>
            <div class="hidden sm:block w-px h-16 bg-white/10"></div>
            <div class="text-center w-full sm:w-auto">
                <div class="text-4xl md:text-5xl font-black text-amber-500 mb-1">&lt;5s</div>
                <div class="text-sm font-bold text-slate-400 uppercase tracking-widest">Avg Confirmation</div>
            </div>
        </div>
    </section>

    <!-- Feature 1: One Account -->
    <section id="features" class="py-32 px-6 relative z-10 overflow-hidden">
        <div class="max-w-7xl mx-auto grid lg:grid-cols-2 gap-20 items-center">
            <div class="space-y-8" data-aos="fade-right">
                <h2 class="text-4xl md:text-[3.25rem] font-black text-white leading-[1.1]">
                    One account <span class="text-amber-500">for all<br/>your spends</span>
                </h2>
                <p class="text-xl text-slate-400 leading-relaxed max-w-lg font-medium">
                    Integrate our API into your apps, bots, and websites to accept and verify FamPay payments automatically.
                </p>
                <ul class="space-y-5 pt-4">
                    <li class="flex items-start gap-4 text-slate-300 font-semibold text-lg">
                        <div class="w-8 h-8 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-500 flex items-center justify-center shrink-0 mt-0.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg></div>
                        Get your own API key & Custom UPI ID
                    </li>
                    <li class="flex items-start gap-4 text-slate-300 font-semibold text-lg">
                        <div class="w-8 h-8 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-500 flex items-center justify-center shrink-0 mt-0.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg></div>
                        Verify payments instantly via auto-polling
                    </li>
                    <li class="flex items-start gap-4 text-slate-300 font-semibold text-lg">
                        <div class="w-8 h-8 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-500 flex items-center justify-center shrink-0 mt-0.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg></div>
                        Track, manage and automate collections
                    </li>
                </ul>
            </div>
            <div class="relative" data-aos="fade-left">
                <div class="absolute inset-0 bg-amber-500/10 blur-[100px] rounded-full"></div>
                <img src="https://www.famapp.in/assets/images/images/pages/index/SpendingAccountImage.jpg" alt="Spending Account" class="relative z-10 w-full max-w-[420px] mx-auto rounded-[2rem] shadow-2xl border border-white/10 animate-[float_6s_ease-in-out_infinite]" />
            </div>
        </div>
    </section>

    <!-- Feature 2: Seconds -->
    <section class="py-32 px-6 bg-black/40 border-y border-white/5 relative z-10 overflow-hidden">
        <div class="max-w-7xl mx-auto grid lg:grid-cols-2 gap-20 items-center">
            <div class="order-2 lg:order-1 relative" data-aos="fade-right">
                <div class="absolute inset-0 bg-white/5 blur-[100px] rounded-full"></div>
                <img src="https://www.famapp.in/assets/images/images/pages/index/upiImage.svg" alt="UPI Payments" class="relative z-10 w-full max-w-[420px] mx-auto drop-shadow-[0_20px_40px_rgba(0,0,0,0.8)] animate-[float_6s_ease-in-out_infinite_reverse]" />
            </div>
            <div class="space-y-8 order-1 lg:order-2" data-aos="fade-left">
                <h2 class="text-4xl md:text-[3.25rem] font-black text-white leading-[1.1]">
                    UPI payments that go<br/>through in <span class="text-amber-500">seconds</span>
                </h2>
                <p class="text-xl text-slate-400 leading-relaxed max-w-lg font-medium">
                    Our API automatically polls your Gmail inbox to confirm payment receipts instantly — no webhooks to configure.
                </p>
                <ul class="space-y-5 pt-4 pb-6">
                    <li class="flex items-start gap-4 text-slate-300 font-semibold text-lg">
                        <div class="w-8 h-8 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-500 flex items-center justify-center shrink-0 mt-0.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg></div>
                        Scan & Pay anywhere with customised UPI
                    </li>
                    <li class="flex items-start gap-4 text-slate-300 font-semibold text-lg">
                        <div class="w-8 h-8 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-500 flex items-center justify-center shrink-0 mt-0.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg></div>
                        Zero manual intervention required
                    </li>
                </ul>
                <a href="{{ route('register') }}" class="inline-flex px-10 py-4 bg-white hover:bg-slate-200 text-black font-extrabold rounded-full transition-all text-base items-center gap-2 shadow-xl hover:-translate-y-1">
                    Get your own UPI ID &rarr;
                </a>
            </div>
        </div>
    </section>

    <!-- Feature 3: Support -->
    <section id="docs" class="py-32 px-6 relative z-10 overflow-hidden">
        <div class="max-w-7xl mx-auto grid lg:grid-cols-2 gap-20 items-center">
            <div class="space-y-8" data-aos="fade-right">
                <h2 class="text-4xl md:text-[3.25rem] font-black text-white leading-[1.1]">
                    {{ $cms['contact.title'] }}
                </h2>
                <p class="text-xl text-slate-400 leading-relaxed max-w-lg font-medium">
                    {{ $cms['contact.description'] }}
                </p>
                <ul class="space-y-5 pt-4 pb-6">
                    <li class="flex items-start gap-4 text-slate-300 font-semibold text-lg">
                        <div class="w-8 h-8 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-500 flex items-center justify-center shrink-0 mt-0.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg></div>
                        Instant response on Telegram
                    </li>
                    <li class="flex items-start gap-4 text-slate-300 font-semibold text-lg">
                        <div class="w-8 h-8 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-500 flex items-center justify-center shrink-0 mt-0.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg></div>
                        PHP, Python, Node.js examples provided
                    </li>
                </ul>
                <a href="{{ $cms['contact.telegram'] ?: ($cms['contact.instagram'] ?: '#') }}" target="_blank" rel="noopener noreferrer" class="inline-flex px-10 py-4 bg-amber-500 hover:bg-amber-400 text-black font-extrabold rounded-full transition-all text-base items-center gap-2 shadow-[0_10px_30px_rgba(245,158,11,0.3)] hover:-translate-y-1">
                    Contact Us
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.892-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg>
                </a>
            </div>
            
            <div class="relative max-w-sm mx-auto w-full pt-10 lg:pt-0" data-aos="fade-left">
                <div class="absolute inset-0 bg-amber-500/10 blur-[80px] rounded-full"></div>
                <div class="bg-[#121212] border border-white/10 rounded-[2rem] p-8 relative z-10 shadow-2xl">
                    <div class="space-y-6">
                        <div class="bg-[#1e1e1e] border border-white/5 p-4 rounded-2xl rounded-tl-sm text-sm text-slate-300 w-[85%] font-medium">
                            Hey! I lost my API key, what do I do now? 😅
                            <div class="text-[10px] text-slate-500 mt-2 font-bold uppercase tracking-wider">Tamna · just now</div>
                        </div>
                        <div class="bg-amber-500/10 border border-amber-500/20 p-4 rounded-2xl rounded-tr-sm text-sm text-amber-50 w-[85%] ml-auto font-medium shadow-inner">
                            Hi! 👋 You can regenerate your API key anytime from the Dashboard. All previous orders will still be tracked.
                            <div class="text-[10px] text-amber-500/70 mt-2 font-bold uppercase tracking-wider">Support · just now</div>
                        </div>
                        <div class="bg-[#1e1e1e] border border-white/5 p-4 rounded-2xl rounded-tl-sm text-sm text-slate-300 w-[85%] font-medium">
                            Amazing, thank you! Already got my new key 🙏
                            <div class="text-[10px] text-slate-500 mt-2 font-bold uppercase tracking-wider">Tamna · just now</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-[#050505] py-16 px-6 border-t border-white/10 mt-auto">
        <div class="max-w-7xl mx-auto grid md:grid-cols-3 gap-10">
            <div>
                <div class="text-2xl font-black tracking-tighter text-white">{{ $cms['header.brand_name'] }}</div>
                <div class="text-sm text-slate-500 font-medium mt-3">{{ $cms['footer.text'] }}</div>
                <div class="text-xs text-slate-600 mt-3">{{ $cms['footer.copyright'] }}</div>
            </div>
            <div>
                <div class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-4">Links</div>
                <div class="flex flex-wrap gap-x-6 gap-y-3 text-sm font-semibold text-slate-400">
                    @foreach($footerLinks as $item)
                        <a href="{{ $item['url'] }}" class="hover:text-white transition-colors">{{ $item['label'] }}</a>
                    @endforeach
                </div>
            </div>
            <div>
                <div class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-4">Contact</div>
                <div class="flex flex-wrap gap-x-6 gap-y-3 text-sm font-semibold text-slate-400">
                    @if($cms['contact.email']) <a href="mailto:{{ $cms['contact.email'] }}" class="hover:text-white">Email</a> @endif
                    @if($cms['contact.telegram']) <a href="{{ $cms['contact.telegram'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-white">Telegram</a> @endif
                    @if($cms['contact.instagram']) <a href="{{ $cms['contact.instagram'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-white">Instagram</a> @endif
                    @if($cms['contact.whatsapp']) <a href="{{ $cms['contact.whatsapp'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-white">WhatsApp</a> @endif
                    @if($cms['contact.other_label'] && $cms['contact.other_url']) <a href="{{ $cms['contact.other_url'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-white">{{ $cms['contact.other_label'] }}</a> @endif
                </div>
                @if($socialLinks)
                    <div class="flex flex-wrap gap-4 mt-5 text-xs font-bold text-slate-600 uppercase tracking-widest">
                        @foreach($socialLinks as $item)
                            <a href="{{ $item['url'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-amber-500 transition-colors">{{ $item['label'] }}</a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </footer>

    <style>
        @keyframes float {
            0% { transform: translateY(0px) rotate(-1deg); }
            50% { transform: translateY(-12px) rotate(1deg); }
            100% { transform: translateY(0px) rotate(-1deg); }
        }
    </style>
    
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true,
            offset: 100,
        });
    </script>
</body>
</html>
