@use('Carbon\Carbon', 'Carbon')
@use('App\Models\Asset', 'Asset')
<x-app-layout>
    <x-section-title>
        Data Pembelian
    </x-section-title>
    <div class="flex gap-x-4 items-center justify-between">
        <x-button-link :href="route('purchases.create')">
            <x-icon-plus class="h-4 w-auto fill-white"/>
            <span>Tambah</span>
        </x-button-link>
        <x-search-input :on="route('purchases.search')"/>
    </div>
@if(count($purchases) == 0)
<div class="w-full text-gray-800 dark:text-gray-200 px-4 my-2">
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
        {{ __('No data yet') }}.
    </h2>
</div>
@else
<div x-data="proofShower" class="overflow-auto my-2">
    <table class="w-full rounded-xl text-gray-800 dark:text-gray-200">
        <thead class="border border-gray-600 dark:border-gray-50 ">
            <tr class="w-full">
                <th class="pl-2 text-left w-1/5">Aksi</th>
                <th class="pl-2 text-left w-1/5">Kode Pembelian</th>
                <th class="pl-2 text-left w-1/5">Tanggal Pembelian</th>
                <th class="pl-2 text-left w-1/5">Barang Terbeli</th>
                <th class="pl-2 text-left w-1/5">Bukti</th>
            </tr>
        </thead>

        <tbody class="border border-gray-600 dark:border-gray-50 ">
            @foreach($purchases as $purchase)
                <tr class="w-full">
                    <th class="pl-2 text-left w-1/5">
                        <x-button-link
                            title="Lihat"
                            href="{{ route('purchases.show', $purchase) }}">
                            <x-icon-eye class="fill-white dark:fill-gray-600 h-4 w-auto"/>
                        </x-button-link>
                    </th>
                    <th class="pl-2 text-left w-1/5">
                        {{ $purchase->code }}
                    </th>
                    <th class="pl-2 text-left w-1/5">
                        {{ Carbon::parse($purchase->created_at)->translatedFormat('l, j F Y') }}
                    </th>
                    <th class="pl-2 text-left w-1/5">
                        <details @if(request()->query('q')) open @endif>
                            <summary>{{ count($purchase->items) }} jenis</summary>
                            <ol class="list-decimal ml-4">
                                @foreach($purchase->items as $item)
                                    <li>
                                        {{ $item->asset->name }} {{ $item->amount }} {{ $item->unit->name }}
                                    </li>
                                @endforeach
                            </ol>
                        </details>
                    </th>
                    <th class="pl-2 text-left w-1/5">
                        <x-primary-button
                            @click="showProof('{{ '/static/' . $purchase->proof_doc }}')"
                        >
                            Lihat
                        </x-primary-button>
                    </th>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $purchases->links() }}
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
@endif
@push('scripts')
<script>
    function fileExtension(url) {
        let dotIdx = url.length - 1;
        while (dotIdx > 0) {
            dotIdx -= 1;
            if (url[dotIdx] == '.') break;
        }
        return url.substring(dotIdx + 1, url.length);
    }
    const proofDialog = document.querySelector('dialog#proof-dialog');
    const proofShower = {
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
    }
</script>
@endpush
</x-app-layout>
