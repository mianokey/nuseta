<?php

namespace App\Services;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LegacyMemberLookupService
{
    /**
     * Find legacy members using email address or mobile number.
     *
     * @return Collection<int, object>
     */
    public function find(string $email, string $mobile): Collection
    {
        $email = Str::lower(trim($email));
        $mobileVariants = $this->mobileVariants($mobile);

        // Do not run an unrestricted lookup.
        if ($email === '' && $mobileVariants === []) {
            return collect();
        }

        return DB::table('users_biodata_v2')
            ->select([
                'id',
                'nst_id',
                'user_pref_title',
                'full_name',
                'memb_type',
                'chapter',
                'region',
                'mobile',
                'email',
                'curr_location',
                'gender',
            ])
            ->where(function (Builder $query) use ($email, $mobileVariants): void {
                if ($email !== '') {
                    $query->whereRaw('LOWER(email) = ?', [$email]);
                }

                if ($mobileVariants !== []) {
                    $method = $email === '' ? 'whereIn' : 'orWhereIn';

                    $query->{$method}('mobile', $mobileVariants);
                }
            })
            ->orderBy('id')
            ->limit(2)
            ->get();
    }

    /**
     * Generate possible formats of a Kenyan mobile number.
     *
     * @return array<int, string>
     */
    public function mobileVariants(string $mobile): array
    {
        $trimmed = trim($mobile);
        $digits = preg_replace('/\D+/', '', $trimmed);

        if (! is_string($digits) || $digits === '') {
            return [];
        }

        $variants = [
            $trimmed,
            $digits,
            '+'.$digits,
        ];

        if (str_starts_with($digits, '254')) {
            $nationalNumber = substr($digits, 3);

            $variants[] = '0'.$nationalNumber;
        } elseif (str_starts_with($digits, '0') && strlen($digits) === 10) {
            $internationalNumber = '254'.substr($digits, 1);

            $variants[] = $internationalNumber;
            $variants[] = '+'.$internationalNumber;
        } elseif (
            strlen($digits) === 9
            && (
                str_starts_with($digits, '7')
                || str_starts_with($digits, '1')
            )
        ) {
            $internationalNumber = '254'.$digits;

            $variants[] = '0'.$digits;
            $variants[] = $internationalNumber;
            $variants[] = '+'.$internationalNumber;
        }

        return array_values(array_unique($variants));
    }
}