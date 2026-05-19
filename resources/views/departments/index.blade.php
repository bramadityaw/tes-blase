<x-app-layout>
    <x-index-table subject="department" :rows="$departments" :columns="[
        'code',
        'name',
        'head' => fn ($head) => $head->full_name,
    ]"/>
</x-app-layout>
