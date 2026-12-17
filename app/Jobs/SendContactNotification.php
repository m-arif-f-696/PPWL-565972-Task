<?php

namespace App\Jobs;

use App\Models\Contact;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendContactNotification implements ShouldQueue
{
    use Queueable;

    public int $tries = 2;

    /**
     * @param  array{name: string, email: string, subject?: string|null, message: string}  $contactData
     */
    public function __construct(public array $contactData) {}

    public function handle(): void
    {
        $contact = Contact::create($this->contactData);

        Log::info("Pesan baru dari {$contact->name}", [
            'contact_id' => $contact->id,
        ]);
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('Job penyimpanan kontak gagal: '.$exception->getMessage());
    }
}
