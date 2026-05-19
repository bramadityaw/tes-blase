<x-app-layout>
    <section x-data="form">
        <x-section-title>
            {{ Str::title(__('users')) }}
        </x-section-title>
        <div class="mx-4 my-2">
            <form action="{{ route('user.update', $user) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4 lg:flex">
                    <div>
                        <x-input-label class="mb-2" for="full_name">{{ Str::title(__('full name')) }}</x-input-label>
                        @error('full_name')
                        <ul class="text-sm text-red-600 dark:text-red-400 space-y-1">
                            @foreach($errors->get('full_name') as $err)
                            <li>
                                {{ $err }}
                            </li>
                            @endforeach
                        </ul>
                        @enderror
                        <x-text-input
                            id="full_name"
                            name="full_name"
                            type="text"
                            placeholder="{{ __('Nama pengguna') }}"
                            value="{{ $user->full_name }}"
                            required
                        ></x-text-input>
                    </div>
                    <div class="lg:ml-4">
                        <x-input-label class="mb-2" for="user_name">{{ Str::title(__('user name')) }}</x-input-label>
                        @error('user_name')
                        <ul class="text-sm text-red-600 dark:text-red-400 space-y-1">
                            @foreach($errors->get('user_name') as $err)
                            <li>
                                {{ $err }}
                            </li>
                            @endforeach
                        </ul>
                        @enderror
                        <x-text-input
                            id="user_name"
                            name="user_name"
                            type="text"
                            placeholder="{{ __('Nama pengguna') }}"
                            value="{{ $user->user_name }}"
                            required
                        ></x-text-input>
                    </div>
                    <div class="lg:ml-4">
                        <x-input-label class="mb-2" for="active">Aktif?</x-input-label>
                        @error('active')
                        <ul class="text-sm text-red-600 dark:text-red-400 space-y-1">
                            @foreach($errors->get('active') as $err)
                            <li>
                                {{ $err }}
                            </li>
                            @endforeach
                        </ul>
                        @enderror
                        <input
                            id="active"
                            name="active"
                            type="checkbox"
                            class="mt-2 rounded-md shadow-sm aspect-square h-auto w-[24px]"
                            {{ $user->is_active ? 'checked' : '' }}
                    >
                    </div>
                </div>
                <div class="flex">
                    <div class="mb-4">
                        <x-input-label class="mb-2" for="email">{{ Str::title(__('email')) }}</x-input-label>
                        @error('email')
                        <ul class="text-sm text-red-600 dark:text-red-400 space-y-1">
                            @foreach($errors->get('email') as $err)
                            <li>
                                {{ $err }}
                            </li>
                            @endforeach
                        </ul>
                        @enderror
                        <x-text-input
                            id="email"
                            name="email"
                            type="email"
                            placeholder="{{ __('Email') }}"
                            value="{{ $user->email }}"
                            required
                        ></x-text-input>
                    </div>
                    <div class="ml-4 mt-6">
                        <x-button-link href="{{ route('password.request') }}">
                            Ubah Password
                        </x-button-link>
                    </div>
                </div>
                <div class="mb-4">
                    <x-input-label class="mb-2" for="department">{{ Str::title(__('department')) }}</x-input-label>
                    @error('department_id')
                    <ul class="text-sm text-red-600 dark:text-red-400 space-y-1">
                        @foreach($errors->get('department_id') as $err)
                        <li>
                            {{ $err }}
                        </li>
                        @endforeach
                    </ul>
                    @enderror
                    <x-table-select
                        table="departments"
                        @change="setDept()"
                        :selection="$dep"
                        required
                    ></x-table-select>
                </div>
                <div class="mb-4">
                    <x-input-label class="mb-2" for="role">{{ Str::title(__('role')) }}</x-input-label>
                    @error('role')
                    <ul class="text-sm text-red-600 dark:text-red-400 space-y-1">
                        @foreach($errors->get('role') as $err)
                        <li>
                            {{ $err }}
                        </li>
                        @endforeach
                    </ul>
                    @enderror
                    <select
                        id="role"
                        name="role"
                        class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 invalid:text-gray-500 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                        required
                    >
                        <option value="" disabled>Pilih role</option>
                        @foreach(\App\UserRole::asArray() as $name => $val)
                        <option value="{{ $val }}" {{ $user->role === $val ? 'selected' : '' }}>{{ Str::title($name) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <x-input-label class="mb-2" for="super">{{ Str::title(__('supervisor')) }}</x-input-label>
                    @error('super_id')
                    <ul class="text-sm text-red-600 dark:text-red-400 space-y-1">
                        @foreach($errors->get('super_id') as $err)
                        <li>
                            {{ $err }}
                        </li>
                        @endforeach
                    </ul>
                    @enderror
                    <select
                        id="super"
                        name="super_id"
                        class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 invalid:text-gray-500 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                    >
                        <option value="" disabled>Pilih atasan</option>
                        <template x-for="supervisor in supervisors">
                            <option x-text="supervisor.full_name" x-bind:selected="supervisor.id === '{{ $user->super_id }}'" x-bind:value="supervisor.id"></option>
                        </template>
                    </select>
                </div>
                <x-primary-button>
                    {{ Str::title(__('save')) }}
                </x-primary-button>
            </form>
        </div>
    </section>
    @push('scripts')
    <script>
    const form = {
        department_id : '{{ $dep }}',
        supervisors: async function() {
            try {
                return (await axios.get(`/department/${this.department_id}/supervisors`)).data;
            } catch (e) {
                Debug.trace(e);
            }
        },
        errors: {},
        setDept: async function () {
            this.department_id = this.$el.value;
        }
    }
    </script>
    @endpush
</x-app-layout>
