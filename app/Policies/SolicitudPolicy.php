<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Solicitud;
use App\Models\Usuario;

class SolicitudPolicy
{
    /**
     * Determina si el usuario puede consultar el expediente.
     */
    public function view(Usuario $usuario, Solicitud $solicitud): bool
    {
        if ($usuario->esAdministrador() || $usuario->esSupervisor()) {
            return true;
        }

        if ($usuario->esRevisor()) {
            return $solicitud->asignaciones()
                ->where('ID_Revisor', $usuario->ID_Usuarios)
                ->where(fn ($q) => $q->where('Estado_Asignacion', 'Activo')->orWhereNull('Estado_Asignacion'))
                ->exists();
        }

        return (int) $solicitud->ID_Solicitante === (int) $usuario->ID_Usuarios;
    }

    /**
     * Determina si el usuario puede evaluar o dictaminar el expediente.
     */
    public function evaluate(Usuario $usuario, Solicitud $solicitud): bool
    {
        if ($usuario->esAdministrador()) {
            return true;
        }

        if (! $usuario->esRevisor() || $usuario->esSupervisor()) {
            return false;
        }

        return $solicitud->asignaciones()
            ->where('ID_Revisor', $usuario->ID_Usuarios)
            ->where(fn ($q) => $q->where('Estado_Asignacion', 'Activo')->orWhereNull('Estado_Asignacion'))
            ->exists();
    }

    /**
     * Determina si el usuario puede formalizar la resolución final.
     */
    public function resolve(Usuario $usuario, Solicitud $solicitud): bool
    {
        return $usuario->esSupervisor() || $usuario->esAdministrador();
    }
}
