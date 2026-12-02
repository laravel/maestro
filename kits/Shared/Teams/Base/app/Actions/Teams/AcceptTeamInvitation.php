<?php

namespace App\Actions\Teams;

use App\Enums\TeamRole;
use App\Models\TeamInvitation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AcceptTeamInvitation
{
    /**
     * Add the user to the invitation's team and mark the invitation as accepted.
     *
     * @throws ValidationException
     */
    public function handle(User $user, TeamInvitation $invitation): void
    {
        if ($invitation->role === TeamRole::Owner) {
            throw ValidationException::withMessages([
                'invitation' => __('This invitation is no longer valid.'),
            ]);
        }

        DB::transaction(function () use ($user, $invitation) {
            $team = $invitation->team;

            $team->memberships()->firstOrCreate(
                ['user_id' => $user->id],
                ['role' => $invitation->role],
            );

            $invitation->update(['accepted_at' => now()]);

            $user->switchTeam($team);
        });
    }
}
