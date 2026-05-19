{{---
--  This component handles displaying the table of items
--  in an index page of a resource/model.
--
--  TODO: Maybe a good idea to process data in a separate class?
--
--  @param string $subject
--  @param App\Models\Model $parent
--  @param Illuminate\Eloquent\Collection|array<int, App\Models\Model> $rows
--  @param array<int, string>|array<string, pure-callable(mixed, App\Models\Model): string> $columns
--
--  $subject is used as the page title and route root namespace.
--  $rows is the Eloquent collection retrieved from the database that is passed from the controller.
--  $columns are attributes and relationships that the Eloquent models inside the collection have.
--
-- A column entry can be just a string, or a string function pair, where the function is supplied
-- the data attribute and the original object. The string is translated using
-- translation keys in lang/id.json and becomes the table column title inside the <thead>.
--
-- Example usage:
--
--  <x-index-table subject="asset" :rows="$assets" :columns="[
--      'name',
--      'stock' => fn ($stock, $asset) => $stock . ' ' . $asset->unit->name,
--      'category',
--      'brand',
--  ]"/>
--
-- If it is just a string, it will access the attribute or relationship that the model
-- has with the same name.
-- The attribute access can be nested:
--
-- <x-index-table subject="approval" :rows="$approvals" :columns="[
--      'request.requester' => fn ($m) => $m->full_name,
-- ]">
--
-- The argument supplied to the closure is the equivalent to accessing
-- $approval->request->requester. The column title to be translated is the last
-- accessed attribute. However, sometimes there are no appropriate translation
-- for the attribute to be a given table's column title. You can give a column title
-- by appending it after an | like so:
-- <x-index-table subject="approval" :rows="$approvals" :columns="[
        'request.created_at|Tanggal Diminta'
           => fn ($tgl) => \App\Support\Fmt::tanggal($tgl),
   ]">
--}}

@props(['subject', 'rows' => [], 'columns' => []])

<section class="w-full grid gap-y-2">
    <h1 class="font-semibold text-2xl text-gray-800 dark:text-gray-200">
        Data {{ Str::title(__($subject)) }}
    </h1>
    <div class="flex gap-x-4 items-center justify-between">
        @if(Route::has(Str::plural($subject) . '.create'))
            <x-button-link href="{{ route(Str::plural($subject) . '.create') }}">
                <x-icon-plus class="fill-white dark:fill-gray-600 h-4 w-auto"/>
                <span>Tambah</span>
            </x-button-link>
        @endif
        <x-search-input :on="route(Str::plural($subject) . '.search')"/>
    </div>
</section>
@if( count($rows) == 0)
<div class="w-full text-gray-800 dark:text-gray-200 px-4 my-2">
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
        {{ __('No data yet') }}.
    </h2>
</div>
@else
<div class="overflow-auto my-2">
    <table class="w-full rounded-xl text-gray-800 dark:text-gray-200">
        <thead class="border border-[#dee2e6] dark:border-gray-50">
            <tr class="w-full">
                @if(Route::has($subject . '.edit') || Route::has($subject . '.show'))
                <th class="pl-2 text-left w-fit">Aksi</th>
                @endif
                @foreach($columns as $key => $val)
                    <th class="pl-2 text-left border-l border-[#dee2e6] dark:border-gray-50">
                        @if(is_int($key))
                            @if(is_string($val))
                            @php
                            $path = Arr::where(
                                explode('.', $val),
                                fn ($x) => ! empty($x),
                            );
                            $column = Arr::where(
                                explode('|', Arr::last($path)),
                                fn ($x) => ! empty($x),
                            );
                            @endphp
                                {{ Str::title(__($column[1] ?? str_replace('_', ' ', $column[0]))) }}
                            @else
                                {{ throw new TypeError("column must be a string or a string => function pair") }}
                            @endif
                        @elseif(is_string($key))
                            @php
                            $path = Arr::where(
                                explode('.', $key),
                                fn ($x) => ! empty($x),
                            );
                            $column = Arr::where(
                                explode('|', Arr::last($path)),
                                fn ($x) => ! empty($x),
                            );
                            @endphp
                            @if(is_callable($val))
                                {{ Str::title(__($column[1] ?? str_replace('_', ' ', $column[0]))) }}
                            @else
                                {{ throw new TypeError("column must be a string or a string => function pair") }}
                            @endif
                        @else
                            {{ throw new TypeError("key of column must be an int or string") }}
                        @endif
                    </th>
                @endforeach
            </tr>
        </thead>

        <tbody class="border border-[#dee2e6] dark:border-gray-50">
            @foreach($rows as $row)
            <tr class="w-full">
                @if(Route::has($subject . '.edit') || Route::has($subject . '.show'))
                <th class="pl-2 text-left w-fit">
                    <div class="flex gap-x-2">
                        @if(Route::has($subject . '.edit'))
                            <x-button-link
                                title="Ubah"
                                class="bg-yellow-500"
                                href="{{ route($subject . '.edit', $row->id) }}">
                                <x-icon-edit class="fill-white dark:fill-gray-600 h-4 w-auto"/>
                            </x-button-link>
                        @endif
                        @if(Route::has($subject . '.show'))
                            <x-button-link
                                title="Lihat"
                                href="{{ route($subject . '.show', $row->id) }}">
                                <x-icon-eye class="fill-white dark:fill-gray-600 h-4 w-auto"/>
                            </x-button-link>
                        @endif
                    </div>
                </th>
                @endif
                @foreach($columns as $key => $column)
                    <th class="pl-2 text-left border-l border-[#dee2e6] dark:border-gray-50">
                    @if(is_int($key))
                        @if(is_string($column))
                            @php
                                $path = Arr::where(
                                    explode('.', $column),
                                    fn ($x) => ! empty($x),
                                );
                                $field = $row;
                                foreach ($path as $p) {
                                    if (is_scalar($field)) break;
                                    $field = $field->{Str::before($p, '|')};
                                }
                            @endphp
                            @if($field instanceof App\Models\Model && ! empty($field->name))
                                <div class="flex">
                                    <p>
                                        {{ $field->name }}
                                    </p>
                                    @if(Route::has(Str::plural(Arr::last($path)) . '.show'))
                                        <x-button-link :href="route(Str::plural(Arr::last($path)) . '.show', $field)">
                                            <x-icon-eye/>
                                        </x-button-link>
                                    @endif
                                </div>
                            @else
                                {{ $field instanceof BackedEnum ? $field->value : $field }}
                            @endif
                        @else
                            {{ throw new TypeError("column must be a string or a string => function pair") }}
                        @endif
                    @elseif(is_string($key))
                        @php $path = Arr::where(
                            explode('.', $key),
                            fn ($x) => ! empty($x));
                            $field = $row;
                            $original = $row;
                            foreach ($path as $p) {
                                if (is_scalar($field)) break;
                                $field = $field->{Str::before($p, '|')};
                            }
                        @endphp
                        @if(is_callable($column))
                            {{ $column($field, $original) }}
                        @else
                            {{ throw new TypeError("column must be a string or a string => function pair") }}
                        @endif
                    @else
                        {{ throw new TypeError("key of column must be an int or string") }}
                    @endif
                    </th>
                @endforeach
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $rows->links() }}
</div>
@endif
