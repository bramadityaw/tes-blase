<x-app-layout>
    <section x-data="config()" class="bg-white px-4 py-3 rounded-md">
        <x-section-title>
            {{ Str::title(__('users')) }}
        </x-section-title>
        <div class="mx-4 my-2">
            <form action="{{ route('user.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <x-input-label class="mb-2" for="name">{{ Str::title(__('name')) }}</x-input-label>
                    <x-text-input
                        id="name"
                        name="name"
                        type="text"
                        placeholder="{{ __('Nama pengguna') }}"
                        required
                    ></x-text-input>
                </div>
                <div class="mb-4">
                    <x-input-label class="mb-2" for="email">{{ Str::title(__('email')) }}</x-input-label>
                    <x-text-input
                        id="email"
                        name="email"
                        type="email"
                        placeholder="{{ __('Email') }}"
                        required
                    ></x-text-input>
                </div>
                <div class="mb-4">
                    <x-input-label for="password" :value="__('Password')" />
                    <x-text-input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="{{ __('Password') }}"
                        required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>
                <div class="mb-4">
                    <x-input-label class="mb-2" for="super">{{ Str::title(__('department')) }}</x-input-label>
                    <x-table-select
                        table="departments"
                        @change="setDept()"
                        x-ref="depSelect"
                    ></x-table-select>
                </div>
                <div class="mb-4">
                    <x-input-label class="mb-2" for="role">{{ Str::title(__('role')) }}</x-input-label>
                    <select
                        id="role"
                        name="role"
                        class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 invalid:text-gray-500 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                        required
                    >
                        <option value="" disabled selected>Pilih role</option>
                        @foreach(\App\UserRole::asArray() as $name => $val)
                        <option value="{{ $val }}">{{ Str::title($name) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <x-input-label class="mb-2" for="super">{{ Str::title(__('supervisor')) }}</x-input-label>
                    <select
                        id="super"
                        name="super_id"
                        class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 invalid:text-gray-500 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                        required
                    >
                        <option value="" disabled selected>Pilih atasan</option>
                        <template x-for="super in supervisors">
                            <option x-text="super.name" x-bind:value="super.id"></option>
                        </template>
                    </select>
                </div>
                <x-primary-button>
                    {{ Str::title(__('save')) }}
                </x-primary-button>
            </form>
        </div>
    </section>
    <script>
        const config = () => ({
            department_id: '{{ request()->query('dep') }}',
            supervisors: [],
            setDept: async function () {
                if (this.department_id.length > 0) {
                    this.$refs.depSelect.value = this.department_id;
                } else {
                    this.department_id = this.$refs.depSelect.value;
                }
                this.supervisors = await axios.get(`/department/${this.department_id}/supervisors`).data;
            }
        });
    </script>
</x-app-layout>
