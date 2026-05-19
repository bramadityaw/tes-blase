<x-mail::message>
# Permintaan Persetujuan Pengajuan #{{ $request->code }}

Yth. {{ $approver->full_name }}

@if($approver->role == \App\UserRole::Supervisor) Bawahan Anda
@elseif($approver->role == \App\UserRole::Admin) Pegawai
@endif
yang bernama {{ $requester->full_name }} telah mengajukan permintaan penyediaan barang.
Silahkan mereview permintaan tersebut dengan menekan tombol di bawah.

<x-mail::button :url="$url">
Lihat Permintaan
</x-mail::button>

Terima kasih,<br>
{{ config('app.name') }}
</x-mail::message>
