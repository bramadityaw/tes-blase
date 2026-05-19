<x-app-layout>
    <x-index-table subject="user" :rows="$users" :columns="[
        'full_name',
        'user_name',
        'is_active' => fn ($is_active) => $is_active ? 'Aktif' : 'Tidak Aktif',
        'role' => fn ($role) => Str::title($role->value),
    ]"/>
</x-app-layout>
