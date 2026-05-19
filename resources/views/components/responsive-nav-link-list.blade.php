@if(! empty($routes))
<ul class="ml-4">
    @foreach($routes as $route)
    <li>
        <x-responsive-nav-link :href="route($route . '.index')" :active="request()->routeIs($route . '.index')">
            {{ Str::title(__(Str::singular($route))) }}
        </x-responsive-nav-link>
    </li>
    @endforeach
</ul>
@endif
