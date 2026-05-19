@props(['assets' => []])

<div class="flex gap-x-2 w-full xl:w-auto">
    <div x-data="searchSelect" @click.outside="open=false" class="rounded-md ring-1 ring-black ring-opacity-5 overflow-y-auto w-full xl:w-auto">
        @php $role = Auth::user()->role->value; @endphp
        <x-text-input id="asset_search" type="text" x-model.debounce="search" placeholder="Ketik untuk mencari..." @focus="open=true" class="w-full"></x-text-input>
        <template x-if="isEmpty">
            @if($role === 'admin' || $role === 'superadmin')
                <x-button-link class="mx-1" href="{{ route('assets.create') }}?prev=purchases.create">Buat Barang</x-button-link>
            @else
                <span class="dark:text-gray-200">Barang Tidak Tersedia</span>
            @endif
        </template>
        <template x-if="open && (search.length > 0) && !isEmpty">
            <ul class="absolute max-h-24 overflow-auto z-10">
                <template x-for="option in filteredOptions">
                    <li class="px-2 py-1 bg-white dark:bg-gray-800 dark:text-gray-200 hover:cursor-pointer w-full" x-text="option.text" @click="selectOption(option)"></li>
                </template>
            </ul>
        </template>
        <select x-ref="select" hidden>
            @foreach($assets as $asset)
            <option value="{{ $asset->id }}">{{ $asset->name }}</option>
            @endforeach
        </select>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('alpine:init', function () {
    const leader = {{ Js::from(Route::currentRouteName()) }}
        + ":" + {{ Js::from(Auth::user()->id) }};
    const assets = new AssetStorage(sessionStorage, leader);

    Alpine.data('searchSelect', () => ({
        open: false,
        search: '',
        selected: null,
        get isEmpty() {
            return this.filteredOptions.length === 0;
        },
        get filteredOptions() {
            return this.search != '' && [...this.$refs.select.options]
            .map(o => ({text: o.text, value: o.value}))
            .filter((o) => {
                const id = o.value;
                return o.text.toLowerCase().includes(this.search.toLowerCase()) && !assets.has(id);
            })
        },
        selectOption: function(option) {
            this.$refs.select.value = option.value;
            this.search = option.text;
            const id = option.value;
            this.selected = {
                id,
                name: option.text,
            };
            this.open = false;
            this.$dispatch('change');
            option.text = '';
        },
        clear() {
            this.search = '';
            this.selected = null;
        }
    }));
});
</script>
@endpush
