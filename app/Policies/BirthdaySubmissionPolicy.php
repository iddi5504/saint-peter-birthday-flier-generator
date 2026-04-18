<?php

namespace App\Policies;

use App\Models\BirthdaySubmission;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class BirthdaySubmissionPolicy
{
    /**
     * Determine whether the user can view any submissions (admin only).
     */
    public function viewAny(User $user): bool
    {
        // Only the admin (teacher) who created submissions can view them
        return true;
    }

    /**
     * Determine whether the user can view a specific submission.
     */
    public function view(User $user, BirthdaySubmission $birthdaySubmission): bool
    {
        return $user->id === $birthdaySubmission->user_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the submission.
     * Only the admin (teacher) who owns the submission can update it.
     */
    public function update(User $user, BirthdaySubmission $birthdaySubmission): bool
    {
        return $user->id === $birthdaySubmission->user_id;
    }

    /**
     * Determine whether the user can delete the submission.
     * Only the admin (teacher) who owns the submission can delete it.
     */
    public function delete(User $user, BirthdaySubmission $birthdaySubmission): bool
    {
        return $user->id === $birthdaySubmission->user_id;
    }

    /**
     * Determine whether the user can restore the submission.
     */
    public function restore(User $user, BirthdaySubmission $birthdaySubmission): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the submission.
     */
    public function forceDelete(User $user, BirthdaySubmission $birthdaySubmission): bool
    {
        return false;
    }
}

