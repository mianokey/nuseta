<?php

namespace App\Services;

use App\Mail\WelcomeMemberMail;
use App\Models\User;
use App\Models\UserCommunication;
use Illuminate\Support\Facades\Mail;
use Throwable;

class MemberEmailService
{
    public function sendWelcome(User $user): UserCommunication
    {
        $communication = UserCommunication::create([
            'user_id' => $user->id,
            'channel' => 'EMAIL',
            'recipient' => $user->email,
            'subject' => 'Welcome to NUSETA - Your Member Account Is Ready',
            'message' => $this->welcomeMessage($user),
            'status' => 'PENDING',
            'provider' => 'SMTP',
        ]);

        try {

            Mail::to($user->email)->send(
                new WelcomeMemberMail($user)
            );

            $communication->update([
                'status' => 'SENT',
                'sent_at' => now(),
            ]);

            return $communication;

        } catch (Throwable $exception) {

            $communication->update([
                'status' => 'FAILED',
                'error_message' => $exception->getMessage(),
            ]);

            throw $exception;
        }
    }

    private function welcomeMessage(User $user): string
    {
        return implode("\n", [
            "Welcome to NUSETA, {$user->name}!",
            '',
            'Your NUSETA member account has been successfully created.',
            '',
            "Name: {$user->name}",
            "Email: {$user->email}",
            "Membership category: {$user->membership_type}",
            '',
            'You can now sign in and access NUSETA member services.',
            '',
            'Thank you for joining NUSETA.',
            'NUSETA Membership Team',
        ]);
    }
}
