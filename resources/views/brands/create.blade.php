<x-app-layout>
    <section class="bg-white px-4 py-3 rounded-md">
        <x-section-title>
            Buat Merek
        </x-section-title>
        <div class="mx-4 my-2">
            <x-csrf-form action="{{ route('brands.store') }}" method="POST">
                <div>
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>
                <div class="mb-4">
                    <x-input-label class="mb-2" for="name">{{ Str::title(__('name')) }}</x-input-label>
                    <x-text-input
                        id="name"
                        name="name"
                        type="text"
                        placeholder="{{ __('Nama merek') }}"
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
