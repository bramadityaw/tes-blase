<x-app-layout>
    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900 dark:text-gray-100">
            Selamat datang di {{ config('app.name') }}!
        </div>
        <div class="grid grid-cols-2 gap-x-4">
            @if(match (Auth::user()->role) {
                App\UserRole::Employee => true,
                default => false,
            })
            <a href="{{ route('requests.index') }}">
                <div class="px-3 py-2 border border-[#dee2e6] dark:bg-gray-200 rounded-md dark:text-gray-800 shadow-md hover:bg-gray-100 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                    <h1 class="mb-2 font-semibold text-xl text-center">
                        Membuat Permintaan Barang
                    </h1>
                </div>
            </a>
            @endif
            @if(match (Auth::user()->role) {
                App\UserRole::Admin, App\UserRole::Supervisor => true,
                default => false,
            })
            <a href="{{ route('approvals.index') }}">
                <div class="px-3 py-2 border border-[#dee2e6] dark:bg-gray-200 rounded-md dark:text-gray-800 shadow-md hover:bg-gray-100 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                    <h1 class="mb-2 font-semibold text-xl text-center">
                        Menyetujui Permintaan Barang
                    </h1>
                </div>
            </a>
            @endif
            @if(match (Auth::user()->role) {
                App\UserRole::Admin => true,
                default => false,
            })
            <a href="{{ route('purchases.index') }}">
                <div class="px-3 py-2 border border-[#dee2e6] dark:bg-gray-200 rounded-md dark:text-gray-800 shadow-md hover:bg-gray-100 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                    <h1 class="mb-2 font-semibold text-xl text-center">
                        Mencatat Barang Masuk
                    </h1>
                </div>
            </a>
            @endif
        </div>
    </div>
</x-app-layout>
