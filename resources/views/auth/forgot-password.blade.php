@extends('layouts.public')

@section('title', 'Recuperar Contraseña')
@section('meta_description', 'Recupera el acceso a tu cuenta del portal SETC mediante enlace seguro.')

@section('breadcrumb')
    <a href="{{ route('home') }}" class="breadcrumb-item">SETC</a>
    <span class="breadcrumb-separator material-symbols-outlined">chevron_right</span>
    <span class="breadcrumb-item current">Recuperar Contraseña</span>
@endsection

@section('content')
<div class="min-h-[calc(100vh-14rem)] flex items-center justify-center py-12 px-6 lg:px-12">
    <div class="w-full max-w-md space-y-8">
        <div class="bg-white dark:bg-[#1f1218] rounded-2xl shadow-sm border border-slate-200/80 dark:border-slate-800 p-8 sm:p-10 relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1.5 bg-[#9f2241]"></div>

            <div class="space-y-3 text-center mb-8">
                <div class="inline-flex w-12 h-12 rounded-xl bg-[#fdf2f5] dark:bg-[#2a151d] items-center justify-center text-[#9f2241] dark:text-[#f0d8ab] mb-1 shadow-sm">
                    <span class="material-symbols-outlined text-2xl">key</span>
                </div>
                <h1 class="text-2xl font-bold tracking-tight text-[#69152b] dark:text-white" style="font-family: var(--font-display);">
                    Recuperar Contraseña
                </h1>
                <p class="text-sm text-[#44474d] dark:text-slate-400">
                    Ingresa el correo electrónico asociado a tu cuenta y te enviaremos las instrucciones de restablecimiento.
                </p>
            </div>

            @if (session('status'))
                <div class="mb-6 p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 text-sm flex items-start gap-3">
                    <span class="material-symbols-outlined text-emerald-600 dark:text-emerald-400 text-lg shrink-0 mt-0.5">check_circle</span>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST" class="space-y-5">
                @csrf

                <div class="space-y-1.5">
                    <label for="email" class="block text-sm font-semibold text-[#69152b] dark:text-slate-200">
                        Correo Electrónico
                    </label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 text-lg pointer-events-none">mail</span>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autofocus
                               placeholder="tu.correo@dominio.com"
                               class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-[#160c10] text-slate-900 dark:text-white placeholder:text-slate-400 dark:placeholder:text-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-[#9f2241] focus:border-transparent transition-all @error('email') border-rose-400 ring-1 ring-rose-400 @enderror">
                    </div>
                    @error('email')
                        <p class="text-xs text-rose-600 dark:text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="w-full h-11 bg-[#69152b] dark:bg-[#9f2241] hover:bg-[#821b35] dark:hover:bg-[#b5284c] text-white rounded-lg font-semibold text-sm transition-all duration-200 flex items-center justify-center gap-2 shadow-sm hover:shadow active:scale-[0.99] focus:outline-none focus:ring-2 focus:ring-[#9f2241] focus:ring-offset-2 cursor-pointer">
                    <span class="material-symbols-outlined text-lg">send</span>
                    <span>Enviar Enlace de Recuperación</span>
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-slate-100 dark:border-slate-800 text-center">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-sm text-[#9f2241] dark:text-[#e5b869] font-semibold hover:underline">
                    <span class="material-symbols-outlined text-base">arrow_back</span>
                    <span>Regresar al inicio de sesión</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
