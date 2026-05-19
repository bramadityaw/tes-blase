@props(["on", "old" => request()->query("q")])

<form action="{{ $on }}">
    <div class="grid grid-cols-6 gap-x-4 items-center">
        <x-text-input placeholder="Cari" name="q" type="search" class="col-span-4" value="{{ $old ?? '' }}"/>
        <x-primary-button class="flex items-center h-11">
            <x-icon-search class="fill-white dark:fill-gray-600 h-5 w-auto"/>
        </x-primary-button>
    </div>
</form>
