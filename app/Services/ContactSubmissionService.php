<?php

namespace App\Services;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactSubmissionService
{
    /**
     * @param  array{name: string, email: string, message: string}  $data
     */
    public function submit(array $data, ?string $ipAddress = null): ?ContactMessage
    {
        if (filled($data['_honeypot'] ?? null)) {
            return null;
        }

        $message = ContactMessage::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'message' => $data['message'],
            'ip_address' => $ipAddress,
        ]);

        try {
            Mail::to(app(PortfolioSettings::class)->email())
                ->send(new ContactMessageReceived($message));
        } catch (\Throwable $exception) {
            Log::error('Contact form email failed.', [
                'message_id' => $message->id,
                'error' => $exception->getMessage(),
            ]);
        }

        return $message;
    }
}
