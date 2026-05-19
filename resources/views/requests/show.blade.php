<x-app-layout>
    <div class="dark:text-white">
        <div class="flex items-center justify-between">
            <x-section-title>Request No. {{ $request->code }}</x-section-title>
            <div class="flex gap-x-2 items-center">
                <x-status-info :level="match ($request->status->value) {
                    'draft' => 'warn',
                    'sent' => 'info',
                    'approved' => 'okay',
                    'rejected' => 'error',
                }">
                    {{ __($request->status->value) }}
                </x-status-info>
                @if($approval && (match($approval->status->value) { 'approved', 'rejected' => true, default => false }))
                    <p class="dark:text-white">
                        Alasan: {{ $approval->comment }}
                    </p>
                @endif
            </div>
        </div>
        <div>
            <table class="w-full rounded-xl text-gray-800 dark:text-gray-200">
                <thead class="border border-gray-600 dark:border-gray-50 ">
                    <tr class="w-full">
                        <th class="pl-2 text-left">Nama Barang</th>
                        <th class="pl-2 text-left">Jumlah Item</th>
                    </tr>
                </thead>
                <tbody class="border border-gray-600 dark:border-gray-50">
                    @foreach($items as $item)
                        <tr class="w-full border border-gray-600 dark:border-gray-50">
                            <th class="pl-2 text-left">
                                {{ $item->asset->name }}
                            </th>
                            <th class="pl-2 text-left">
                                {{ $item->amount }} {{ $item->unit->name }}
                            </th>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <section>
            <x-section-title>Deskripsi</x-section-title>
            <p>
            {{ $request->description ?? 'Tidak ada deskripsi' }}
            </p>
        </section>
        <section>
    </div>
</x-app-layout>
