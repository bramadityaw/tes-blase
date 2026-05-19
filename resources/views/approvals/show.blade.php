<x-app-layout>
    <div x-data="app" class="text-gray-800 dark:text-gray-200 grid gap-y-4">
        <section>
            <x-section-title>Info Permintaan</x-section-title>
            <table>
                @if(! $approval->isActionable())
                    <tr class="w-full border border-gray-600 dark:border-gray-50">
                        <th class="pl-2 text-left">
                            {{ $approval->rejected_at ? 'Ditolak' : 'Diterima' }}
                        </th>
                        <th class="pl-2 text-left">
                            {{ App\Support\Fmt::tanggal($approval->rejected_at ?? $approval->approved_at) }}
                        </th>
                    </tr>
                @endif
                @foreach([
                    'Kode' =>  $approval->request->code,
                    'Tanggal Diminta' => \App\Support\Fmt::tanggal(
                        $approval->request->created_at
                    ),
                    'Pegawai Peminta' => $approval->request->requester->full_name,
                    'Deskripsi' => $approval->request->description ?? '-',
                ] as $desc => $value)
                    <tr class="w-full border border-gray-600 dark:border-gray-50">
                        <th class="pl-2 text-left">
                            {{ $desc }}
                        </th>
                        <th class="pl-2 text-left">
                            {{ $value }}
                        </th>
                    </tr>
                @endforeach
            </table>
        </section>
        <section>
            <x-section-title>Daftar Barang Diminta</x-section-title>
            <table class="rounded-xl text-gray-800 dark:text-gray-200">
                <thead class="border border-gray-600 dark:border-gray-50 ">
                    <tr class="w-full">
                        <th class="pl-2 text-left">Nama Barang</th>
                        <th class="pl-2 text-left">Jumlah Item</th>
                        <th class="pl-2 text-left">Stok Tersedia</th>
                    </tr>
                </thead>
                <tbody class="border border-gray-600 dark:border-gray-50">
                    @foreach($approval->request->items as $item)
                        <tr class="w-full border border-gray-600 dark:border-gray-50">
                            <th class="pl-2 text-left">
                                {{ $item->asset->name }}
                            </th>
                            <th class="pl-2 text-center">
                                {{ $item->amount }} {{ $item->unit->name }}
                            </th>
                            <th class="pl-2 text-left">
                                {{ $item->asset->stock }} {{ $item->asset->unit->name }}
                            </th>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
        @if($approval->isActionable())
            <section>
                <div class="flex gap-x-2">
                    <button
                        @click="openAction('approve')"
                        title="Setujui"
                        @disabled(! $hasStock)
                        class="gap-x-2 bg-green-600 inline-flex items-center px-4 py-2 disabled:bg-gray-600 border border-transparent rounded-md font-semibold text-xs uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 dark:active:bg-green-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150"
                    >
                        <x-icon-check class="fill-white dark:fill-gray-600 h-4 w-auto"/>
                        <span class="text-white">Setujui</span>
                    </button>
                    <button
                        @click="openAction('reject')"
                        title="Tolak"
                        class="gap-x-2 bg-red-600 inline-flex items-center px-4 py-2 border border-transparent rounded-md font-semibold text-xs uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 dark:active:bg-red-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150"
                    >
                        <x-icon-cross class="fill-white dark:fill-gray-600 h-4 w-auto"/>
                        <span class="text-white">Tolak</span>
                    </button>
                </div>
            </section>
            <dialog id="confirm" class="rounded-md p-8 bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700" id="proof-dialog" closedby="any">
                <template x-if="action">
                    <x-csrf-form
                        :action="route('approval.act', $approval)"
                        method="PUT"
                    >
                        <div class="grid gap-y-4 mx-3 my-2">
                            <p class="text-center text-gray-800 dark:text-gray-200">
                                Adakah alasan kenapa <span x-text="renderAction()"></span>
                                permintaan ini?
                            </p>
                            <x-input-error :messages="$errors->get('comment')" class="mt-2" />
                            <x-text-area name="comment"></x-text-area>
                            <input type="hidden" name="action" :value="action">
                            <div class="flex justify-center gap-x-2">
                                <button
                                    type="submit"
                                    class="px-4 py-2 border border-transparent rounded-md font-semibold text-xs uppercase tracking-widest focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150"
                                    :class="
                                        action == 'reject'
                                        ? 'bg-red-600 hover:bg-red-700 focus:bg-red-700 active:bg-red-900 dark:active:bg-red-300'
                                        : 'bg-green-600 hover:bg-green-700 focus:bg-green-700 active:bg-green-900 dark:active:bg-green-300'
                                    "
                                >
                                    <template x-if="action == 'reject'">
                                        <div class="inline-flex items-center gap-x-4">
                                            <span class="text-white">Tolak</span>
                                            <x-icon-cross class="fill-white dark:fill-gray-600 h-4 w-auto"/>
                                        </div>
                                    </template>
                                    <template x-if="action == 'approve'">
                                        <div class="inline-flex items-center gap-x-4">
                                            <span class="text-white">Setujui</span>
                                            <x-icon-check class="fill-white dark:fill-gray-600 h-4 w-auto"/>
                                        </div>
                                    </template>
                                </button>
                            </div>
                        </div>
                    </x-csrf-form>
                </template>
                <div class="absolute right-0 top-0">
                    <button onclick="this.closest('dialog').close()">
                        <x-icon-cancel class="w-8 h-8"/>
                    </button>
                </div>
            </dialog>
        @endif
    </div>
    @push('scripts')
        <script>
            const confirmDialog = document.querySelector('dialog#confirm');
            document.addEventListener('alpine:init', function() {
                Alpine.data('app', () => ({
                    action: null,
                    renderAction() {
                        switch (this.action) {
                            case 'reject': return 'menolak';
                            case 'approve': return 'menyetujui';
                        }
                    },
                    openAction(action) {
                        this.action = action;
                        confirmDialog.showModal();
                    },
                }));
            })
        </script>
    @endpush
</x-app-layout>
