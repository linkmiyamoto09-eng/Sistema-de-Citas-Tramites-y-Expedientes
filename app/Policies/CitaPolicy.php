<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Cita;
use App\Models\Usuario;

class CitaPolicy
{
    /**
     * Determina si el usuario puede ver el pase digital de la cita.
     */
    public function view(Usuario $usuario, Cita $cita): bool
    {
        if ($usuario->esAdministrador() || $usuario->esSupervisor()) {
            return true;
        }

        if ($usuario->esRevisor()) {
            if ((int) $cita->ID_Revisor === (int) $usuario->ID_Usuarios) {
                return true;
            }

            return $cita->ID_Revisor === null
                && $cita->solicitud !== null
                && $cita->solicitud->asignaciones()
                    ->where('ID_Revisor', $usuario->ID_Usuarios)
                    ->where(fn ($q) => $q->where('Estado_Asignacion', 'Activo')->orWhereNull('Estado_Asignacion'))
                    ->exists();
        }

        return (int) $cita->ID_Usuarios === (int) $usuario->ID_Usuarios;
    }

    /**
     * Determina si el revisor asignado puede actualizar el estado de la cita.
     */
    public function updateStatus(Usuario $usuario, Cita $cita): bool
    {
        if ($usuario->esSupervisor() || $usuario->esAdministrador() || ! $usuario->esRevisor()) {
            return false;
        }

        if ((int) $cita->ID_Revisor === (int) $usuario->ID_Usuarios) {
            return true;
        }

        return $cita->ID_Revisor === null
            && $cita->solicitud !== null
            && $cita->solicitud->asignaciones()
                ->where('ID_Revisor', $usuario->ID_Usuarios)
                ->where(fn ($q) => $q->where('Estado_Asignacion', 'Activo')->orWhereNull('Estado_Asignacion'))
                ->exists();
    }
}
