<?php

namespace App\Notifications;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Notifikasi dashboard dan email ke mahasiswa setiap status pendaftaran berubah. */
class ApplicationStatusChanged extends Notification
{
    use Queueable;

    public function __construct(public Application $application) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toDatabase(object $notifiable): array
    {
        $app = $this->application->loadMissing('program.campus');

        return [
            'title' => 'Status pendaftaran diperbarui',
            'message' => 'Pendaftaran '.$app->program->title.' kini berstatus '.$app->statusLabel().'.'.($app->admin_note ? ' Catatan: '.$app->admin_note : ''),
            'url' => route('mahasiswa.applications.show', $app, false),
            'icon' => 'bi-clipboard-check',
            'type' => $app->status === \App\Models\Application::STATUS_DISETUJUI ? 'success' : ($app->status === \App\Models\Application::STATUS_DITOLAK ? 'danger' : 'info'),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $app = $this->application->loadMissing('program.campus');

        $mail = (new MailMessage)
            ->subject('[CELS] Status pendaftaran: '.$app->statusLabel())
            ->greeting('Halo, '.$notifiable->name.'!')
            ->line('Status pendaftaran Anda pada program **'.$app->program->title.'** ('.$app->program->campus->name.') kini: **'.$app->statusLabel().'**.');

        if ($app->admin_note) {
            $mail->line('Catatan dari admin kampus: '.$app->admin_note);
        }

        return $mail
            ->action('Lihat Pendaftaran', route('mahasiswa.applications.show', $app))
            ->line('Terima kasih telah menggunakan CELS.');
    }
}
