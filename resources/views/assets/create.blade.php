<x-app-layout>
    <section class="bg-white px-4 py-3 rounded-md">
        <x-section-title>
            Buat Barang
        </x-section-title>
        <div class="mx-4 my-2">
            <form action="{{ route('assets.store') }}{{isset($prevRoute) ? '?redirect=' . $prevRoute : ''}}" method="POST">
                @csrf
                <div class="mb-4">
                    <x-input-label class="mb-2" for="name">{{ Str::title(__('name')) }}</x-input-label>
                    <x-text-input
                        id="name"
                        name="name"
                        type="text"
                        placeholder="{{ __('Nama aset') }}"
                        required
                    ></x-text-input>
                </div>
                <div class="mb-4">
                    <x-input-label class="mb-2" for="brand">{{ Str::title(__('brand')) }}</x-input-label>
                    <x-table-select
                        table="brands"
                        required
                    ></x-table-select>
                </div>
                <div class="mb-4">
                    <x-input-label class="mb-2" for="category">{{ Str::title(__('category')) }}</x-input-label>
                    <x-table-select
                        table="categories"
                        required
                    ></x-table-select>
                </div>
                <div class="mb-4">
                    <x-input-label class="mb-2" for="unit">{{ Str::title(__('unit')) }}</x-input-label>
                    <x-table-select
                        table="units"
                        required
                    ></x-table-select>
                </div>
                <x-primary-button>
                    {{ Str::title(__('save')) }}
                </x-primary-button>
            </form>
        </div>
    </section>
</x-app-layout>
