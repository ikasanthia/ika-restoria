<?php

namespace App\Notifications;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReservationConfirmedNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Reservation $reservation)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $this->reservation->loadMissing('table');

        $namaMeja = $this->reservation->table->table_number
            ?? $this->reservation->table->name
            ?? ('Meja #' . $this->reservation->table_id);

        $catatan = $this->reservation->special_requests ?: '-';

        return (new MailMessage)
            ->subject('Konfirmasi Reservasi Meja Restoria')
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('Reservasi meja Anda di Restoria telah berhasil dikonfirmasi.')
            ->line('Berikut detail reservasi Anda:')
            ->line('Atas Nama: ' . $this->reservation->name)
            ->line('Email: ' . $this->reservation->email)
            ->line('Tanggal Reservasi: ' . $this->reservation->reservation_date)
            ->line('Jumlah Tamu: ' . $this->reservation->guests_count . ' orang')
            ->line('Meja: ' . $namaMeja)
            ->line('Permintaan Khusus: ' . $catatan)
            ->salutation('Salam, Restoria');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}