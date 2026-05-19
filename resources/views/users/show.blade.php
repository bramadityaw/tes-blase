<x-app-layout>
    <div class="flex w-full gap-x-4">
        <section>
            <x-button-link href="{{  route('users.index')  }}">
                <x-icon-arrow-left/>
            </x-button-link>
        </section>
        <section class="w-full">
            <table class="rounded-xl text-gray-800 dark:text-gray-200">
                <tr>
                    <td class="pr-2">Nama Lengkap:</td>
                    <td>{{ $user->full_name }}</td>
                </tr>
                <tr>
                    <td class="pr-2">Status:</td>
                    <td>
                        <x-status-info :level="$user->is_active ? 'okay' : 'error'">
                            {{ $user->is_active ? '' : 'Tidak' }} Aktif
                        </x-status-info>
                    </td>
                </tr>
                <tr>
                    <td class="pr-2">Username:</td>
                    <td>{{ $user->user_name }}</td>
                </tr>
                <tr>
                    <td class="pr-2">Email:</td>
                    <td>
                        <span class="mr-2">{{ $user->email}}</span>
                        <x-button-link href="mailto:{{ $user->email }}">
                            <x-icon-envelope/>
                        </x-button-link>
                    </td>
                </tr>
                @if($user->supervisor)
                <tr>
                    <td class="pr-2">Atasan:</td>
                    <td>
                        <span class="mr-2">{{ $user->supervisor->full_name }}</span>
                        <x-button-link :href="route('user.show', $user->supervisor)">
                            <x-icon-eye/>
                        </x-button-link>
                    </td>
                </tr>
                @endif
                <tr>
                    <td class="pr-2">Departemen:</td>
                    <td>
                        @if($user->department)
                            <span class="mr-2">{{ $user->department->name }}</span>
                            <x-button-link :href="route('department.show', $user->department)">
                                <x-icon-eye/>
                            </x-button-link>
                        @else
                            <span class="mr-2">
                                {{ $user->user_name }} tidak terdaftar dalam departemen
                            </span>
                            <x-button-link :href="route('departments.index')">
                                Daftarkan
                            </x-button-link>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="pr-2"></td>
                    <td class="float-right">
                        <x-button-link :href="route('user.edit', $user)">
                            Ubah
                        </x-button-link>
                    </td>
                </tr>
            </table>
        </section>
    </div>
</x-app-layout>
