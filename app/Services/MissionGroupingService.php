<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class MissionGroupingService
{
    public function generate(
        int $missionId,
        string $missionDate,
        int $groupSize,
        string $mode,
        array $members
    ): array {
        $url = rtrim(
            (string) config('services.grouping.url'),
            '/'
        );

        $apiKey = (string) config('services.grouping.api_key');

        if ($url === '' || $apiKey === '') {
            throw new RuntimeException(
                'The grouping API URL or API key is not configured.'
            );
        }

        $response = Http::acceptJson()
            ->withHeaders(['X-API-Key' => $apiKey])
            ->timeout((int) config('services.grouping.timeout', 30))
            ->post($url . '/generate', [
                'mission_id' => $missionId,
                'mission_date' => $missionDate,
                'group_size' => $groupSize,
                'mode' => $mode,
                'members' => $members,
            ]);

        if (! $response->successful()) {
            throw new RuntimeException(
                'Grouping API returned HTTP ' . $response->status()
                . ': ' . ($response->json('error') ?? 'Request failed.')
            );
        }

        $result = $response->json();

        if (
            ! is_array($result)
            || ($result['status'] ?? null) !== 'success'
            || ! isset($result['groups'])
            || ! is_array($result['groups'])
        ) {
            throw new RuntimeException(
                'The grouping API returned an invalid response.'
            );
        }

        return $result;
    }
}
