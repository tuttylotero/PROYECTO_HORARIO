<?php

namespace App\Policies;

use App\Models\Activity;
use MoonShine\Laravel\Models\MoonshineUser;

class ActivityPolicy
{
    /**
     * Admin puede hacer todo
     */
    public function before(MoonshineUser $user, string $ability): ?bool
    {
        // Verificar si es Admin (ID del rol = 1)
        if ($user->moonshine_user_role_id === 1) {
            return true;
        }

        return null;
    }

    /**
     * Ver lista de Activity
     */
    public function viewAny(MoonshineUser $user): bool
    {
        return true; // Todos pueden ver
    }

    /**
     * Ver detalle
     */
    public function view(MoonshineUser $user, Activity $activity): bool
    {
        return true; // Todos pueden ver
    }

    /**
     * Crear Activity
     */
    public function create(MoonshineUser $user): bool
    {
        // Admin (1) y Coordinador (2) pueden crear
        return in_array($user->moonshine_user_role_id, [1, 2]);
    }

    /**
     * Editar Activity
     */
    public function update(MoonshineUser $user, Activity $activity): bool
    {
        // Admin (1) y Coordinador (2) pueden editar
        return in_array($user->moonshine_user_role_id, [1, 2]);
    }

    /**
     * Eliminar Activity
     */
    public function delete(MoonshineUser $user, Activity $activity): bool
    {
        // Solo Admin (1) puede eliminar
        return $user->moonshine_user_role_id === 1;
    }

    /**
     * Restaurar
     */
    public function restore(MoonshineUser $user, Activity $activity): bool
    {
        return $user->moonshine_user_role_id === 1;
    }

    /**
     * Eliminación permanente
     */
    public function forceDelete(MoonshineUser $user, Activity $activity): bool
    {
        return $user->moonshine_user_role_id === 1;
    }

    /**
     * Eliminación masiva
     */
    public function massDelete(MoonshineUser $user): bool
    {
        return $user->moonshine_user_role_id === 1;
    }
}

