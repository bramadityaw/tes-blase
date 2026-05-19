<x-app-layout>
    <section>
        <x-button-link href="{{ route('departments.index') }}" >Kembali</x-button-link>
    </section>
    <section class="flex justify-between w-full text-lg text-gray-800 dark:text-gray-200 px-4 my-2">
        <x-section-title>
            Departemen {{ $department->name }} ({{ $department->code }})
        </x-section-title>
        <span class="block items-center">Head: {{ $department->head->full_name }}</span>
    </section>
    <section class="w-full text-gray-800 dark:text-gray-200 px-4 my-2">
        @error('user_id')
        <div>
            <x-input-error>{{ $message }}</x-input-error>
        </div>
        @enderror
        <div class="flex justify-between">
            <x-section-title>
                Daftar Pegawai
            </x-section-title>
            <x-primary-button onclick="const d = document.getElementById('assign-user-dialog'); d.showModal();">
                Tambah
            </x-primary-button>
        </div>
        <table class="mt-2 w-full rounded-xl text-gray-800 dark:text-gray-200">
            <thead class="border border-gray-600 dark:border-gray-50">
                <tr class="w-full">
                    @if(Route::has('user.edit') || Route::has('user.show'))
                    <th class="pl-2 text-left w-1/5">Action</th>
                    @endif
                    @foreach(['name', 'status'] as $column)
                        <th class="pl-2 text-left">{{ Str::title(__($column)) }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="border border-gray-600 dark:border-gray-50 ">
                @foreach($department->employees->merge($department->supervisors) as $employee)
                <tr class="w-full">
                    @if(Route::has('user.edit') || Route::has('user.show'))
                    <th class="pl-2 text-left w-1/5">
                    @if(Route::has('user.edit'))
                        <x-button-link
                            href="{{ route('user.edit', $employee->id) }}">
                            {{ __('Edit') }}
                        </x-button-link>
                    @endif
                    @if(Route::has('user.show'))
                        <x-button-link
                            href="{{ route('user.show', $employee->id) }}">
                            {{ __('Detail') }}
                        </x-button-link>
                    @endif
                    </th>
                    @endif
                    <th class="pl-2 text-left">
                        {{ $employee->full_name }}
                    </th>
                    <th class="pl-2 text-left">
                        {{ $employee->is_active ? '' : 'not' }} active
                    </th>
                </tr>
                @endforeach
            </tbody>
        </table>
    </section>
    <dialog class="rounded-lg" id="assign-user-dialog">
        <x-csrf-form action="{{ route('department.register', $department->id ) }}" method="POST">
            <div class="h-[30dvh] lg:w-[40dvw] px-4 py-3 bg-gray-100 dark:bg-gray-800">
                <x-input-label for="user">
                    Pilih pegawai
                </x-input-label>
                <div class="flex justify-between text-gray-700 dark:text-gray-300">
                    <div x-data="searchSelect" class="rounded-md ring-1 ring-black ring-opacity-5">
                        <x-text-input type="text" x-model="search" placeholder="Ketik untuk mencari..." autofocus></x-text-input>
                        <template x-if="isEmpty">
                            <x-button-link href="{{ route('user.create') }}?dep={{ $department->id }}">Daftarkan User</x-button-link>
                        </template>
                        <template x-if="! isEmpty">
                            <ul class="h-24 overflow-auto z-10">
                                <template x-for="option in filteredOptions">
                                    <li x-text="option.text" @click="selectOption(option)"></li>
                                </template>
                            </ul>
                        </template>
                        <select name="user_id" id="user" x-ref="select" hidden>
                            @foreach($unassigned as $employee)
                            <option value="{{ $employee->id }}">{{ $employee->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex">
                        <x-primary-button type="button" class="h-12" onclick="this.closest('dialog').close()">
                            Batal
                        </x-primary-button>
                        <x-primary-button type="submit" class="h-12" onclick="this.closest('dialog').close()">
                            Kirim
                        </x-primary-button>
                    </div>
                </div>
            <div>
        </x-csrf-form>
    </dialog>
@push('scripts')
<script>
    const searchSelect = {
        search: '',
        get isEmpty() {
            return this.filteredOptions.length === 0;
        },
        get filteredOptions() {
            return [...this.$refs.select.options]
            .map(o => ({text: o.text, value: o.value}))
            .filter(o => o.text.toLowerCase().includes(this.search.toLowerCase()))
        },
        selectOption: function(option) {
            this.$refs.select.value = option.value
            this.search = option.text
        },
    };
</script>
@endpush
</x-app-layout>
