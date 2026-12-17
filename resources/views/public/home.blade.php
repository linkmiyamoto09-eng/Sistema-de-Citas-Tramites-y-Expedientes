@extends('layouts.public')

@section('title', 'Ventanilla Única Digital')
@section('meta_description', 'Portal ciudadano de SETC: inicia solicitudes telemáticas, consulta tus expedientes y agenda citas presenciales o virtuales.')

@section('breadcrumb')
    <span class="hover:text-on-surface cursor-pointer">SETC</span>
    <span class="material-symbols-outlined text-xs">chevron_right</span>
    <span class="text-on-surface font-semibold">Ventanilla Digital</span>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-12 py-5 sm:py-8 w-full space-y-8 sm:space-y-12">

    {{-- ══════════════════════════════════════════ HERO INSTITUCIONAL SPLIT ══ --}}
    <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#fdf2f5] via-white to-[#fdf8ef] dark:from-[#160d10] dark:via-[#1d1015] dark:to-[#26141b] border border-[#e8d5db] dark:border-[#3d242d] border-t-4 border-t-[#9f2241] dark:border-t-[#bc955b] shadow-sm p-5 sm:p-8 lg:p-10">
        <div class="absolute -right-16 -top-16 w-80 h-80 rounded-full bg-[#9f2241]/10 dark:bg-[#bc955b]/10 blur-3xl pointer-events-none"></div>

        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            {{-- Columna Principal: Bienvenida & Buscador --}}
            <div class="lg:col-span-7 space-y-5">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white dark:bg-[#24151b] text-[#69152b] dark:text-[#e5b869] text-xs font-semibold shadow-2xs border border-[#bc955b]/50 dark:border-[#bc955b]/40">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Ventanilla Única Digital Ciudadana</span>
                </div>

                <div class="space-y-2">
                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#69152b] dark:text-white tracking-tight leading-tight" style="font-family: var(--font-display);">
                        @auth
                            Bienvenido, {{ auth()->user()->Nombre ?? auth()->user()->name }}.
                        @else
                            Portal Institucional de Trámites y Citas (SETC).
                        @endauth
                        <span class="text-[#9f2241] dark:text-[#e5b869] block font-semibold text-xl sm:text-2xl lg:text-3xl mt-1">
                            ¿Qué gestión deseas realizar hoy?
                        </span>
                    </h1>
                    <p class="text-slate-600 dark:text-[#d7c9ce] text-sm lg:text-base leading-relaxed max-w-2xl">
                        Realiza tus trámites institucionales 100% en línea, sin intermediarios, con trazabilidad garantizada por firma digital y pase QR.
                    </p>
                </div>

                {{-- Buscador Principal --}}
                <div class="pt-1">
                    <form action="{{ route('tramites.index') }}" method="GET" class="relative flex items-center shadow-sm rounded-xl bg-white dark:bg-[#130b0e] border border-slate-300 dark:border-[#4a2e38] focus-within:border-[#9f2241] dark:focus-within:border-[#bc955b] focus-within:ring-2 focus-within:ring-[#9f2241]/20 overflow-hidden transition-all">
                        <span class="material-symbols-outlined text-[#9f2241] dark:text-[#e5b869] ml-4 mr-2 text-xl select-none">search</span>
                        <input type="text"
                               name="buscar"
                               value="{{ request('buscar') }}"
                               class="w-full py-3.5 pr-4 bg-transparent text-sm text-[#69152b] dark:text-white placeholder:text-slate-400 dark:placeholder:text-[#8f7780] focus:outline-none"
                               placeholder="Buscar por trámite, norma o palabra clave (ej. Licencia, ITSE, Catastro)..." />
                        <button type="submit" class="m-1.5 setc-btn-primary !py-2.5 !px-5 !text-xs shrink-0">
                            <span class="material-symbols-outlined text-sm">search</span>
                            <span>Buscar</span>
                        </button>
                    </form>

                    {{-- Búsquedas Frecuentes / Chips --}}
                    <div class="flex items-center gap-2 mt-3 flex-wrap text-xs">
                        <span class="text-slate-500 dark:text-[#b29ea6] font-medium">Sugerencias:</span>
                        <a href="{{ route('tramites.index', ['buscar' => 'Licencia']) }}" class="px-2.5 py-1 rounded-lg bg-white dark:bg-[#24151b] text-slate-700 dark:text-[#e5d8dc] hover:bg-[#fdf2f5] dark:hover:bg-[#321d25] hover:text-[#9f2241] dark:hover:text-[#e5b869] border border-slate-200 dark:border-[#4a2e38] transition-colors font-medium">
                            Licencia de Funcionamiento
                        </a>
                        <a href="{{ route('tramites.index', ['buscar' => 'ITSE']) }}" class="px-2.5 py-1 rounded-lg bg-white dark:bg-[#24151b] text-slate-700 dark:text-[#e5d8dc] hover:bg-[#fdf2f5] dark:hover:bg-[#321d25] hover:text-[#9f2241] dark:hover:text-[#e5b869] border border-slate-200 dark:border-[#4a2e38] transition-colors font-medium">
                            Inspección Técnica ITSE
                        </a>
                        <a href="{{ route('tramites.index', ['buscar' => 'Ambiental']) }}" class="px-2.5 py-1 rounded-lg bg-white dark:bg-[#24151b] text-slate-700 dark:text-[#e5d8dc] hover:bg-[#fdf2f5] dark:hover:bg-[#321d25] hover:text-[#9f2241] dark:hover:text-[#e5b869] border border-slate-200 dark:border-[#4a2e38] transition-colors font-medium">
                            Certificación Ambiental
                        </a>
                        <a href="{{ route('tramites.index', ['buscar' => 'Copia']) }}" class="px-2.5 py-1 rounded-lg bg-white dark:bg-[#24151b] text-slate-700 dark:text-[#e5d8dc] hover:bg-[#fdf2f5] dark:hover:bg-[#321d25] hover:text-[#9f2241] dark:hover:text-[#e5b869] border border-slate-200 dark:border-[#4a2e38] transition-colors font-medium">
                            Copia Certificada
                        </a>
                    </div>
                </div>
            </div>

            {{-- Columna Derecha: Guía Rápida de Ventanilla --}}
            <div class="lg:col-span-5">
                <div class="setc-window">
                    <div class="setc-window-header !py-3.5 !px-5">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[#f0d8ab] text-lg">verified_user</span>
                            <span class="text-xs font-bold uppercase tracking-wider">Ruta de Atención Digital</span>
                        </div>
                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded bg-white/15 text-[#f7ebd4]">3 Pasos</span>
                    </div>
                    <div class="p-5 space-y-3.5 text-xs">
                        <div class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-lg bg-[#fdf2f5] dark:bg-[#2f1c23] text-[#9f2241] dark:text-[#e5b869] font-bold flex items-center justify-center shrink-0 border border-[#bc955b]/40">1</span>
                            <div>
                                <p class="font-bold text-[#69152b] dark:text-white">Elige tu trámite oficial</p>
                                <p class="text-slate-500 dark:text-[#b29ea6]">Consulta requisitos vigentes y plazos de respuesta SLA.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-lg bg-[#fdf2f5] dark:bg-[#2f1c23] text-[#9f2241] dark:text-[#e5b869] font-bold flex items-center justify-center shrink-0 border border-[#bc955b]/40">2</span>
                            <div>
                                <p class="font-bold text-[#69152b] dark:text-white">Carga tu expediente digital</p>
                                <p class="text-slate-500 dark:text-[#b29ea6]">Recibe seguimiento por correo en cada etapa de revisión.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-lg bg-[#fdf2f5] dark:bg-[#2f1c23] text-[#9f2241] dark:text-[#e5b869] font-bold flex items-center justify-center shrink-0 border border-[#bc955b]/40">3</span>
                            <div>
                                <p class="font-bold text-[#69152b] dark:text-white">Agenda cita con pase QR</p>
                                <p class="text-slate-500 dark:text-[#b29ea6]">Turnos cada 15 minutos con atención ágil en ventanilla.</p>
                            </div>
                        </div>
                        <div class="pt-2 border-t border-slate-100 dark:border-[#38222a] flex items-center gap-2">
                            <a href="{{ route('tramites.index') }}" class="flex-1 setc-btn-primary !py-2 !text-xs justify-center">Explorar Catálogo</a>
                            <a href="{{ route('expedientes.index') }}" class="flex-1 setc-btn-outline !py-2 !text-xs justify-center">Mis Expedientes</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════ CATÁLOGO DE TRÁMITES DISPONIBLES ══ --}}
    <section class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-200 dark:border-[#38222a] pb-4">
            <div>
                <h2 class="text-xl lg:text-2xl font-bold text-[#69152b] dark:text-white tracking-tight" style="font-family: var(--font-display);">
                    Catálogo Oficial de Trámites y Procedimientos
                </h2>
                <p class="text-xs text-slate-500 dark:text-[#b29ea6] mt-0.5">
                    Selecciona un trámite para consultar sus requisitos obligatorios o iniciar tu solicitud telemática.
                </p>
            </div>
            <a href="{{ route('tramites.index') }}" class="setc-btn-outline !py-1.5 !px-3.5 !text-xs shrink-0">
                <span>Ver todos los trámites</span>
                <span class="material-symbols-outlined text-sm">arrow_forward</span>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @php
                $tramitesCatalogo = $tramites ?? \App\Models\TipoTramite::where('Estado_Tipo_Tr', 'Activo')->with(['versiones' => fn($q) => $q->where('Estado_Ver_Tr', 'Vigente')->with('requisitos')])->get();
            @endphp
            @forelse ($tramitesCatalogo as $tramite)
                @php
                    $version = $tramite->versiones->where('Estado_Ver_Tr', 'Vigente')->first() ?? $tramite->versiones->first();
                    $reqsCount = $version ? $version->requisitos->count() : 0;
                @endphp
                <div class="bg-white dark:bg-[#180e12] rounded-xl border border-slate-200/90 dark:border-[#38222a] border-t-4 border-t-[#9f2241] dark:border-t-[#bc955b] p-6 shadow-xs hover:shadow-md transition-all flex flex-col justify-between group">
                    <div class="space-y-4">
                        <div class="flex items-start justify-between">
                            <div class="w-11 h-11 rounded-xl bg-[#fdf2f5] dark:bg-[#2a151d] text-[#69152b] dark:text-[#e5b869] border border-[#bc955b]/30 flex items-center justify-center group-hover:bg-[#9f2241] group-hover:text-white transition-colors">
                                <span class="material-symbols-outlined text-2xl">description</span>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                                100% Digital
                            </span>
                        </div>

                        <div>
                            <h3 class="text-base font-bold text-[#69152b] dark:text-white group-hover:text-[#9f2241] dark:group-hover:text-[#e5b869] transition-colors leading-snug">
                                {{ $tramite->Nombre }}
                            </h3>
                            <p class="text-xs text-slate-500 dark:text-[#b29ea6] mt-1 line-clamp-2 leading-relaxed">
                                {{ $tramite->Descripcion ?? 'Procedimiento administrativo oficial conforme a la normativa vigente.' }}
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 text-[11px] text-slate-500 dark:text-[#b29ea6]">
                            @if ($version)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-slate-100 dark:bg-[#24151b] font-mono text-slate-700 dark:text-[#d7c9ce]">
                                    v{{ $version->No_Version }}
                                </span>
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-[#fdf2f5] dark:bg-[#2a151d] text-[#9f2241] dark:text-[#e5b869] font-semibold border border-[#bc955b]/30">
                                    <span class="material-symbols-outlined text-xs">checklist</span>
                                    {{ $reqsCount }} {{ Str::plural('requisito', $reqsCount) }}
                                </span>
                            @endif
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-slate-100 dark:bg-[#24151b] text-slate-600 dark:text-[#b29ea6]">
                                <span class="material-symbols-outlined text-xs">schedule</span>
                                48h - 72h SLA
                            </span>
                        </div>
                    </div>

                    <div class="pt-5 mt-5 border-t border-slate-100 dark:border-[#38222a] flex items-center justify-between">
                        <a href="{{ route('tramites.show', $tramite->ID_Tipo_Tramite) }}" class="text-xs font-semibold text-[#9f2241] dark:text-[#e5b869] hover:underline flex items-center gap-1">
                            <span>Requisitos</span>
                            <span class="material-symbols-outlined text-sm">chevron_right</span>
                        </a>

                        @auth
                            <a href="{{ route('solicitudes.create', $tramite->ID_Tipo_Tramite) }}" class="setc-btn-primary !py-2 !px-3.5 !text-xs">
                                <span>Iniciar Trámite</span>
                                <span class="material-symbols-outlined text-sm">arrow_forward</span>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="setc-btn-primary !py-2 !px-3.5 !text-xs">
                                <span>Iniciar Trámite</span>
                                <span class="material-symbols-outlined text-sm">arrow_forward</span>
                            </a>
                        @endauth
                    </div>
                </div>
            @empty
                <div class="col-span-full py-16 text-center space-y-3 bg-white dark:bg-[#180e12] rounded-2xl border border-slate-200 dark:border-[#38222a]">
                    <span class="material-symbols-outlined text-4xl text-slate-400">search_off</span>
                    <p class="text-base font-semibold text-[#69152b] dark:text-white">No se encontraron trámites registrados.</p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- ══════════════════════════════════════════ ACCESOS RÁPIDOS COMPLEMENTARIOS ══ --}}
    <section class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Tarjeta: Consultar Mis Expedientes --}}
        <div class="p-6 rounded-xl bg-gradient-to-br from-white to-[#fdf2f5] dark:from-[#180e12] dark:to-[#241219] border border-slate-200 dark:border-[#38222a] border-l-4 border-l-[#9f2241] shadow-xs flex items-center justify-between gap-4">
            <div class="space-y-2">
                <div class="w-10 h-10 rounded-xl bg-[#9f2241] text-white flex items-center justify-center border border-[#bc955b]/50">
                    <span class="material-symbols-outlined text-xl">folder_shared</span>
                </div>
                <h3 class="text-base font-bold text-[#69152b] dark:text-white">¿Ya iniciaste un trámite?</h3>
                <p class="text-xs text-slate-500 dark:text-[#b29ea6]">Consulta el estado, observaciones y dictámenes de tus expedientes ingresando con tu cuenta.</p>
                <div class="pt-2">
                    <a href="{{ route('expedientes.index') }}" class="setc-btn-primary !py-2 !px-4 !text-xs">
                        <span>Ver Mis Expedientes</span>
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Tarjeta: Agendar Cita Presencial / Virtual --}}
        <div class="p-6 rounded-xl bg-gradient-to-br from-white to-[#fdf8ef] dark:from-[#180e12] dark:to-[#221911] border border-slate-200 dark:border-[#38222a] border-l-4 border-l-[#bc955b] shadow-xs flex items-center justify-between gap-4">
            <div class="space-y-2">
                <div class="w-10 h-10 rounded-xl bg-[#bc955b] text-[#2c1d07] flex items-center justify-center">
                    <span class="material-symbols-outlined text-xl">event_available</span>
                </div>
                <h3 class="text-base font-bold text-[#69152b] dark:text-white">Atención Ciudadana y Citas</h3>
                <p class="text-xs text-slate-500 dark:text-[#b29ea6]">Agenda tu turno presencial en ventanilla o telemático por videoconferencia con los especialistas.</p>
                <div class="pt-2">
                    <a href="{{ route('citas.create') }}" class="setc-btn-gold !py-2 !px-4 !text-xs">
                        <span>Agendar Turno Digital</span>
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
