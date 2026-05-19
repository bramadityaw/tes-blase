@props(['selection', 'table', 'where', 'subject', 'name'])

@php
    use Illuminate\Support\Facades\DB;
    $query = DB::table($table);
    if (isset($where)) {
        foreach ($where as $col => $val) {
            if (count($val) === 1) {
                $query = $query->where($col, $val);
                continue;
            }
            if (count($val) === 2) {
                [$op, $val] = $val;
                $query = $query->where($col, $op, $val);
            }
        }
    }
    $rows = $query->where('deleted_at', null)->get();
@endphp

<select {{ $attributes->merge(['id' => $subject ?? Str::singular($table), 'name' => ($name ?? ($subject ?? Str::singular($table))) . '_id', 'class' => 'border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 invalid:text-gray-500 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm']) }}>
    <option value="" disabled @selected(! isset($selection))>Pilih {{ __(Str::singular($subject ?? $table)) }}</option>
    @foreach($rows as $row)
    <option value="{{ $row->id }}" @selected(isset($selection) && $selection === $row->id)>{{ $row->name }}</option>
    @endforeach
</select>
