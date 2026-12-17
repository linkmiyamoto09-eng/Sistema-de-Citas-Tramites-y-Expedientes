<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('code') — @yield('title') | SETC</title>
    <script>
        (function () {
            var t = localStorage.getItem('theme');
            if (t === 'dark' || (!t && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    <style>
        body { margin: 0; font-family: system-ui, -apple-system, sans-serif; background: #f8fafc; color: #0f172a; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 1.5rem; }
        html.dark body { background: #120a0d; color: #f1f5f9; }
        .card { max-width: 28rem; width: 100%; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 1rem; padding: 2rem; text-align: center; box-shadow: 0 10px 25px rgba(15, 23, 42, 0.06); }
        html.dark .card { background: #22141a; border-color: #1e293b; }
        .code { font-size: 3rem; font-weight: 800; color: #9f2241; line-height: 1; margin-bottom: 0.75rem; }
        html.dark .code { color: #60a5fa; }
        h1 { font-size: 1.25rem; font-weight: 700; margin: 0 0 0.5rem; }
        p { font-size: 0.875rem; color: #475569; line-height: 1.6; margin: 0 0 1.5rem; }
        html.dark p { color: #94a3b8; }
        .actions { display: flex; gap: 0.75rem; justify-content: center; flex-wrap: wrap; }
        a.btn { display: inline-block; padding: 0.65rem 1.25rem; border-radius: 0.75rem; background: #69152b; color: #ffffff; text-decoration: none; font-size: 0.8125rem; font-weight: 600; }
        html.dark a.btn { background: #2563eb; }
        a.btn-sec { display: inline-block; padding: 0.65rem 1.25rem; border-radius: 0.75rem; border: 1px solid #cbd5e1; color: #334155; text-decoration: none; font-size: 0.8125rem; font-weight: 600; }
        html.dark a.btn-sec { border-color: #334155; color: #e2e8f0; }
    </style>
</head>
<body>
    <main class="card">
        <div class="code">@yield('code')</div>
        <h1>@yield('title')</h1>
        <p>@yield('message')</p>
        <div class="actions">
            <a href="{{ url('/') }}" class="btn">Ir al Inicio</a>
            <a href="javascript:history.back()" class="btn-sec">Volver atrás</a>
        </div>
    </main>
</body>
</html>

