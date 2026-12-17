{{--
    Componente: x-setc-page-header
    Uso (portal público):
        <x-setc-page-header
            tag="Módulo de Gestión de Turnos"
            tag-folio="SETC-2025-8841"
            title="Agenda tu turno presencial o virtual"
            description="Elige la fecha y horario que mejor te convenga. ¡Solo te tomará 2 minutos!"
            icon="calendar_month">

            {{-- Slot de acción (esquina derecha) --}}
            <x-setc-button>Nueva Cita</x-setc-button>
        </x-setc-page-header>

    Uso (portal interno):
        <x-setc-page-header
            title="Gestión de Usuarios y Control de Accesos"
            description="Supervise el padrón de identidades institucionales."
            compact>

            <x-setc-button icon="download" variant="secondary">Exportar</x-setc-button>
            <x-setc-button icon="person_add">Nuevo Usuario</x-setc-button>
        </x-setc-page-header>

    Props:
        $title       string  — Título principal (h1)
        $description string  — Descripción
        $tag         string  — Etiqueta de módulo
        $tagFolio    string  — Código/folio secundario
        $icon        string  — Material Symbol decorativo
        $compact     bool    — Versión compacta para portal interno
        $glow        bool    — Efecto de glow de fondo (default: true en public)
--}}
@props([
    'title'       => '',
    'description' => '',
    'tag'         => null,
    'tagFolio'    => null,
    'icon'        => null,
    'compact'     => false,
    'glow'        => null,
])

@php
    $glow = $glow ?? !$compact;
    $padding = $compact ? 'p-6' : 'p-8';
@endphp

<div class="relative overflow-hidden rounded-xl {{ $padding }} shadow-sm bg-white dark:bg-[#22141a] border border-slate-200/80 dark:border-slate-800">

    {{-- Glow decorativo --}}
    @if($glow)
        <div class="absolute -right-20 -top-20 w-80 h-80 rounded-full pointer-events-none bg-[#9f2241]/10 dark:bg-[#9f2241]/15 blur-3xl" aria-hidden="true"></div>
    @endif

    <div class="relative z-10 flex flex-col {{ $compact ? 'lg:flex-row lg:items-center' : 'lg:flex-row lg:items-start' }} justify-between gap-6">

        {{-- Texto principal --}}
        <div class="space-y-2 flex-1 min-w-0">

            {{-- Tag / módulo --}}
            @if($tag || $tagFolio)
                <div class="flex flex-wrap items-center gap-2">
                    @if($tag)
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-label-sm bg-[#e5eeff] dark:bg-[#2a151d] text-[#69152b] dark:text-[#f7ebd4] border border-[#e8c6d0]/60 dark:border-[#bc955b]/40">
                            @if($icon)
                                <span class="material-symbols-outlined text-xs" aria-hidden="true">{{ $icon }}</span>
                            @else
                                <span class="w-1.5 h-1.5 rounded-full shrink-0 bg-emerald-600 dark:bg-emerald-400"></span>
                            @endif
                            <span>{{ $tag }}</span>
                        </div>
                    @endif
                    @if($tagFolio)
                        <span class="text-code-sm font-medium px-2 py-0.5 rounded bg-[#d3e4fe] dark:bg-slate-800 text-[#9f2241] dark:text-[#f0d8ab]">
                            {{ $tagFolio }}
                        </span>
                    @endif
                </div>
            @endif

            {{-- Título --}}
            @if($title)
                <h1 class="{{ $compact ? 'text-headline-md' : 'text-headline-xl' }} tracking-tight text-[#69152b] dark:text-white"
                    style="font-family: var(--font-display);">
                    {{ $title }}
                </h1>
            @endif

            {{-- Descripción --}}
            @if($description)
                <p class="text-body-md text-[#44474d] dark:text-slate-300" style="max-width: 65ch;">
                    {{ $description }}
                </p>
            @endif
        </div>

        {{-- Slot de acciones --}}
        @if($slot->isNotEmpty())
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                {{ $slot }}
            </div>
        @endif
    </div>
</div>
