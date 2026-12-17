<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\Solicitud;
use App\Models\Usuario;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TimelineActualizacionMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly Usuario $usuario,
        public readonly Solicitud $solicitud,
        public readonly string $fase,
        public readonly string $titulo,
        public readonly string $mensaje,
        public readonly string $urlSeguimiento,
        public readonly ?string $detalleExtra = null,
    ) {}

    public function envelope(): Envelope
    {
        $folio = $this->solicitud->folio?->Codigo_Folio ?? "EXP-{$this->solicitud->ID_Solicitud}";

        return new Envelope(
            subject: "Actualización de Trámite {$folio} — {$this->titulo} | SETC",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.timeline-actualizacion',
        );
    }
}

