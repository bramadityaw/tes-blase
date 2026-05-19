<x-app-layout>
    <section>
        <x-section-title>
            {{ Str::title(__('categories')) }}
        </x-section-title>
        <div class="mx-4 my-2">
            <form action="{{ route('category.update', $cat->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <x-input-label class="mb-2" for="name">{{ Str::title(__('name')) }}</x-input-label>
                    <x-text-input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ $cat->name }}"
                        placeholder="{{ __('Nama kategori') }}"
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
