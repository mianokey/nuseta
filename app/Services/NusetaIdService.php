<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class NusetaIdService
{
    public function assignForNewMember(User $user): void
    {
        if (filled($user->nuseta_id)) {
            return;
        }

        $this->storeUnique($user, now()->format('dmy').$user->getKey());
    }

    public function assignFromLegacy(User $user, ?string $legacyId, int $legacyRecordId): void
    {
        if (filled($user->nuseta_id)) {
            return;
        }

        $candidate = trim((string) $legacyId);
        $candidate = $candidate !== '' ? $candidate : now()->format('dmy').$legacyRecordId;

        $this->storeUnique($user, $candidate);
    }

    public function assignForExistingMember(User $user): void
    {
        if (filled($user->nuseta_id)) {
            return;
        }

        if ($user->legacy_biodata_id !== null) {
            $legacyMember = DB::table('users_biodata_v2')
                ->select(['id', 'nst_id'])
                ->where('id', $user->legacy_biodata_id)
                ->first();

            if ($legacyMember !== null) {
                $this->assignFromLegacy($user, $legacyMember->nst_id, (int) $legacyMember->id);

                return;
            }
        }

        $this->assignForNewMember($user);
    }

    private function storeUnique(User $user, string $base): void
    {
        $candidate = $base;
        $suffix = 1;

        while (User::query()
            ->where('nuseta_id', $candidate)
            ->whereKeyNot($user->getKey())
            ->exists()) {
            $candidate = $base.'-'.$suffix++;
        }

        $user->forceFill(['nuseta_id' => $candidate])->save();
    }
}
