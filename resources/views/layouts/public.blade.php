<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    {{-- SEO --}}
    <title>@yield('title', 'Portal Ciudadano') — SETC</title>
    <meta name="description" content="@yield('meta_description', 'Sistema de Expedientes de Trámites y Citas (SETC). Realiza tus trámites de forma digital, rápida y segura.')">
    <meta name="robots" content="index, follow">

    {{-- Open Graph --}}
    <meta property="og:title"       content="@yield('title', 'Portal Ciudadano') — SETC">
    <meta property="og:description" content="@yield('meta_description', 'Sistema de Expedientes de Trámites y Citas.')">
    <meta property="og:type"        content="website">

    {{-- Icons --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    {{-- Fuentes del sistema SETC --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&family=Plus+Jakarta+Sans:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

    {{-- Aplicar tema oscuro/claro antes del primer pintado para evitar destellos --}}
    <script>
        (function () {
            var t = localStorage.getItem('theme');
            if (t === 'dark' || (!t && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    {{-- Vite assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Alpine.js Engine --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>[x-cloak] { display: none !important; }</style>

    {{-- Slots de head adicionales --}}
    @stack('head')
</head>
<body class="min-h-screen flex flex-col bg-slate-50 dark:bg-[#120a0d] text-slate-900 dark:text-slate-100 transition-colors">
    @include('partials.preloader')

    {{-- ═══════════════════════════════════════════════════════ HEADER PÚBLICO ══ --}}
    <header id="main-header" class="fixed top-0 left-0 right-0 z-50 bg-white/95 dark:bg-[#160d10]/95 border-b-2 border-[#bc955b] transition-colors"
            style="backdrop-filter: blur(16px); box-shadow: var(--shadow-header);">
        {{-- Franja institucional superior Edomex --}}
        <div class="hidden sm:block bg-[#69152b] dark:bg-[#3d0c18] text-[#f7ebd4] border-b border-[#bc955b]/50">
            <div class="max-w-screen-xl mx-auto px-6 lg:px-12 h-7 flex items-center justify-between text-[11px] font-medium tracking-wide">
                <div class="flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#bc955b]"></span>
                    <span>Ventanilla Única Digital · Sistema de Expedientes de Trámites y Citas</span>
                </div>
                <span class="text-[#e5c68f] font-semibold">Atención Ciudadana en Línea</span>
            </div>
        </div>
        <div class="h-16 sm:h-[4.25rem] max-w-screen-xl mx-auto px-3.5 sm:px-6 lg:px-12 flex items-center justify-between gap-2 sm:gap-4">

            {{-- Logo + Nombre --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2 sm:gap-3 shrink-0" aria-label="Ir al inicio SETC">
                <img src="{{ asset('images/logo.png') }}" alt="Logo SETC" class="h-8 sm:h-11 w-auto object-contain shrink-0">
                <div class="flex flex-col leading-tight">
                    <span class="text-base sm:text-headline-sm font-bold tracking-tight text-[#69152b] dark:text-white" style="font-family: var(--font-display);">SETC</span>
                    <span class="text-[11px] font-medium text-slate-500 dark:text-slate-400 hidden md:block">Sistema de Expedientes de Trámites y Citas</span>
                </div>
            </a>

            {{-- Buscador (desktop) funcional --}}
            <form action="{{ route('tramites.index') }}" method="GET" class="hidden xl:flex flex-1 max-w-md mx-6" role="search">
                <div class="relative w-full">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-sm text-slate-400 dark:text-slate-400 pointer-events-none">search</span>
                    <input type="text"
                           name="buscar"
                           value="{{ request('buscar') }}"
                           class="w-full h-10 pl-9 pr-3 rounded-xl bg-slate-100 dark:bg-[#160c10] text-slate-900 dark:text-white border border-slate-200 dark:border-slate-700 placeholder:text-slate-400 dark:placeholder:text-slate-500 text-xs focus:outline-none focus:ring-2 focus:ring-[#9f2241] transition-colors"
                           placeholder="Buscar trámites, requisitos o folios..."
                           aria-label="Buscador de trámites">
                </div>
            </form>

            {{-- Navegación principal (desktop) --}}
            <nav class="hidden lg:flex items-center gap-1 shrink-0" role="navigation" aria-label="Navegación principal">
                @foreach ($publicNav ?? [] as $item)
                    @php $isActiveNav = Request::is($item['match'] ?? $item['url']); @endphp
                    <a href="{{ $item['url'] }}"
                       class="px-3 py-2 rounded-lg text-label-md transition-colors {{ $isActiveNav ? 'bg-[#fdf2f5] dark:bg-[#2c161e] text-[#69152b] dark:text-[#e5b869] font-semibold border-b-2 border-[#9f2241] dark:border-[#bc955b]' : 'text-[#44474d] dark:text-[#d7c9ce] hover:bg-slate-100 dark:hover:bg-[#24151b] hover:text-[#69152b] dark:hover:text-white' }}"
                       @if($isActiveNav) aria-current="page" @endif>
                        {{ $item['label'] }}
                    </a>
                @endforeach

                {{-- Nav por defecto si no se pasan ítems --}}
                @if(empty($publicNav))
                    @php
                        $esInstitucional = auth()->check() && (
                            auth()->user()->esRevisor() ||
                            auth()->user()->esSupervisor() ||
                            auth()->user()->esAdministrador()
                        );
                    @endphp
                    @foreach([
                        ['label'=>'Inicio',              'url'=>'/',            'match'=>'/',          'soloPublico'=>false],
                        ['label'=>'Trámites y Servicios','url'=>'/tramites',    'match'=>'tramites*',  'soloPublico'=>false],
                        ['label'=>'Mis Expedientes',     'url'=>'/expedientes', 'match'=>'expedientes*','soloPublico'=>true],
                        ['label'=>'Agendar Cita',        'url'=>'/citas',       'match'=>'citas*',     'soloPublico'=>true],
                        ['label'=>'Mesa de Ayuda',       'url'=>'/ayuda',       'match'=>'ayuda*',     'soloPublico'=>false],
                    ] as $item)
                        @if(!$item['soloPublico'] || !$esInstitucional)
                            @php $isActiveNav = Request::is($item['match']); @endphp
                            <a href="{{ $item['url'] }}"
                               class="px-3 py-2 rounded-lg text-label-md transition-colors {{ $isActiveNav ? 'bg-[#fdf2f5] dark:bg-[#2c161e] text-[#69152b] dark:text-[#e5b869] font-semibold border-b-2 border-[#9f2241] dark:border-[#bc955b]' : 'text-[#44474d] dark:text-[#d7c9ce] hover:bg-slate-100 dark:hover:bg-[#24151b] hover:text-[#69152b] dark:hover:text-white' }}"
                               @if($isActiveNav) aria-current="page" @endif>
                                {{ $item['label'] }}
                            </a>
                        @endif
                    @endforeach
                @endif
            </nav>

            {{-- Acciones de usuario --}}
            <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">

                {{-- Botón Modo Oscuro --}}
                <button type="button"
                        data-toggle-dark-mode
                        class="p-1.5 sm:p-2 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer shrink-0 flex items-center justify-center"
                        title="Cambiar modo oscuro / claro"
                        aria-label="Alternar tema de color">
                    <span class="material-symbols-outlined theme-toggle-dark text-amber-500 text-xl">dark_mode</span>
                    <span class="material-symbols-outlined theme-toggle-light text-yellow-300 text-xl">light_mode</span>
                </button>

                {{-- Notificaciones — solo para ciudadanos; roles institucionales usan su panel --}}
                @auth
                    @php
                        $esInstitucionalNotif = auth()->user()->esRevisor() ||
                                                auth()->user()->esSupervisor() ||
                                                auth()->user()->esAdministrador();
                    @endphp
                    @if(!$esInstitucionalNotif)
                        @php
                            $userCitasProximas = auth()->user()->citas()->where('Fecha', '>=', now()->toDateString())->orderBy('Fecha')->take(2)->get();
                            $userBitacoras = auth()->user()->bitacoras()->latest('Fecha_Creacion')->take(3)->get();
                            $totalAvisos = $userCitasProximas->count() + $userBitacoras->count();
                        @endphp
                        <div class="relative" x-data="{ openNotif: false }">
                            <button @click="openNotif = !openNotif" class="p-2 rounded-lg text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white transition-colors relative cursor-pointer" aria-label="Notificaciones" id="btn-notifications">
                                <span class="material-symbols-outlined text-xl">notifications</span>
                                @if($totalAvisos > 0)
                                    <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 rounded-full bg-[#9f2241] ring-2 ring-white dark:ring-[#1a0f14]"></span>
                                @endif
                            </button>

                            <div x-show="openNotif" @click.outside="openNotif = false" x-cloak
                                 x-transition class="dropdown-menu absolute right-0 top-full mt-2 w-80 bg-white dark:bg-[#1f1218] rounded-2xl shadow-xl border border-slate-200/90 dark:border-slate-700/80 py-2 z-50">
                                <div class="px-4 py-2 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                                    <span class="text-xs font-bold text-[#69152b] dark:text-white">Buzón de Notificaciones</span>
                                    @if($totalAvisos > 0)
                                        <span class="text-[10px] font-semibold text-[#9f2241] dark:text-[#e5b869] bg-[#fdf2f5] dark:bg-[#2c161e] border border-[#bc955b]/40 px-2 py-0.5 rounded-full">{{ $totalAvisos }} Avisos</span>
                                    @endif
                                </div>
                                <div class="divide-y divide-slate-100 dark:divide-[#38222a] max-h-72 overflow-y-auto">
                                    @forelse ($userCitasProximas as $cita)
                                        <a href="{{ route('citas.pase', $cita->ID_Citas) }}" class="p-3 hover:bg-slate-50 dark:hover:bg-[#24151b] transition-colors flex items-start gap-2.5 block">
                                            <span class="material-symbols-outlined text-[#9f2241] dark:text-[#e5b869] text-lg mt-0.5">calendar_month</span>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-xs font-bold text-slate-800 dark:text-slate-100 truncate">Turno Programado</p>
                                                <p class="text-[11px] text-slate-500 dark:text-slate-400">Cita para el {{ $cita->Fecha->format('d/m/Y') }} a las {{ $cita->Hora }} hrs.</p>
                                                <span class="text-[10px] text-[#9f2241] dark:text-[#e5b869] font-semibold mt-1 block">Ver pase digital →</span>
                                            </div>
                                        </a>
                                    @empty
                                    @endforelse

                                    @forelse ($userBitacoras as $bit)
                                        <div class="p-3 hover:bg-slate-50 dark:hover:bg-slate-800/70 transition-colors flex items-start gap-2.5">
                                            <span class="material-symbols-outlined text-emerald-600 dark:text-emerald-400 text-lg mt-0.5">info</span>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-xs font-bold text-slate-800 dark:text-slate-100 truncate">{{ $bit->Accion }}</p>
                                                <p class="text-[11px] text-slate-500 dark:text-slate-400 line-clamp-2">{{ $bit->Descripcion }}</p>
                                                <span class="text-[10px] text-slate-400 dark:text-slate-500 mt-0.5 block">{{ $bit->Fecha_Creacion ? \Carbon\Carbon::parse($bit->Fecha_Creacion)->diffForHumans() : '' }}</span>
                                            </div>
                                        </div>
                                    @empty
                                    @endforelse

                                    @if($totalAvisos === 0)
                                        <div class="p-6 text-center text-xs text-slate-400 dark:text-slate-400">
                                            <span class="material-symbols-outlined text-2xl block mb-1 opacity-30">notifications_none</span>
                                            No tienes notificaciones pendientes
                                        </div>
                                    @endif
                                </div>
                                <div class="p-2 border-t border-slate-100 dark:border-slate-800 text-center">
                                    <a href="{{ route('expedientes.index') }}" class="text-[11px] font-semibold text-[#9f2241] dark:text-[#e5b869] hover:underline">
                                        Ver todos mis expedientes y trámites
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif
                @endauth

                {{-- Usuario autenticado dropdown --}}
                @auth
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open"
                                class="flex items-center gap-2.5 pl-2 rounded-lg py-1.5 pr-3 bg-slate-50 dark:bg-slate-800/80 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-700 transition-colors cursor-pointer"
                                id="btn-user-menu"
                                aria-haspopup="true"
                                :aria-expanded="open">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-white font-bold text-xs bg-[#69152b] dark:bg-[#9f2241] shrink-0">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <div class="hidden sm:flex flex-col text-left">
                                <span class="text-xs font-bold text-slate-900 dark:text-white leading-none">
                                    {{ Str::limit(auth()->user()->name, 18) }}
                                </span>
                                <span class="text-[11px] text-slate-500 dark:text-slate-400 leading-tight">
                                    {{ auth()->user()->email ? Str::limit(auth()->user()->email, 20) : 'Ciudadano' }}
                                </span>
                            </div>
                            <span class="material-symbols-outlined text-sm text-slate-400 dark:text-slate-400">expand_more</span>
                        </button>

                        {{-- Dropdown usuario con formato y x-cloak --}}
                        <div x-show="open" @click.outside="open = false" x-cloak
                             x-transition
                             class="dropdown-menu absolute right-0 top-full mt-2 w-56 bg-white dark:bg-[#1f1218] rounded-2xl shadow-xl border border-slate-200/90 dark:border-slate-700/80 py-2 z-50"
                             role="menu" aria-labelledby="btn-user-menu">
                            <div class="px-4 py-2 border-b border-slate-100 dark:border-slate-800">
                                <p class="text-xs font-bold text-slate-900 dark:text-white truncate">{{ auth()->user()->name }}</p>
                                <p class="text-[11px] text-slate-400 dark:text-slate-400 truncate">{{ auth()->user()->email }}</p>
                            </div>

                            <div class="py-1">
                                @php
                                    $esInstitucionalDropdown = auth()->check() && (
                                        auth()->user()->esRevisor() ||
                                        auth()->user()->esSupervisor() ||
                                        auth()->user()->esAdministrador()
                                    );
                                @endphp

                                @if($esInstitucionalDropdown)
                                    {{-- Usuario institucional: solo link a su panel --}}
                                    @if(auth()->user()->esRevisor())
                                        <a href="{{ route('portal.revisor-dashboard') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-amber-700 dark:text-amber-300 hover:bg-amber-50 dark:hover:bg-amber-950/50 transition-colors" role="menuitem">
                                            <span class="material-symbols-outlined text-base text-amber-500 dark:text-amber-400">fact_check</span>
                                            <span>Panel de Revisión Técnica</span>
                                        </a>
                                    @elseif(auth()->user()->esSupervisor())
                                        <a href="{{ route('portal.supervisor-dashboard') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-[#69152b] dark:text-[#e5b869] hover:bg-[#fdf2f5] dark:hover:bg-[#2c161e] transition-colors" role="menuitem">
                                            <span class="material-symbols-outlined text-base text-[#9f2241] dark:text-[#bc955b]">dashboard_customize</span>
                                            <span>Panel de Supervisión</span>
                                        </a>
                                    @elseif(auth()->user()->esAdministrador())
                                        <a href="{{ route('portal.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-[#69152b] dark:text-[#e5b869] hover:bg-[#fdf2f5] dark:hover:bg-[#2c161e] transition-colors" role="menuitem">
                                            <span class="material-symbols-outlined text-base text-[#9f2241] dark:text-[#bc955b]">admin_panel_settings</span>
                                            <span>Panel Administrativo</span>
                                        </a>
                                    @endif
                                @else
                                    {{-- Usuario ciudadano: links ciudadanos completos --}}
                                    <a href="{{ route('profile.show') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-slate-700 dark:text-slate-200 hover:bg-[#fdf2f5] dark:hover:bg-[#2c161e] hover:text-[#9f2241] dark:hover:text-[#e5b869] transition-colors" role="menuitem">
                                        <span class="material-symbols-outlined text-base text-slate-400">person</span>
                                        <span>Mi Perfil</span>
                                    </a>
                                    <a href="{{ route('expedientes.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-slate-700 dark:text-slate-200 hover:bg-[#fdf2f5] dark:hover:bg-[#2c161e] hover:text-[#9f2241] dark:hover:text-[#e5b869] transition-colors" role="menuitem">
                                        <span class="material-symbols-outlined text-base text-slate-400">folder_open</span>
                                        <span>Mis Expedientes</span>
                                    </a>
                                    <a href="{{ route('citas.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-slate-700 dark:text-slate-200 hover:bg-[#fdf2f5] dark:hover:bg-[#2c161e] hover:text-[#9f2241] dark:hover:text-[#e5b869] transition-colors" role="menuitem">
                                        <span class="material-symbols-outlined text-base text-slate-400">calendar_month</span>
                                        <span>Mis Citas</span>
                                    </a>
                                @endif
                            </div>

                            <div class="border-t border-slate-100 dark:border-slate-800 pt-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition-colors cursor-pointer" role="menuitem">
                                        <span class="material-symbols-outlined text-base text-rose-500 dark:text-rose-400">logout</span>
                                        <span>Cerrar Sesión</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="setc-btn-outline !py-1.5 !px-3 !text-xs shrink-0">
                        <span class="material-symbols-outlined text-base">login</span>
                        <span class="hidden sm:inline">Ingresar</span>
                    </a>
                    <a href="{{ route('register') }}" class="setc-btn-primary !py-1.5 !px-3.5 !text-xs shrink-0">
                        <span class="material-symbols-outlined text-base">person_add</span>
                        <span class="hidden sm:inline">Registrarse</span>
                    </a>
                @endauth

                {{-- Hamburguesa mobile --}}
                <button class="p-1.5 sm:p-2 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 lg:hidden flex items-center justify-center shrink-0 cursor-pointer" id="btn-mobile-menu" aria-label="Menú" aria-expanded="false" aria-controls="mobile-menu">
                    <span class="material-symbols-outlined text-2xl">menu</span>
                </button>
            </div>
        </div>

        {{-- ── Menú mobile ── --}}
        <div id="mobile-menu" class="hidden lg:hidden border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-[#1f1218] shadow-xl transition-colors">
            @guest
                <div class="p-3 border-b border-slate-100 dark:border-slate-800 flex items-center gap-2">
                    <a href="{{ route('login') }}" class="flex-1 setc-btn-outline !py-2 !text-xs justify-center">
                        <span class="material-symbols-outlined text-base">login</span>
                        <span>Iniciar Sesión</span>
                    </a>
                    <a href="{{ route('register') }}" class="flex-1 setc-btn-primary !py-2 !text-xs justify-center">
                        <span class="material-symbols-outlined text-base">person_add</span>
                        <span>Crear Cuenta</span>
                    </a>
                </div>
            @endguest
            {{-- Buscador mobile --}}
            <div class="px-4 py-3">
                <form action="{{ route('tramites.index') }}" method="GET" class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-sm text-slate-400 pointer-events-none">search</span>
                    <input type="text"
                           name="buscar"
                           value="{{ request('buscar') }}"
                           class="w-full h-10 pl-9 pr-3 rounded-xl bg-slate-100 dark:bg-[#160c10] text-slate-900 dark:text-white border border-slate-200 dark:border-slate-700 placeholder:text-slate-400 dark:placeholder:text-slate-500 text-xs focus:outline-none focus:ring-2 focus:ring-[#9f2241] transition-colors"
                           placeholder="Buscar trámites..."
                           aria-label="Buscador mobile">
                </form>
            </div>
            <nav class="px-4 pb-4 flex flex-col gap-1" aria-label="Menú mobile">
                @php
                    $esInstitucionalMobile = auth()->check() && (
                        auth()->user()->esRevisor() ||
                        auth()->user()->esSupervisor() ||
                        auth()->user()->esAdministrador()
                    );
                @endphp
                @foreach([
                    ['label'=>'Inicio',              'url'=>'/',            'icon'=>'home',          'soloPublico'=>false],
                    ['label'=>'Trámites y Servicios','url'=>'/tramites',    'icon'=>'description',   'soloPublico'=>false],
                    ['label'=>'Mis Expedientes',     'url'=>'/expedientes', 'icon'=>'folder_open',   'soloPublico'=>true],
                    ['label'=>'Agendar Cita',        'url'=>'/citas',       'icon'=>'calendar_month','soloPublico'=>true],
                    ['label'=>'Mesa de Ayuda',       'url'=>'/ayuda',       'icon'=>'support_agent', 'soloPublico'=>false],
                ] as $item)
                    @if(!$item['soloPublico'] || !$esInstitucionalMobile)
                        <a href="{{ $item['url'] }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-[#24151b] transition-colors">
                            <span class="material-symbols-outlined text-base text-[#9f2241] dark:text-[#e5b869]">{{ $item['icon'] }}</span>
                            {{ $item['label'] }}
                        </a>
                    @endif
                @endforeach
            </nav>
        </div>
    </header>

    {{-- ═══════════════════════════════════════════════════════ BREADCRUMB ══════ --}}
    @hasSection('breadcrumb')
        <div class="pt-16 sm:pt-[6.25rem]">
            <div class="max-w-screen-xl mx-auto px-3.5 sm:px-6 lg:px-12 py-2.5 sm:py-3">
                <nav class="breadcrumb flex flex-wrap items-center gap-1 sm:gap-1.5 text-xs text-slate-500 dark:text-slate-400 overflow-hidden" aria-label="Ruta de navegación">
                    @yield('breadcrumb')
                </nav>
            </div>
        </div>
    @else
        <div class="pt-16 sm:pt-[6.25rem]"></div>
    @endif

    {{-- ═══════════════════════════════════════════════════════ FLASH MESSAGES ══ --}}
    @if(session('success') || session('error') || session('warning') || session('info'))
        <div class="max-w-screen-xl mx-auto px-6 lg:px-12 py-3" id="flash-messages">
            @if(session('success'))
                <div class="alert alert-success" role="alert">
                    <span class="material-symbols-outlined text-base shrink-0">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger" role="alert">
                    <span class="material-symbols-outlined text-base shrink-0">error</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            @if(session('warning'))
                <div class="alert alert-warning" role="alert">
                    <span class="material-symbols-outlined text-base shrink-0">warning</span>
                    <span>{{ session('warning') }}</span>
                </div>
            @endif
            @if(session('info'))
                <div class="alert alert-info" role="alert">
                    <span class="material-symbols-outlined text-base shrink-0">info</span>
                    <span>{{ session('info') }}</span>
                </div>
            @endif
        </div>
    @endif

    {{-- ═══════════════════════════════════════════════════════ MAIN CONTENT ══ --}}
    <main id="main-content" class="flex-1 w-full" role="main">
        @yield('content')
    </main>

    {{-- ═══════════════════════════════════════════════════════ FOOTER PÚBLICO ══ --}}
    <footer role="contentinfo" class="bg-[#69152b] text-white border-t border-slate-800 mt-16">
        <div class="max-w-screen-xl mx-auto px-6 lg:px-12 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">

                {{-- Identidad --}}
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo SETC" class="h-9 w-auto object-contain bg-white rounded p-0.5">
                        <span class="text-xl font-bold text-white tracking-tight" style="font-family: var(--font-display);">SETC</span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-[#9f2241]/60 text-[#f7ebd4] border border-[#bc955b]/50 uppercase">Oficial</span>
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Sistema de Expedientes de Trámites y Citas (SETC).
                        Plataforma interoperable del Gobierno Digital conforme a la normatividad vigente.
                    </p>
                </div>

                {{-- Atención Ciudadana --}}
                <div class="space-y-3">
                    <h3 class="text-xs font-bold text-slate-200 uppercase tracking-wider">Atención Ciudadana</h3>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('public.contacto') }}" class="text-slate-400 hover:text-white transition-colors">Contacto y Horarios</a></li>
                        <li><a href="{{ route('ayuda.index') }}" class="text-slate-400 hover:text-white transition-colors">Mesa de Ayuda Telemática</a></li>
                        <li><a href="{{ route('citas.create') }}" class="text-slate-400 hover:text-white transition-colors">Módulos Presenciales</a></li>
                        <li><a href="{{ route('tramites.index') }}" class="text-slate-400 hover:text-white transition-colors">Guía de Trámites y Requisitos</a></li>
                    </ul>
                </div>

                {{-- Normatividad --}}
                <div class="space-y-3">
                    <h3 class="text-xs font-bold text-slate-200 uppercase tracking-wider">Normatividad y Transparencia</h3>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('public.privacidad') }}" class="text-slate-400 hover:text-white transition-colors">Aviso de Privacidad Integral</a></li>
                        <li><a href="{{ route('ayuda.index') }}#faq" class="text-slate-400 hover:text-white transition-colors">Términos de Servicio Gov-ID</a></li>
                        <li><a href="{{ route('tramites.index') }}" class="text-slate-400 hover:text-white transition-colors">Marco Jurídico de Actuación</a></li>
                        <li><a href="{{ route('home') }}" class="text-slate-400 hover:text-white transition-colors">Portal Nacional de Transparencia</a></li>
                    </ul>
                </div>

                {{-- Certificaciones --}}
                <div class="space-y-3">
                    <h3 class="text-xs font-bold text-slate-200 uppercase tracking-wider">Certificaciones</h3>
                    <ul class="space-y-2 text-xs">
                        <li class="flex items-center gap-2 text-slate-400">
                            <span class="material-symbols-outlined text-sm text-emerald-400">verified_user</span>
                            <span>Encriptación SHA-256</span>
                        </li>
                        <li class="flex items-center gap-2 text-slate-400">
                            <span class="material-symbols-outlined text-sm text-emerald-400">lock</span>
                            <span>Conformidad Accesibilidad WCAG 2.1 AA</span>
                        </li>
                        <li class="flex items-center gap-2 text-slate-400">
                            <span class="material-symbols-outlined text-sm text-emerald-400">security</span>
                            <span>TLS 1.3 Red Gubernamental</span>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Bottom bar --}}
            <div class="mt-10 pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-slate-800 text-xs text-slate-500">
                <p>
                    &copy; {{ date('Y') }} Sistema de Expedientes de Trámites y Citas (SETC). Todos los derechos reservados.
                </p>
                <div class="flex items-center gap-4">
                    <a href="{{ route('public.contacto') }}" class="hover:text-slate-300 transition-colors">Contacto y Horarios</a>
                    <span class="text-slate-700">•</span>
                    <a href="{{ route('public.privacidad') }}" class="hover:text-slate-300 transition-colors">Privacidad</a>
                    <span class="text-slate-700">•</span>
                    <a href="{{ route('tramites.index') }}" class="hover:text-slate-300 transition-colors">Mapa del Sitio</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- ═══════════════════════════════════════════════════════ ASISTENTE VIRTUAL IA ══ --}}
    @include('public.partials.chatbot')

    @stack('scripts')
</body>
</html>
