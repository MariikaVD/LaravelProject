<?php

namespace App\Notifications;

use App\Models\Note;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class NotePublished extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Note $note)
    {
        //
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New note published')
            ->greeting('Hello!')
            ->line('A new note has been created.')
            ->line('Note: ' . $this->note->description)
            ->action('View Notes', url('/notes'))
            ->line('Thank you for using our application!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'note_id' => $this->note->id,
            'description' => $this->note->description,
            'state' => $this->note->state,
        ];
    }
}
