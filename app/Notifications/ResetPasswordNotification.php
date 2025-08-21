<?php
namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends Notification
{
    public function __construct(public string $token) {}

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $lang = $notifiable->language ?? 'ru';

        $messages = [
            'ru' => [
                'subject' => 'Сброс пароля',
                'greeting' => 'Здравствуйте!',
                'line1' => 'Вы получили это письмо, потому что мы получили запрос на сброс пароля для вашей учётной записи.',
                'action' => 'Сбросить пароль',
                'line2' => 'Если вы не запрашивали сброс, ничего делать не нужно.',
                'salutation' => 'С уважением, Asman Energy',
            ],
            'uz' => [
                'subject' => 'Parolni tiklash',
                'greeting' => 'Salom!',
                'line1' => 'Siz bu xatni shuning uchun oldingizki, biz sizning hisobingiz uchun parolni tiklash soʻrovini oldik.',
                'action' => 'Parolni tiklash',
                'line2' => 'Agar siz parolni tiklashni so‘ramagan bo‘lsangiz, hech narsa qilishingiz shart emas.',
                'salutation' => 'Hurmat bilan, Asman Energy',
            ],
            'en' => [
                'subject' => 'Reset Password',
                'greeting' => 'Hello!',
                'line1' => 'You are receiving this email because we received a password reset request for your account.',
                'action' => 'Reset Password',
                'line2' => 'If you did not request a password reset, no further action is required.',
                'salutation' => 'Best regards, Asman Energy',
            ],
        ];

        $msg = $messages[$lang] ?? $messages['ru'];

        return (new MailMessage)
            ->subject($msg['subject'])
            ->greeting($msg['greeting'])
            ->line($msg['line1'])
            ->action($msg['action'], url("/reset-password/email={$notifiable->email}&token={$this->token}"))
            ->line($msg['line2'])
            ->salutation($msg['salutation']);
    }
}
