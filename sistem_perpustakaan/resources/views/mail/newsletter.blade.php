@component('mail::message')
# Newsletter Terbaru

Halo {{ $user->name }},

Berikut adalah update terbaru dari kami:

@component('mail::button', ['url' => 'https://example.com'])
Lihat Detail
@endcomponent

Jika Anda tidak ingin menerima newsletter, Anda dapat 
@component('mail::panel')
[unsubscribe dari sini]({{ $unsubscribeUrl }})
@endcomponent

Terima kasih,<br>
{{ config('app.name') }}
@endcomponent