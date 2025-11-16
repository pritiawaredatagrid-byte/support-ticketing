<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Ticket;
use App\Models\User;

class NewTicketNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $ticket;
    public $creator;

    public function __construct(Ticket $ticket, User $creator)
    {
        $this->ticket  = $ticket;
        $this->creator = $creator;
    }

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
{
    
    $url = route('/admin/tickets/', $this->ticket->id);
   
    $ticketTitle = $this->ticket->subject; 

    return (new MailMessage)

        ->subject('Ticket Assigned')
        ->line('Hi,') 
        ->line("You have been assigned a new ticket: **$ticketTitle**")
        ->action('View ticket', $url)
        ->salutation("Thank you\nLaravel Team");
}

    public function toArray($notifiable): array
    {
        return [
            'ticket_id' => $this->ticket->id,
            'message'   => 'New support ticket created – please check and respond.',
       
        ];
    }
}