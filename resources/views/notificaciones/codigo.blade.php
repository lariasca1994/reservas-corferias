{{-- Correo de código de un solo uso (verificación o recuperación), con el tema del portal. --}}
<x-mail::message>
# {{ $titulo }}

{{ $greeting }}

{{ $intro }}

<x-mail::panel>
<span style="display:block;text-align:center;font-family:ui-monospace,'SFMono-Regular',Menlo,Consolas,monospace;font-size:32px;font-weight:bold;letter-spacing:10px;color:#10333b;">{{ $codigo }}</span>
<span style="display:block;text-align:center;font-size:12px;color:#5f757e;">Vence en {{ $minutos }} minutos · sirve una sola vez</span>
</x-mail::panel>

@if (! empty($extra))
{{ $extra }}

@endif
<x-mail::subcopy>
🔒 {{ $aviso }}
</x-mail::subcopy>

{{ $salutation }}
</x-mail::message>
