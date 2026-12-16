<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $seo['title'] }}</title>
    <meta name="description" content="{{ $seo['description'] }}">
    <meta name="keywords" content="{{ $seo['keywords'] }}">
    <link rel="canonical" href="{{ $seo['canonical'] }}">

    @if ($settings->favicon_path)
        <link rel="icon" href="{{ \Illuminate\Support\Facades\Storage::url($settings->favicon_path) }}">
    @endif

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $seo['siteName'] }}">
    <meta property="og:title" content="{{ $seo['title'] }}">
    <meta property="og:description" content="{{ $seo['description'] }}">
    <meta property="og:url" content="{{ $seo['canonical'] }}">
    @if ($seo['ogImage'])
        <meta property="og:image" content="{{ $seo['ogImage'] }}">
    @endif

    {{-- JSON-LD Organization --}}
    @php
        $postalAddress = array_filter([
            '@type' => 'PostalAddress',
            'streetAddress' => $settings->address ?: null,
            'addressLocality' => $settings->city ?: null,
            'addressCountry' => $settings->country ?: null,
        ]);

        $schemaOrg = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $seo['siteName'],
            'url' => url('/'),
            'email' => $settings->email ?: null,
            'telephone' => $settings->phone ?: null,
            'logo' => $seo['ogImage'] ?: null,
            'address' => count($postalAddress) > 1 ? $postalAddress : null,
        ]);

        $schemaJson = json_encode($schemaOrg, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    @endphp
    @if ($schemaJson)
        <script type="application/ld+json">
            {!! $schemaJson !!}
        </script>
    @endif

    @if ($settings->google_analytics_id)
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $settings->google_analytics_id }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ $settings->google_analytics_id }}');
        </script>
    @endif

    @if ($settings->facebook_pixel_id)
        <script>
            !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
            n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
            n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
            t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,
            document,'script','https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', '{{ $settings->facebook_pixel_id }}');
            fbq('track', 'PageView');
        </script>
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-50 text-stone-900 antialiased selection:bg-amber-200 selection:text-stone-950">

    {{-- Topbar Responsiva --}}
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-stone-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="h-16 flex items-center justify-between gap-3">
                {{-- Logo / Nome --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 min-w-0">
                    @if ($settings->logo_path)
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($settings->logo_path) }}" alt="{{ $seo['siteName'] }}" class="h-9 w-auto object-contain shrink-0">
                    @else
                        <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-amber-500 to-amber-700 text-white font-bold text-lg shadow-xs">
                            {{ strtoupper(substr($seo['siteName'], 0, 1)) }}
                        </span>
                    @endif
                    <div class="leading-tight truncate">
                        <span class="block font-bold text-stone-950 text-sm sm:text-base truncate">{{ $seo['siteName'] }}</span>
                        @if ($settings->tagline)
                            <span class="hidden sm:block text-xs text-stone-500 truncate">{{ $settings->tagline }}</span>
                        @endif
                    </div>
                </a>

                {{-- Links Desktop --}}
                <nav class="hidden lg:flex items-center gap-6 text-sm font-medium text-stone-700">
                    <a href="{{ route('why-poultry') }}" class="hover:text-amber-700 transition {{ request()->routeIs('why-poultry') ? 'text-amber-700 font-semibold' : '' }}">Por que criar aves</a>
                    <a href="{{ route('care-and-yield') }}" class="hover:text-amber-700 transition {{ request()->routeIs('care-and-yield') ? 'text-amber-700 font-semibold' : '' }}">Maior rendimento</a>
                    <a href="{{ route('how-to-start') }}" class="hover:text-amber-700 transition {{ request()->routeIs('how-to-start') ? 'text-amber-700 font-semibold' : '' }}">Como começar</a>
                    <a href="{{ route('about') }}" class="hover:text-amber-700 transition {{ request()->routeIs('about') ? 'text-amber-700 font-semibold' : '' }}">Sobre</a>
                    <a href="{{ route('contact') }}" class="hover:text-amber-700 transition {{ request()->routeIs('contact') ? 'text-amber-700 font-semibold' : '' }}">Contactos</a>
                </nav>

                {{-- Ações (Entrar / Utilizador + CTA + Botão Mobile) --}}
                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    @auth
                        <a href="{{ url('/admin') }}"
                           class="inline-flex items-center gap-2 px-3 sm:px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold border border-stone-300 bg-stone-50 text-stone-900 hover:bg-stone-100 transition max-w-[150px] sm:max-w-[210px]">
                            <span class="h-2 w-2 rounded-full bg-emerald-500 shrink-0"></span>
                            <span class="truncate">{{ auth()->user()->name }}</span>
                        </a>
                    @else
                        <a href="{{ url('/admin/login') }}"
                           class="inline-flex items-center px-3 sm:px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold border border-stone-300 text-stone-800 hover:bg-stone-100 transition">
                            Entrar
                        </a>
                    @endauth

                    <a href="{{ $settings->hero_cta_url ?: route('contact') }}"
                       class="hidden sm:inline-flex items-center px-4 py-2 rounded-xl text-sm font-semibold bg-amber-600 text-white hover:bg-amber-700 shadow-xs transition">
                        {{ $settings->hero_cta_text ?: 'Começar Agora' }}
                    </a>

                    {{-- Botão Menu Mobile --}}
                    <button type="button"
                            id="mobile-menu-toggle"
                            aria-label="Abrir menu"
                            aria-expanded="false"
                            class="lg:hidden inline-flex items-center justify-center p-2 rounded-xl border border-stone-300 text-stone-700 hover:bg-stone-100 transition">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Menu Mobile Dropdown --}}
            <div id="mobile-menu" class="hidden lg:hidden border-t border-stone-200 py-4 space-y-2 text-sm font-medium text-stone-700">
                <a href="{{ route('why-poultry') }}" class="block px-3 py-2 rounded-lg hover:bg-stone-100 {{ request()->routeIs('why-poultry') ? 'bg-amber-50 text-amber-800 font-semibold' : '' }}">Por que criar aves</a>
                <a href="{{ route('care-and-yield') }}" class="block px-3 py-2 rounded-lg hover:bg-stone-100 {{ request()->routeIs('care-and-yield') ? 'bg-amber-50 text-amber-800 font-semibold' : '' }}">Maior rendimento</a>
                <a href="{{ route('how-to-start') }}" class="block px-3 py-2 rounded-lg hover:bg-stone-100 {{ request()->routeIs('how-to-start') ? 'bg-amber-50 text-amber-800 font-semibold' : '' }}">Como começar</a>
                <a href="{{ route('about') }}" class="block px-3 py-2 rounded-lg hover:bg-stone-100 {{ request()->routeIs('about') ? 'bg-amber-50 text-amber-800 font-semibold' : '' }}">Sobre</a>
                <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-lg hover:bg-stone-100 {{ request()->routeIs('contact') ? 'bg-amber-50 text-amber-800 font-semibold' : '' }}">Contactos</a>

                <div class="pt-2 border-t border-stone-100 flex flex-col gap-2">
                    <a href="{{ $settings->hero_cta_url ?: route('contact') }}"
                       class="block text-center px-4 py-2.5 rounded-xl text-sm font-semibold bg-amber-600 text-white hover:bg-amber-700">
                        {{ $settings->hero_cta_text ?: 'Começar Agora' }}
                    </a>
                </div>
            </div>
        </div>
    </header>

    {{-- Conteúdo --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-gradient-to-b from-stone-900 to-stone-950 text-stone-300 mt-16 sm:mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-14 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 sm:gap-10">
            <div class="space-y-3">
                <p class="text-white font-bold text-lg">{{ $seo['siteName'] }}</p>
                <p class="text-sm text-stone-400 leading-relaxed">
                    {{ $settings->footer_about ?: ($settings->hero_subtitle ?: 'Plataforma completa para gestão de produção de ovos, stock, incubação, lotes e finanças agrícolas.') }}
                </p>
                <div class="flex flex-wrap gap-3 pt-2 text-xs">
                    @if ($settings->instagram_url)
                        <a href="{{ $settings->instagram_url }}" target="_blank" rel="noopener" class="hover:text-white underline">Instagram</a>
                    @endif
                    @if ($settings->facebook_url)
                        <a href="{{ $settings->facebook_url }}" target="_blank" rel="noopener" class="hover:text-white underline">Facebook</a>
                    @endif
                    @if ($settings->linkedin_url)
                        <a href="{{ $settings->linkedin_url }}" target="_blank" rel="noopener" class="hover:text-white underline">LinkedIn</a>
                    @endif
                    @if ($settings->youtube_url)
                        <a href="{{ $settings->youtube_url }}" target="_blank" rel="noopener" class="hover:text-white underline">YouTube</a>
                    @endif
                    @if ($settings->tiktok_url)
                        <a href="{{ $settings->tiktok_url }}" target="_blank" rel="noopener" class="hover:text-white underline">TikTok</a>
                    @endif
                </div>
            </div>

            <div class="space-y-2.5 text-sm">
                <p class="text-white font-semibold">Guia do Produtor</p>
                <ul class="space-y-2 text-stone-400">
                    <li><a href="{{ route('why-poultry') }}" class="hover:text-white">Por que criar galinhas e aves</a></li>
                    <li><a href="{{ route('care-and-yield') }}" class="hover:text-white">Como cuidar e ter maior rendimento</a></li>
                    <li><a href="{{ route('how-to-start') }}" class="hover:text-white">Como começar passo a passo</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-white">Sobre a plataforma</a></li>
                </ul>
            </div>

            <div class="space-y-2.5 text-sm">
                <p class="text-white font-semibold">Legal e Apoio</p>
                <ul class="space-y-2 text-stone-400">
                    <li><a href="{{ route('contact') }}" class="hover:text-white">Contactos</a></li>
                    <li><a href="{{ $settings->terms_url ?: route('terms') }}" class="hover:text-white">Termos de Uso</a></li>
                    <li><a href="{{ $settings->privacy_url ?: route('privacy') }}" class="hover:text-white">Política de Privacidade</a></li>
                    <li>
                        @auth
                            <a href="{{ url('/admin') }}" class="text-amber-400 hover:underline">Aceder ao Painel</a>
                        @else
                            <a href="{{ url('/admin/login') }}" class="text-amber-400 hover:underline">Entrar no Painel</a>
                        @endauth
                    </li>
                </ul>
            </div>

            <div class="space-y-2.5 text-sm">
                <p class="text-white font-semibold">Contactos Diretos</p>
                <ul class="space-y-2 text-stone-400">
                    @if ($settings->phone)
                        <li>Tel: <a href="tel:{{ preg_replace('/\s+/', '', $settings->phone) }}" class="hover:text-white">{{ $settings->phone }}</a></li>
                    @endif
                    @if ($settings->whatsapp)
                        <li>WhatsApp: <a href="{{ $settings->whatsappUrl() }}" target="_blank" rel="noopener" class="text-emerald-400 hover:underline">{{ $settings->whatsapp }}</a></li>
                    @endif
                    @if ($settings->email)
                        <li>E-mail: <a href="mailto:{{ $settings->email }}" class="hover:text-white">{{ $settings->email }}</a></li>
                    @endif
                    @if ($settings->address || $settings->city || $settings->country)
                        <li>{{ collect([$settings->address, $settings->city, $settings->country])->filter()->implode(', ') }}</li>
                    @endif
                    @if ($settings->business_hours)
                        <li class="text-xs text-stone-500">{{ $settings->business_hours }}</li>
                    @endif
                </ul>
            </div>
        </div>

        <div class="border-t border-stone-800 py-5 px-4 text-center text-xs text-stone-500">
            © {{ date('Y') }} {{ $seo['siteName'] }}. Todos os direitos reservados.
        </div>
    </footer>

    {{-- Botão Flutuante WhatsApp --}}
    @if ($settings->whatsappUrl())
        <a href="{{ $settings->whatsappUrl() }}" target="_blank" rel="noopener"
           aria-label="Falar no WhatsApp"
           class="fixed bottom-4 right-4 sm:bottom-5 sm:right-5 z-50 inline-flex items-center gap-2 px-4 py-3 rounded-full bg-emerald-600 text-white text-xs sm:text-sm font-semibold shadow-lg hover:bg-emerald-700 transition">
            <span>WhatsApp</span>
        </a>
    @endif

    <script>
        document.getElementById('mobile-menu-toggle')?.addEventListener('click', function () {
            const menu = document.getElementById('mobile-menu');
            const isHidden = menu.classList.toggle('hidden');
            this.setAttribute('aria-expanded', String(!isHidden));
        });
    </script>

</body>
</html>
