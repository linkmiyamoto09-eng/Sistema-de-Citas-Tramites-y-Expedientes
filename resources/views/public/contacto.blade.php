@extends('layouts.public')

@section('title', 'Contacto y Horarios de Atención')
@section('meta_description', 'Información institucional, horarios de ventanilla, ubicación y canales de contacto del Sistema de Expedientes de Trámites y Citas (SETC).')

@section('breadcrumb')
    <a href="{{ route('home') }}" class="breadcrumb-item">SETC</a>
    <span class="breadcrumb-separator material-symbols-outlined">chevron_right</span>
    <span class="breadcrumb-item current">Contacto y Horarios</span>
@endsection

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 w-full space-y-8">
    <div class="bg-white dark:bg-[#22141a] rounded-2xl border border-slate-200/80 dark:border-slate-800 p-6 sm:p-8 shadow-xs space-y-3">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#fdf2f5] dark:bg-[#2a151d] text-[#9f2241] dark:text-[#f0d8ab] text-xs font-semibold">
            <span class="material-symbols-outlined text-sm">support_agent</span>
            Atención Institucional
        </span>
        <h1 class="text-2xl font-bold text-[#69152b] dark:text-white" style="font-family: var(--font-display);">
            Información de la Organización, Horarios y Contacto
        </h1>
        <p class="text-sm text-slate-600 dark:text-slate-300 max-w-3xl">
            El Sistema de Expedientes de Trámites y Citas (SETC) opera la ventanilla única digital para la recepción, evaluación técnica y programación de comparecencias presenciales.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-white dark:bg-[#22141a] rounded-2xl border border-slate-200/80 dark:border-slate-800 p-6 shadow-xs space-y-2">
            <div class="w-10 h-10 rounded-xl bg-[#fdf2f5] dark:bg-[#2a151d] text-[#9f2241] dark:text-[#e5b869] flex items-center justify-center">
                <span class="material-symbols-outlined">schedule</span>
            </div>
            <h2 class="text-base font-bold text-[#69152b] dark:text-white">Horarios de Ventanilla</h2>
            <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                <strong>Lunes a Viernes:</strong> 08:30 a 16:30 hrs.<br>
                <strong>Portal Digital:</strong> Disponible 24/7 para registro y seguimiento de expedientes.
            </p>
        </div>

        <div class="bg-white dark:bg-[#22141a] rounded-2xl border border-slate-200/80 dark:border-slate-800 p-6 shadow-xs space-y-2">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                <span class="material-symbols-outlined">location_on</span>
            </div>
            <h2 class="text-base font-bold text-[#69152b] dark:text-white">Sede Presencial</h2>
            <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                <strong>Sede Central SETC</strong><br>
                Av. Universidad Tecnológica s/n, Texcoco, Estado de México.<br>
                Ventanilla 04 y 08 • Mesa de Control.
            </p>
        </div>

        <div class="bg-white dark:bg-[#22141a] rounded-2xl border border-slate-200/80 dark:border-slate-800 p-6 shadow-xs space-y-2">
            <div class="w-10 h-10 rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                <span class="material-symbols-outlined">mail</span>
            </div>
            <h2 class="text-base font-bold text-[#69152b] dark:text-white">Canales de Contacto</h2>
            <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                <strong>Correo institucional:</strong> atencion@setc.gob.mx<br>
                <strong>Teléfono:</strong> (595) 000-0000 ext. 104<br>
                <strong>Asistencia en línea:</strong> Chat IA disponible en el portal.
            </p>
        </div>
    </div>
</div>
@endsection

