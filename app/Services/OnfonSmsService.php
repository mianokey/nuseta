<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserCommunication;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class OnfonSmsService
{
    public function sendSingle(
        string $mobile,
        string $message,
        ?User $user = null
    ): void {

        $number = preg_replace('/\D+/', '', $mobile);

        if (! is_string($number) || $number === '' || trim($message) === '') {
            throw new InvalidArgumentException(
                'A valid mobile number and SMS message are required.'
            );
        }

        if (str_starts_with($number, '0') && strlen($number) === 10) {
            $number = '254'.substr($number, 1);
        }

        $communication = $user
            ? UserCommunication::create([
                'user_id' => $user->id,
                'channel' => 'SMS',
                'recipient' => $number,
                'message' => $message,
                'status' => 'PENDING',
                'provider' => 'ONFON',
            ])
            : null;

        try {

            $settings = config('services.onfon');

            foreach ([
                'url',
                'sender_id',
                'api_key',
                'client_id',
                'access_key',
            ] as $setting) {

                if (! is_string($settings[$setting] ?? null)
                    || trim($settings[$setting]) === '') {

                    throw new RuntimeException(
                        'Onfon SMS is not configured.'
                    );
                }
            }

            $response = Http::acceptJson()
                ->asJson()
                ->withHeaders([
                    'AccessKey' => (string) $settings['access_key'],
                ])
                ->timeout(30)
                ->post($settings['url'], [
                    'SenderId' => $settings['sender_id'],
                    'IsUnicode' => true,
                    'IsFlash' => false,
                    'ApiKey' => $settings['api_key'],
                    'ClientId' => $settings['client_id'],

                    'MessageParameters' => [
                        [
                            'Number' => $number,
                            'Text' => $message,
                        ],
                    ],
                ]);

            $errorCode = $response->json('ErrorCode');

            if (! $response->successful()
                || ! is_numeric($errorCode)
                || (int) $errorCode !== 0) {

                $safeErrorCode = preg_replace(
                    '/[^A-Za-z0-9_-]/',
                    '',
                    (string) $errorCode
                );

                $safeErrorCode = is_string($safeErrorCode)
                    && $safeErrorCode !== ''
                    ? $safeErrorCode
                    : 'missing';

                $errorDescription = $response->json('ErrorDescription');

                $safeDescription = is_string($errorDescription)
                    ? trim(preg_replace(
                        '/[\r\n\t]+/',
                        ' ',
                        strip_tags($errorDescription)
                    ))
                    : '';

                $safeDescription = substr($safeDescription, 0, 160);

                $descriptionSuffix = $safeDescription !== ''
                    ? ", description {$safeDescription}"
                    : '';

                throw new RuntimeException(
                    "Onfon SMS delivery failed "
                    ." (HTTP {$response->status()}, "
                    ."provider code {$safeErrorCode}"
                    ."{$descriptionSuffix})."
                );
            }

            // The provider accepted the SMS request.
            if ($communication) {
                $communication->update([
                    'status' => 'SENT',
                    'provider_response' => $response->json(),
                    'sent_at' => now(),
                ]);
            }

        } catch (Throwable $exception) {

            // Keep the failed attempt in the communication history.
            if ($communication) {
                $communication->update([
                    'status' => 'FAILED',
                    'error_message' => $exception->getMessage(),
                ]);
            }

            throw $exception;
        }
    }
}
