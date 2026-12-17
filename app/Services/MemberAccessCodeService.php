<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;
use InvalidArgumentException;

class MemberAccessCodeService
{
    public function __construct(private readonly OnfonSmsService $smsService) {}

    public function sendPasswordReset(string $channel, string $destination, string $code): void
    {
        $messageText = "Your NUSETA password reset code is {$code}. It expires in 5 minutes. Do not share it.";

        if ($channel === 'sms') {
            $this->smsService->sendSingle($destination, $messageText);

            return;
        }

        if ($channel === 'email') {
            Mail::raw($messageText, function ($message) use ($destination): void {
                $message->to($destination)->subject('Reset your NUSETA password');
            });

            return;
        }

        throw new InvalidArgumentException('Unsupported verification channel.');
    }

    public function send(string $channel, string $destination, string $code): void
    {
        if ($channel === 'sms') {
            $this->smsService->sendSingle(
                $destination,
                "Your NUSETA verification code is {$code}. It expires in 5 minutes. Do not share it."
            );

            return;
        }

        if ($channel === 'email') {
            Mail::raw(
                "Your NUSETA verification code is {$code}. It expires in 5 minutes. Do not share it.",
                function ($message) use ($destination): void {
                    $message->to($destination)->subject('Your NUSETA verification code');
                }
            );

            return;
        }

        throw new InvalidArgumentException('Unsupported verification channel.');
    }
}
