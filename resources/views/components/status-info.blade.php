<div {{ $attributes->merge(['class' => $style . ' min-w-[7.5em] max-w-10 inline-flex items-center my-2 px-2 py-1 border border-transparent rounded-md font-semibold text-xs uppercase tracking-widest focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150 cursor-default']) }}>
    <p class="w-full text-center text-white font-medium">
        {{ $slot }}
    </p>
</div>
