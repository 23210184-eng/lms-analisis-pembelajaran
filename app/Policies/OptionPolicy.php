<?php

namespace App\Policies;

use App\Models\Option;
use App\Models\User;

class OptionPolicy
{
    public function delete(User $user, Option $option): bool
    {
        $quiz = $option->question?->quiz;

        if (! $user->isDosen() || $quiz === null) {
            return false;
        }

        return $quiz->course?->lecturer_id === $user->id
            && ! $quiz->attempts()->exists();
    }
}
