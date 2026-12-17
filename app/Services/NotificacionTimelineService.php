<?php

declare(strict_types=1);

namespace App\Services;

use App\Mail\TimelineActualizacionMail;
use App\Models\Solicitud;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotificacionTimelineService
{
    /**
     * Envía una notificación por correo al solicitante sobre el avance de su expediente.
     */
    public static function notificar(
        Solicitud $solicitud,
        string $fase,
        string $titulo,
        string $mensaje,
        ?string $detalleExtra = null,
    ): void {
        try {
            $solicitud->loadMissing(['solicitante', 'folio', 'versionTramite.tipoTramite']);
            $solicitante = $solicitud->solicitante;

            if (! $solicitante || empty($solicitante->Email)) {
                return;
            }

            $folio = $solicitud->folio?->Codigo_Folio;
            $urlSeguimiento = $folio
                ? route('expedientes.show', ['codigoFolio' => $folio])
                : route('expedientes.index');

            Mail::to($solicitante->Email)->send(new TimelineActualizacionMail(
                usuario: $solicitante,
                solicitud: $solicitud,
                fase: $fase,
                titulo: $titulo,
                mensaje: $mensaje,
                urlSeguimiento: $urlSeguimiento,
                detalleExtra: $detalleExtra,
            ));
        } catch (\Throwable $e) {
            Log::warning("NotificacionTimelineService: No se pudo enviar correo de actualización para solicitud #{$solicitud->ID_Solicitud}: ".$e->getMessage());
        }
    }
}

