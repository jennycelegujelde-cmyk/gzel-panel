<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Velvetella — Fast & Affordable SMM Panel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-slate-100 antialiased">

    <!-- Navbar -->
    <header class="border-b border-slate-800/80 bg-slate-950/90 sticky top-0 z-50 backdrop-blur">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="/" class="text-xl font-bold tracking-tight text-white">
                Velvetella<span class="text-emerald-400">.sbs</span>
            </a>
            <nav class="hidden md:flex items-center gap-6 text-sm text-slate-300">
                <a href="#services" class="hover:text-white transition">Services</a>
                <a href="#pricing" class="hover:text-white transition">Pricing</a>
                <a href="#contact" class="hover:text-white transition">Contact</a>
            </nav>
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 text-sm font-medium bg-emerald-500 hover:bg-emerald-400 text-slate-950 rounded-lg transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm text-slate-200 hover:text-white transition">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-medium bg-emerald-500 hover:bg-emerald-400 text-slate-950 rounded-lg transition">
                        Sign Up
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Hero -->
    <section class="py-20 md:py-28 px-6 text-center max-w-4xl mx-auto">
        <div class="inline-block px-3 py-1 mb-6 text-xs font-medium rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
            Instant Automated SMM Panel • Philippines
        </div>
        <h1 class="text-4xl md:text-6xl font-bold tracking-tight text-white leading-tight">
            Boost Your Social Media Growth in Just a Few Clicks
        </h1>
        <p class="mt-6 text-lg text-slate-400 max-w-2xl mx-auto">
            Fast, reliable, and affordable followers, likes, views, and engagement for Instagram, TikTok, Facebook, and YouTube. Top up easily via GCash, Maya, or MariBank.
        </p>
        <div class="mt-8 flex flex-col sm:flex-row justify-center gap-3">
            <a href="{{ route('register') }}" class="px-6 py-3 rounded-lg bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-semibold transition">
                Get Started Now
            </a>
            <a href="#services" class="px-6 py-3 rounded-lg border border-slate-700 hover:border-slate-500 text-slate-200 font-medium transition">
                View Services
            </a>
        </div>
    </section>

    <!-- Services -->
    <section id="services" class="py-16 px-6 max-w-6xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-white">Our Services</h2>
            <p class="mt-2 text-slate-400">High-quality growth services across all major platforms.</p>
        </div>
        <div class="grid md:grid-cols-3 gap-6">
            <div class="p-6 rounded-2xl border border-slate-800 bg-slate-900/60">
                <h3 class="text-lg font-semibold text-white">Instagram</h3>
                <p class="mt-2 text-sm text-slate-400">Followers, likes, reel views, story views, and comments with fast delivery.</p>
            </div>
            <div class="p-6 rounded-2xl border border-slate-800 bg-slate-900/60">
                <h3 class="text-lg font-semibold text-white">TikTok</h3>
                <p class="mt-2 text-sm text-slate-400">Grow your TikTok followers, likes, shares, and video views effortlessly.</p>
            </div>
            <div class="p-6 rounded-2xl border border-slate-800 bg-slate-900/60">
                <h3 class="text-lg font-semibold text-white">YouTube & Facebook</h3>
                <p class="mt-2 text-sm text-slate-400">Boost subscribers, watch hours, page likes, post reactions, and views.</p>
            </div>
        </div>
    </section>

    <!-- Pricing -->
    <section id="pricing" class="py-16 px-6 max-w-6xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-white">Top-Up & Packages</h2>
            <p class="mt-2 text-slate-400">Pay only for what you need. Manual top-up via GCash, Maya, & MariBank.</p>
        </div>
        <div class="grid md:grid-cols-3 gap-6">
            <div class="p-6 rounded-2xl border border-slate-800 bg-slate-900/60 flex flex-col">
                <h3 class="text-lg font-semibold text-white">Starter</h3>
                <p class="mt-4 text-3xl font-bold text-emerald-400">₱50</p>
                <p class="mt-2 text-sm text-slate-400">Minimum wallet top-up to test services and small orders.</p>
                <a href="{{ route('register') }}" class="mt-6 text-center px-4 py-2 rounded-lg border border-slate-700 hover:border-emerald-400 text-sm font-medium transition">
                    Create Account
                </a>
            </div>
            <div class="p-6 rounded-2xl border border-emerald-500/60 bg-slate-900 flex flex-col">
                <h3 class="text-lg font-semibold text-white">Creator</h3>
                <p class="mt-4 text-3xl font-bold text-emerald-400">₱250</p>
                <p class="mt-2 text-sm text-slate-400">Ideal for influencers, small shops, and regular content boosting.</p>
                <a href="{{ route('register') }}" class="mt-6 text-center px-4 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-sm font-semibold transition">
                    Get Started
                </a>
            </div>
            <div class="p-6 rounded-2xl border border-slate-800 bg-slate-900/60 flex flex-col">
                <h3 class="text-lg font-semibold text-white">Reseller</h3>
                <p class="mt-4 text-3xl font-bold text-emerald-400">₱1,000+</p>
                <p class="mt-2 text-sm text-slate-400">Bulk balance for agencies and resellers managing multiple clients.</p>
                <a href="{{ route('register') }}" class="mt-6 text-center px-4 py-2 rounded-lg border border-slate-700 hover:border-emerald-400 text-sm font-medium transition">
                    Start Reselling
                </a>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section id="contact" class="py-16 px-6 max-w-4xl mx-auto text-center">
        <div class="p-8 rounded-2xl border border-slate-800 bg-slate-900/60">
            <h2 class="text-2xl font-bold text-white">Need Help?</h2>
            <p class="mt-2 text-slate-400">Reach out to our support team anytime on Telegram.</p>
            <div class="mt-6 flex justify-center gap-4">
                <a href="https://t.me/velvetellasbs" target="_blank" class="px-5 py-2.5 rounded-lg bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-sm font-semibold transition">
                    Join Telegram Community
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-slate-800/80 py-8 px-6 text-center text-sm text-slate-500">
        © {{ date('Y') }} Velvetella. All rights reserved.
    </footer>

</body>
</html>
