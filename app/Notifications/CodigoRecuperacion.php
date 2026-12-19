<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Codigo de 6 digitos de "Perdi mi autenticador". Llega al correo de la cuenta
 * aunque el metodo correo no este activo y solo sirve para configurar una app
 * autenticadora nueva.
 */
class CodigoRecuperacion extends Notification
{
    public function __construct(public readonly string $codigo, private readonly int $minutos) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Recupera tu acceso · '.config('app.nombre_publico'))
            ->greeting('Hola '.$notifiable->name.',')
            ->markdown('notificaciones.codigo', [
                'titulo'  => 'Recupera el acceso a tu cuenta',
                'intro'   => 'Pediste ingresar sin tu app autenticadora. Tu código de recuperación es:',
                'codigo'  => $this->codigo,
                'minutos' => $this->minutos,
                'extra'   => 'Después deberás configurar tu app autenticadora nueva.',
                'aviso'   => 'Si no fuiste tú, cambia tu contraseña: alguien la conoce.',
            ])
            ->salutation(config('app.nombre_publico'));
    }
}
