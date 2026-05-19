<x-app-layout>
    <x-index-table subject="approval" :rows="$approvals" :columns="[
        'request.requester' => fn ($m) => $m->full_name,
        'request.created_at|Tanggal Diminta'
           => fn ($tgl) => \App\Support\Fmt::tanggal($tgl),
        'status' => function ($status) {
            $level = match ($status->value) {
                'notified' => 'info',
                'waiting' => 'warn',
                'approved' => 'okay',
                'rejected' => 'error',
            };
            $component = new App\View\Components\StatusInfo($level);
            return $component
                ->render()
                ->with(array_merge([
                    'slot' => __($status->value),
                ], $component->data()));
        },
    ]"/>
</x-app-layout>
