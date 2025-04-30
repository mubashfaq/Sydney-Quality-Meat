<?php

namespace App\Jobs;

use App\Mail\RegistrationMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Bus\Queueable;

class SendEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected array $details;

    public function __construct(array $details)
    {
        $this->details = $details;
    }

    public function handle(): void
    {
        try {
            $user = \App\Models\User::where('email', $this->details['email'])->firstOrFail();
            $email = new RegistrationMail($user);
            Mail::to($user->email)->send($email);
            Log::info('Registration email sent to: ' . $this->details['email']);
        } catch (\Exception $e) {
            Log::error('Failed to send registration email to: ' . $this->details['email'] . '. Error: ' . $e->getMessage());
        }
    }
}
