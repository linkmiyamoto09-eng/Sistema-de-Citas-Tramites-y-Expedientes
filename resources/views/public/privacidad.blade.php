@extends('layouts.public')

@section('title', 'Aviso de Privacidad Integral')
@section('meta_description', 'Aviso de Privacidad Integral sobre el tratamiento y protección de datos personales en el Sistema de Expedientes de Trámites y Citas (SETC).')

@section('breadcrumb')
    <a href="{{ route('home') }}" class="breadcrumb-item">SETC</a>
    <span class="breadcrumb-separator material-symbols-outlined">chevron_right</span>
    <span class="breadcrumb-item current">Aviso de Privacidad</span>
@endsection

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 w-full space-y-6">
    <div class="bg-white dark:bg-[#111f33] rounded-2xl border border-slate-200/80 dark:border-slate-800 p-6 sm:p-8 shadow-xs space-y-6">
        <div class="border-b border-slate-100 dark:border-slate-800 pb-4 space-y-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#eff4ff] dark:bg-blue-950/60 text-[#0051d5] dark:text-blue-300 text-xs font-semibold">
                <span class="material-symbols-outlined text-sm">shield</span>
                Protección de Datos Personales
            </span>
            <h1 class="text-2xl font-bold text-[#001229] dark:text-white" style="font-family: var(--font-display);">
                Aviso de Privacidad Integral
            </h1>
            <p class="text-xs text-slate-500 dark:text-slate-400">
                Sistema de Expedientes de Trámites y Citas (SETC) • Última actualización: {{ date('Y') }}
            </p>
        </div>

        <div class="space-y-5 text-sm text-slate-700 dark:text-slate-300 leading-relaxed">
            <section class="space-y-1.5">
                <h2 class="text-base font-bold text-[#001229] dark:text-white">1. Responsable del tratamiento</h2>
                <p>
                    La Dirección de Atención Ciudadana y Gestión Documental, a través del <strong>Sistema de Expedientes de Trámites y Citas (SETC)</strong>, es responsable del tratamiento y resguardo de los datos personales recabados en esta plataforma digital.
                </p>
            </section>

            <section class="space-y-1.5">
                <h2 class="text-base font-bold text-[#001229] dark:text-white">2. Datos personales recabados</h2>
                <p>
                    Para la gestión de trámites y citas se solicitan únicamente datos de identificación y contacto (nombre completo, correo electrónico), así como los documentos digitales en formato PDF requeridos por cada procedimiento administrativo.
                </p>
            </section>

            <section class="space-y-1.5">
                <h2 class="text-base font-bold text-[#001229] dark:text-white">3. Finalidades del tratamiento</h2>
                <ul class="list-disc list-inside space-y-1 text-slate-600 dark:text-slate-300">
                    <li>Registrar y dar seguimiento en línea a las solicitudes de trámites ciudadanos.</li>
                    <li>Validar requisitos documentales, emitir observaciones y generar resoluciones oficiales.</li>
                    <li>Programar citas de atención presencial y emitir pases digitales verificables mediante código QR.</li>
                    <li>Mantener la trazabilidad institucional en bitácora para fines de auditoría y rendición de cuentas.</li>
                </ul>
            </section>

            <section class="space-y-1.5">
                <h2 class="text-base font-bold text-[#001229] dark:text-white">4. Derechos ARCO y medios de contacto</h2>
                <p>
                    El titular podrá ejercer sus derechos de Acceso, Rectificación, Cancelación u Oposición (ARCO) directamente en la Ventanilla 08 de la Sede Central o mediante nuestra sección de <a href="{{ route('public.contacto') }}" class="text-[#0051d5] dark:text-blue-400 font-semibold hover:underline">Contacto y Horarios</a>.
                </p>
            </section>
        </div>
    </div>
</div>
@endsection

