<x-app-layout>
    <x-index-table subject="asset" :rows="$assets" :columns="[
        'name',
        'stock' => fn ($stock, $asset) => $stock . ' ' . $asset->unit->name,
        'category',
        'brand',
    ]"/>
</x-app-layout>
