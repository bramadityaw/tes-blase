<x-mail::message>
# Permintaan #{{ $code }} Diterima

Yth. {{ $requester->full_name }}

@if($approver->role == \App\UserRole::Supervisor) Atasan Anda, {{ $approver->full_name }},
@elseif($approver->role == \App\UserRole::Admin) Admin
@endif
telah menyetujui permintaan penyediaan barang
yang Anda kirim pada tanggal {{ \App\Support\Fmt::tanggal($sent_date) }}
@if($comment) dengan alasan berikut: @else . @endif

{{ $comment }}

<x-mail::button :url="$url">
Lihat Permintaan
</x-mail::button>

Terima kasih,<br>
{{ config('app.name') }}
</x-mail::message>
