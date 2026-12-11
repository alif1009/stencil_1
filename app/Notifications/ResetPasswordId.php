<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

/** Email reset password berbahasa Indonesia. */
class ResetPasswordId extends ResetPassword
{
    public function toMail($notifiable): MailMessage
    {
        $menit = (int) config('auth.passwords.'.config('auth.defaults.passwords').'.expire', 60);

        return (new MailMessage)
            ->subject('Reset Password - Stencil Management')
            ->greeting('Halo, '.($notifiable->name ?: 'pengguna').'!')
            ->line('Kami menerima permintaan reset password untuk akun Stencil Management'.($notifiable->username ? " (username: {$notifiable->username})" : '').'.')
            ->action('Buat Password Baru', $this->resetUrl($notifiable))
            ->line("Link ini berlaku selama {$menit} menit dan hanya bisa dipakai sekali.")
            ->line('Kalau kamu tidak merasa meminta reset password, abaikan saja email ini. Password kamu tidak berubah.')
            ->salutation('PT SP Manufacturing - PCBA TE Engineering');
    }
}
