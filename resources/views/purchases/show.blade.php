@use('Carbon\Carbon', 'Carbon')

<x-app-layout>
    <section>
        <x-button-link href="{{ route('purchases.index')  }}" >Kembali</x-button-link>
    </section>
    <section class="w-full my-2">
        <x-section-title>{{ __('Detail Pembelian') }}</x-section-title>
        <div x-data="proofShower" class="p-2 sm:p-4 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
            <div class="max-w-xl">
                <table>
                    <tbody>
                        @foreach([
                            'Kode' => $purchase->code,
                            'Tanggal' =>  Carbon::parse($purchase->created_at)->translatedFormat('l, j F Y'),
                        ] as $name => $val)
                            <tr class="pl-2 text-left w-1/5">
                                <td class="p-2">
                                    {{ $name }}
                                </td>
                                <td class="p-2">
                                    {{ $val }}
                                </td>
                            </tr>
                        @endforeach
                        <tr class="pl-2 text-left w-1/5">
                            <td class="p-2">
                                Bukti
                            </td>
                            <td class="p-2">
                                <x-primary-button
                                    @click="showProof({{ Js::from('/static/' . $purchase->proof_doc) }})"
                                >
                                    Lihat
                                </x-primary-button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <dialog class="rounded-md p-8 bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700" id="proof-dialog" closedby="any">
                <template x-if="url">
                    <div>
                        <template x-if="matches(fileExtension(url), /jpg|png/)">
                            <img class="max-w-xl h-auto rounded-md" x-bind:src="url" alt="">
                        </template>
                        <template x-if="matches(fileExtension(url), /pdf/)">
                            <iframe x-bind:src="url" class="w-full h-full"></iframe>
                        </template>
                    </div>
                </template>
                <div class="absolute right-0 top-0">
                    <button onclick="this.closest('dialog').close()">
                        <x-icon-cancel class="w-8 h-8"></x-icon-cancel>
                    </button>
                </div>
            </dialog>
        </div>
    </section>
    <section class="w-full my-2">
        <x-section-title>Detail Barang Terbeli</x-section-title>
        <div class="p-2 sm:p-4 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
            <table class="rounded-xl text-gray-800 dark:text-gray-200">
                <thead class="border border-gray-600 dark:border-gray-50 ">
                    <tr class="w-full">
                        <th class="pl-2 text-left">Nama Barang</th>
                        <th class="pl-2 text-left">Jumlah Item</th>
                        <th class="px-2 text-left">Harga Per Satuan</th>
                    </tr>
                </thead>
                <tbody class="border border-gray-600 dark:border-gray-50">
                    @foreach($purchase->items as $item)
                        <tr class="w-full border border-gray-600 dark:border-gray-50">
                            <th class="pl-2 text-left">
                                {{ $item->asset->name }}
                            </th>
                            <th class="pl-2 text-center">
                                {{ $item->amount }} {{ $item->unit->name }}
                            </th>
                            <th class="px-2 text-left">
                                {{ App\Support\Fmt::rupiah($item->price_per_unit) }}
                            </th>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

@push('scripts')
<script>
    function fileExtension(u) {
        const url = u instanceof Array ? u[0] : u;
        let dotIdx = url.length - 1;
        while (dotIdx > 0) {
            dotIdx -= 1;
            if (url[dotIdx] == '.') break;
        }
        return url.substring(dotIdx + 1, url.length);
    }
    const proofDialog = document.querySelector('dialog#proof-dialog');
    document.addEventListener('alpine:init', function() {
        Alpine.data('proofShower', () => ({
            url: null,
            showProof(url) {
                this.url = url;
                match (fileExtension(this.url)) (
                    [/pdf/, () => proofDialog.classList.add('w-full', 'h-full')],
                    [/jpg|png/, () => proofDialog.classList.remove('w-full', 'h-full')],
                    [otherwise, ignore],
                );
                proofDialog.showModal();
            }
        }));
        }
    );
</script>
@endpush
</x-app-layout>
