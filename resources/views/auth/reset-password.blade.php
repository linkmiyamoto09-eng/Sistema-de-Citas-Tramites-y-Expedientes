@extends('layouts.public')

@section('title', 'Restablecer Contraseña')
@section('meta_description', 'Define una nueva contraseña para tu cuenta SETC.')

@section('breadcrumb')
    <a href="{{ route('home') }}" class="breadcrumb-item">SETC</a>
    <span class="breadcrumb-separator material-symbols-outlined">chevron_right</span>
    <span class="breadcrumb-item current">Nueva Contraseña</span>
@endsection

@section('content')
<div class="min-h-[calc(100vh-14rem)] flex items-center justify-center py-12 px-6 lg:px-12">
    <div class="w-full max-w-md space-y-8">
        <div class="bg-white dark:bg-[#1f1218] rounded-2xl shadow-sm border border-slate-200/80 dark:border-slate-800 p-8 sm:p-10 relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1.5 bg-[#9f2241]"></div>

            <div class="space-y-3 text-center mb-8">
                <div class="inline-flex w-12 h-12 rounded-xl bg-[#fdf2f5] dark:bg-[#2a151d] items-center justify-center text-[#9f2241] dark:text-[#f0d8ab] mb-1 shadow-sm">
                    <span class="material-symbols-outlined text-2xl">lock_reset</span>
                </div>
                <h1 class="text-2xl font-bold tracking-tight text-[#69152b] dark:text-white" style="font-family: var(--font-display);">
                    Crear Nueva Contraseña
                </h1>
                <p class="text-sm text-[#44474d] dark:text-slate-400">
                    Establece tu nueva credencial de seguridad de al menos 8 caracteres.
                </p>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-200 text-sm">
                    <span class="font-semibold block">Error de validación:</span>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('password.update') }}" method="POST" class="space-y-5">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="space-y-1.5">
                    <label for="email" class="block text-sm font-semibold text-[#69152b] dark:text-slate-200">
                        Confirmar Correo Electrónico
                    </label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email', $email ?? '') }}"
                           required
                           class="w-full px-4 py-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#160c10] text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#9f2241]">
                </div>

                <div class="space-y-1.5">
                    <label for="password" class="block text-sm font-semibold text-[#69152b] dark:text-slate-200">
                        Nueva Contraseña
                    </label>
                    <input type="password"
                           id="password"
                           name="password"
                           required
                           placeholder="Mínimo 8 caracteres"
                           class="w-full px-4 py-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#160c10] text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#9f2241]">
                </div>

                <div class="space-y-1.5">
                    <label for="password_confirmation" class="block text-sm font-semibold text-[#69152b] dark:text-slate-200">
                        Repetir Nueva Contraseña
                    </label>
                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           required
                           class="w-full px-4 py-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#160c10] text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#9f2241]">
                </div>

                <button type="submit"
                        class="w-full h-11 bg-[#9f2241] hover:bg-[#7a1932] text-white rounded-lg font-semibold text-sm transition-all duration-200 flex items-center justify-center gap-2 shadow-sm cursor-pointer">
                    <span class="material-symbols-outlined text-lg">check_circle</span>
                    <span>Actualizar Contraseña</span>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
