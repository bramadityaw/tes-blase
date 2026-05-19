@props([
    'method',
])

<form {{ $attributes->merge([]) }} @if(!isset($method)) @else method="POST" @endif>
    @csrf
    @if(isset($method) && $method != 'POST') @method($method) @endif
    {{ $slot }}
</form>
