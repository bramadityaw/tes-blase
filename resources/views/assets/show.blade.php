@php
    $columns = [
        'name',
        'stock',
        'brand',
        'category',
    ];
@endphp

<x-app-layout>
    <section>
        <x-button-link href="{{ route('assets.index')  }}" >Kembali</x-button-link>
    </section>
    <div class="px-4 text-gray-800 dark:text-gray-200">
        <div class="flex">
            <section class="w-full my-2">
                <x-section-title>{{ __('Detail Aset') }}</x-section-title>
                <div class="p-2 sm:p-4 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                    <div class="max-w-xl">
                        <table>
                            <tbody>
                                @foreach($columns as $column)
                                    <tr class="pl-2 text-left">
                                        <td class="p-2">
                                            {{ Str::title(__($column)) }}
                                        </td>
                                        <td class="p-2">
                                            @if($asset->$column instanceof App\Models\Model && ! empty($asset->$column->name))
                                                <div class="flex">
                                                    <p>
                                                        {{ $asset->$column->name }}
                                                    </p>
                                                </div>
                                            @else
                                            {{ $asset->$column instanceof BackedEnum ? $asset->$column->value : $asset->$column
                                                . (! empty($asset->unit) && $column == 'stock' ? ' ' . $asset->unit->name : '') }}
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>
        <div class="flex">
            <section class="my-2">
                <div class="flex items-center gap-x-4">
                    <x-section-title>Konversi Satuan</x-section-title>
                    @if( Auth::user()->role == App\UserRole::Admin
                        || Auth::user()->role == App\UserRole::SuperAdmin
                    )
                        <button x-data @click="openDialog()" class="inline-flex items-center my-2 p-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                            <x-icon-plus class="h-4 w-auto fill-white"/>
                        </button>
                    @endif
                </div>
                @empty($asset->conversions->count())
                    <p>Tidak memiliki konversi.</p>
                @else
                    @foreach($asset->conversions as $conversion)
                    <div>
1 {{ $conversion->to->name }} = {{ $conversion->getFactor() . ' ' . $asset->unit->name . ' ' . $asset->name }}
                    </div>
                    @endforeach
                @endempty
            </section>
        </div>
    </div>
    @if(Auth::user()->role == App\UserRole::Admin)
        <dialog id="addConversion" class="rounded-md p-8 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 border-b border-gray-100 dark:border-gray-700" closedby="any">
            @php
                $next = request()->query('next');
                $action = route('asset.convert-unit', $asset);
                $action = $action . ($next ? "?next=$next" : '');
            @endphp
            <x-csrf-form
                :action="$action"
                method="POST"
            >
                <div class="inline-flex items-center gap-x-4">
                    <span class="block">1 {{ $asset->unit->name }} =</span>
                    <input
                        name="factor"
                        type="number"
                        value="1"
                        min="1"
                        step="any"
                        class="w-16 ml-1 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                    >
                    <x-table-select
                        table="units"
                        :where="[
                            'name' => ['!=', $asset->unit->name]
                        ]"
                    />
                    <button type="submit" class="inline-flex items-center my-2 p-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                        <x-icon-plus class="h-4 w-auto fill-white"/>
                    </button>
                </div>
            </x-csrf-form>
            <div class="absolute right-0 top-0">
                <button onclick="this.closest('dialog').close()">
                    <x-icon-cancel class="w-8 h-8"></x-icon-cancel>
                </button>
            </div>
        </dialog>
        <script>
            const dialog = document.getElementById("addConversion");
            function openDialog() {
                dialog.showModal();
            }
        </script>
    @endif
</x-app-layout>
