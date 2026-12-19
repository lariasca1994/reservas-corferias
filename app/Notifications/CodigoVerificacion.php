<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Codigo de 6 digitos de la verificacion en dos pasos por correo.
 */
class CodigoVerificacion extends Notification
{
    public function __construct(public readonly string $codigo, private readonly int $minutos) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Tu código de acceso · '.config('app.nombre_publico'))
            ->greeting('Hola '.$notifiable->name.',')
            ->markdown('notificaciones.codigo', [
                'titulo'  => 'Tu código de verificación',
                'intro'   => 'Tu código de verificación de '.config('app.nombre_publico').' es:',
                'codigo'  => $this->codigo,
                'minutos' => $this->minutos,
                'extra'   => '',
                'aviso'   => 'Si no intentaste ingresar, cambia tu contraseña.',
            ])
            ->salutation(config('app.nombre_publico'));
    }
}
