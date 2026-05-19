<x-app-layout>
    <section class="bg-white px-4 py-3 rounded-md">
        <x-section-title>
            Buat Satuan
        </x-section-title>
        <div class="mx-4 my-2">
            <form action="{{ route('units.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <x-input-label class="mb-2" for="name">{{ Str::title(__('name')) }}</x-input-label>
                    <x-text-input
                        id="name"
                        name="name"
                        type="text"
                        placeholder="{{ __('Nama satuan') }}"
                        required
                    ></x-text-input>
                </div>
                <x-primary-button>
                    {{ Str::title(__('save')) }}
                </x-primary-button>
            </form>
        </div>
    </section>
</x-app-layout>
