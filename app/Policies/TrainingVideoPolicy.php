<?php

namespace App\Policies;

use App\Models\TrainingVideo;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TrainingVideoPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Allow all authenticated users to view training videos
        return $user !== null;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, TrainingVideo $trainingVideo): bool
    {
        // Allow all authenticated users to view training videos
        return $user !== null;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasRole(['Admin', 'Super Admin']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, TrainingVideo $trainingVideo): bool
    {
        return $user->hasRole(['Admin', 'Super Admin']);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, TrainingVideo $trainingVideo): bool
    {
        return $user->hasRole(['Admin', 'Super Admin']);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, TrainingVideo $trainingVideo): bool
    {
        return $user->hasRole(['Admin', 'Super Admin']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, TrainingVideo $trainingVideo): bool
    {
        return $user->hasRole(['Admin', 'Super Admin']);
    }

    /**
     * Determine whether the user can manage videos.
     */
    public function manageVideos(User $user): bool
    {
        return $user->hasRole(['Admin', 'Super Admin']);
    }
}
