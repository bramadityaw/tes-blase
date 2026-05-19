<x-app-layout>
    <section>
        <x-section-title>
            Ubah Barang
        </x-section-title>
        <div class="mx-4 my-2">
            <form action="{{ route('asset.update', $asset->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <x-input-label class="mb-2" for="name">{{ Str::title(__('name')) }}</x-input-label>
                    <x-text-input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ $asset->name }}"
                        placeholder="{{ __('Nama aset') }}"
                        required
                    ></x-text-input>
                </div>
                <div class="mb-4">
                    <x-input-label class="mb-2" for="brand">{{ Str::title(__('brand')) }}</x-input-label>
                    <x-table-select
                        table="brands"
                        selection="{{ $asset->brand_id }}"
                        required
                    ></x-table-select>
                </div>
                <div class="mb-4">
                    <x-input-label class="mb-2" for="category">{{ Str::title(__('category')) }}</x-input-label>
                    <x-table-select
                        table="categories"
                        selection="{{ $asset->category_id }}"
                        required
                    ></x-table-select>
                </div>
                <div class="mb-4">
                    <x-input-label class="mb-2" for="unit">{{ Str::title(__('unit')) }}</x-input-label>
                    <x-table-select
                        table="units"
                        selection="{{ $asset->unit_id }}"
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
