@props(['disabled' => false, 'href', 'x-bind:href', ':href'])

@if($disabled)
<div {{ $attributes->merge(['class' => 'inline-flex items-center my-2 p-2 bg-[#8ba0bf] dark:bg-gray-400 border border-transparent rounded-md font-semibold text-xs text-gray-600 dark:text-gray-600 uppercase tracking-widest focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150 cursor-default']) }}>
    {{ $slot }}
</div>
@else
<a @if(isset($href)) href="{{ $href }}" @endif
   @if(isset(${'x-bind:href'})) x-bind:href="{{ ${'x-bind:href'} }}" @endif
   @if(isset(${':href'})) :href="{{ ${':href'} }}" @endif
  class="block"
>
    <div {{ $attributes->merge(['class' => 'inline-flex gap-x-2 items-center my-2 p-2 bg-[#6366F1] dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150']) }}>
        {{ $slot }}
    </div>
</a>
@endif
