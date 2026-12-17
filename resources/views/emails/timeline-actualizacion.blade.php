<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualización de Expediente — SETC</title>
    <style>
        body { margin: 0; padding: 0; background-color: #f3f4f6; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
        .wrapper { max-width: 600px; margin: 36px auto; padding: 0 16px; }
        .card { background: #ffffff; border-radius: 14px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); border: 1px solid #e5e7eb; }
        .header { background: linear-gradient(135deg, #7a1932 0%, #9f2241 100%); padding: 30px 36px; text-align: center; border-bottom: 4px solid #bc955b; }
        .badge { display: inline-block; background: rgba(188,149,91,0.25); color: #fdf8ef; border: 1px solid #bc955b; padding: 4px 12px; border-radius: 999px; font-size: 11px; font-weight: 700; letter-spacing: 0.4px; margin-bottom: 10px; }
        .header h1 { margin: 0; color: #ffffff; font-size: 20px; font-weight: 700; }
        .header p { margin: 6px 0 0; color: #f9dfe5; font-size: 12px; }
        .body { padding: 32px 36px; color: #333333; }
        .greeting { font-size: 15px; font-weight: 600; margin: 0 0 12px; color: #1f2937; }
        .text { font-size: 14px; line-height: 1.6; color: #4b5563; margin: 0 0 20px; }
        .info-box { background: #fdf8ef; border: 1px solid #e6d3b3; border-left: 4px solid #9f2241; border-radius: 8px; padding: 14px 18px; margin-bottom: 22px; }
        .info-box p { margin: 4px 0; font-size: 13px; color: #333333; }
        .btn-wrap { text-align: center; margin: 26px 0 16px; }
        .btn { display: inline-block; background: #9f2241; color: #ffffff; text-decoration: none; padding: 13px 30px; border-radius: 8px; font-size: 14px; font-weight: 700; }
        .footer { background: #f8fafc; border-top: 1px solid #e5e7eb; padding: 18px 36px; text-align: center; }
        .footer p { margin: 0; font-size: 11px; color: #6b7280; line-height: 1.6; }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="card">
        <div class="header">
            <span class="badge">{{ $fase }}</span>
            <h1>{{ $titulo }}</h1>
            <p>Sistema de Expedientes de Trámites y Citas (SETC)</p>
        </div>
        <div class="body">
            <p class="greeting">Hola, {{ $usuario->Nombre }}:</p>
            <p class="text">{{ $mensaje }}</p>

            <div class="info-box">
                <p><strong>Folio del expediente:</strong> {{ $solicitud->folio?->Codigo_Folio ?? "EXP-{$solicitud->ID_Solicitud}" }}</p>
                <p><strong>Trámite:</strong> {{ $solicitud->versionTramite?->tipoTramite?->Nombre ?? 'Trámite Institucional' }}</p>
                <p><strong>Estado actual:</strong> {{ str_replace('_', ' ', $solicitud->Estado_Solicitud) }}</p>
                @if(!empty($detalleExtra))
                    <p><strong>Detalle:</strong> {{ $detalleExtra }}</p>
                @endif
            </div>

            <div class="btn-wrap">
                <a href="{{ $urlSeguimiento }}" class="btn">Consultar Línea de Tiempo</a>
            </div>
        </div>
        <div class="footer">
            <p>
                <strong>SETC — Portal Ciudadano de Trámites y Servicios</strong><br>
                Este es un mensaje automático de seguimiento. Por favor no respondas a este correo.
            </p>
        </div>
    </div>
</div>
</body>
</html>

