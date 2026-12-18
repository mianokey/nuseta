<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;
use InvalidArgumentException;

class MemberAccessCodeService
{
    public function __construct(
        private readonly OnfonSmsService $smsService
    ) {}

    public function sendPasswordReset(
        string $channel,
        string $destination,
        string $code
    ): void {
        $message = "Your NUSETA password reset code is {$code}. It expires in 5 minutes. Do not share it.";

        if ($channel === 'sms') {
            $this->smsService->sendSingle($destination, $message);
            return;
        }

        if ($channel === 'email') {
            Mail::raw($message, function ($mail) use ($destination): void {
                $mail->to($destination)
                    ->subject('Reset your NUSETA password');
            });
            return;
        }

        throw new InvalidArgumentException('Unsupported verification channel.');
    }

    /**
     * Administrator-initiated password reset.
     */
    public function sendAdminPasswordReset(
        string $channel,
        string $destination,
        string $code,
        string $resetUrl,
        string $memberName
    ): void {
        $message = "Hello {$memberName},\n\n"
            . "An administrator has initiated a password reset for your NUSETA account.\n\n"
            . "Open this link to verify your identity:\n"
            . $resetUrl . "\n\n"
            . "Your password reset code is: {$code}\n\n"
            . "The code expires in 5 minutes. Do not share it with anyone.\n"
            . "If you did not expect this request, contact NUSETA.";

        if ($channel === 'sms') {
            $this->smsService->sendSingle($destination, $message);
            return;
        }

        if ($channel === 'email') {
            Mail::raw($message, function ($mail) use ($destination): void {
                $mail->to($destination)
                    ->subject('NUSETA Account Password Reset');
            });
            return;
        }

        throw new InvalidArgumentException('Unsupported verification channel.');
    }

    public function send(
        string $channel,
        string $destination,
        string $code
    ): void {
        $message = "Your NUSETA verification code is {$code}. It expires in 5 minutes. Do not share it.";

        if ($channel === 'sms') {
            $this->smsService->sendSingle($destination, $message);
            return;
        }

        if ($channel === 'email') {
            Mail::raw($message, function ($mail) use ($destination): void {
                $mail->to($destination)
                    ->subject('Your NUSETA verification code');
            });
            return;
        }

        throw new InvalidArgumentException('Unsupported verification channel.');
    }
}
