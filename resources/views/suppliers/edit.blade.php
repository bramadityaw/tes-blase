<x-app-layout>
    <section>
        <x-section-title>
            {{ Str::title(__('supplier')) }}
        </x-section-title>
        <div class="mx-4 my-2">
            <x-csrf-form action="{{ route('suppliers.store') }}" method="POST">
                <div class="mb-4">
                    <x-input-label class="mb-2" for="name">{{ Str::title(__('name')) }}</x-input-label>
                    <x-text-input
                        id="name"
                        name="name"
                        type="text"
                        placeholder="{{ __('Nama supplier') }}"
                        :value="$supplier->name"
                        required
                    ></x-text-input>
                </div>
                <div class="mb-4">
                    <x-input-label class="mb-2" for="address">{{ Str::title(__('address')) }}</x-input-label>
                    <x-text-input
                        id="address"
                        name="address"
                        type="text"
                        placeholder="{{ __('Alamat supplier') }}"
                        :value="$supplier->address"
                        required
                    ></x-text-input>
                </div>
                <div class="mb-4">
                    <x-input-label class="mb-2" for="phone_no">
                        No. Telp Supplier
                    </x-input-label>
                    <x-text-input
                        id="phone_no"
                        name="phone_no"
                        type="text"
                        placeholder="No. telp supplier"
                        :value="$supplier->phone_no"
                        required
                    ></x-text-input>
                </div>
                <div class="mb-4">
                    <x-input-label class="mb-2" for="pic">Penanggung Jawab (PIC)</x-input-label>
                    <x-text-input
                        id="pic"
                        name="pic"
                        type="text"
                        placeholder="{{ __('Nama penanggung jawab') }}"
                        :value="$supplier->pic"
                        required
                    ></x-text-input>
                </div>
                <x-primary-button>
                    {{ Str::title(__('save')) }}
                </x-primary-button>
            </x-csrf-form>
        </div>
    </section>
</x-app-layout>
