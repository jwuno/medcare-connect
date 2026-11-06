<?php

namespace App\Notifications;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ApplicationAutomaticallyCancelled extends Notification
{
    use Queueable;

    public function __construct(public Application $application) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'application_automatically_cancelled',
            'application_id' => $this->application->id,
            'reference_number' => $this->application->reference_number,
            'beneficiary' => $this->application->client?->full_name,
            'title' => 'Application automatically cancelled',
            'message' => 'Your application '.$this->application->reference_number.' was automatically cancelled because the requested compliance documents were not submitted within seven days.',
        ];
    }
}
