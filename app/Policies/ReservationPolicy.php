<?php

namespace App\Policies;

use App\Models\Reservation;
use App\Models\User;

class ReservationPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('reservations.view') || $user->can('reservations.view_all') || $user->can('reservations.view_own');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Reservation $reservation): bool
    {
        if ($user->can('reservations.view_all')) {
            return true;
        }

        if ($user->can('reservations.view_own') && $reservation->created_by === $user->id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('reservations.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Reservation $reservation): bool
    {
        return $user->can('reservations.update') && $reservation->created_by === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Reservation $reservation): bool
    {
        return $user->can('reservations.delete');
    }

    public function approve(User $user, Reservation $reservation): bool
    {
        return $user->can('reservations.approve');
    }

    public function reject(User $user, Reservation $reservation): bool
    {
        return $user->can('reservations.reject');
    }

    public function cancel(User $user, Reservation $reservation): bool
    {
        return $user->can('reservations.cancel');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Reservation $reservation): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Reservation $reservation): bool
    {
        return false;
    }
}
