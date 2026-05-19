<!-- Navigation Links -->
@php
    $role = Auth::user()->role->value;
@endphp
<nav class="hidden sm:-my-px sm:ms-10 sm:block max-h-{80dvh} overflow-y-auto">
    <div class="p-4 rounded-md bg-white dark:bg-gray-800">
        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
            {{ __('Dashboard') }}
        </x-nav-link>
        @if($role === 'superadmin')
        <x-nav-section title="Akun">
            <x-nav-link-list :routes="[
                'users',
                'departments',
                'suppliers',
            ]">
            </x-nav-link-list>
        </x-nav-section>
        @endif
        @if($role === 'admin' || $role === 'superadmin')
            <x-nav-section title="Master">
                <x-nav-link-list :routes="[
                        'assets',
                        'units',
                        'categories',
                        'brands',
                    ]">
                </x-nav-link-list>
            </x-nav-section>
        @endif
        <x-nav-section title="Transaksi">
            @php
                $routes = [];
                if (match($role) {'supervisor', 'admin' => true, default => false,}) {
                    $routes[] = 'approvals';
                }
                if (match($role) {'admin', 'superadmin' => true, default => false,}) {
                    $routes[] = 'purchases';
                }
                if (match($role) {'employee' => true, default => false, }) {
                    $routes[] = 'requests';
                }
            @endphp
            <x-nav-link-list :routes="$routes">
            </x-nav-link-list>
        </x-nav-section>
    </div>
</nav>
