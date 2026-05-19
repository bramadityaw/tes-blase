<x-app-layout>
    <x-section-title>
        Requests
    </x-section-title>
    <div class="bg-white rounded-md px-4 py-3">
    <x-button-link :href="route('requests.create')">
        <div class="flex items-center gap-x-2">
            <x-icon-plus class="fill-gray-200 dark:fill-gray-600 h-4 w-auto"/>
            <span>Tambah</span>
        </div>
    </x-button-link>
    @if(count($requests) == 0)
    <div class="w-full text-gray-800 dark:text-gray-200 px-4 my-2">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            {{ __('No data yet') }}.
        </h2>
    </div>
    @else
    <div x-data="app" class="w-full">
        <div class="overflow-x-auto my-2 w-full">
            <table class="w-full min-w-[850px] rounded-xl text-gray-800 dark:text-gray-200">
                <thead class="border border-[#dee2e6] dark:border-gray-50">
                    <tr class="w-full">
                        <th class="pl-2 text-left min-w-4">Kode</th>
                        <th class="pl-2 text-left min-w-6">Tanggal Diajukan</th>
                        <th class="pl-2 text-left min-w-4">Status</th>
                        <th class="pl-2 text-left min-w-8">Aksi</th>
                    </tr>
                </thead>
                <tbody class="border border-[#dee2e6] dark:border-gray-50">
                    @foreach($requests as $request)
                    <tr class="w-full">
                        <th class="pl-2 text-left min-w-4">{{ $request->code }}</th>
                        <th class="pl-2 text-left min-w-6">{{ App\Support\Fmt::tanggal($request->created_at) }}</th>
                        <th class="pl-2 text-left min-w-4">
                            <x-status-info :level="match ($request->status->value) {
                                'draft' => 'warn',
                                'sent' => 'info',
                                'approved' => 'okay',
                                'rejected' => 'error',
                                }">
                                    {{ __(Str::lower($request->status->value)) }}
                            </x-status-info>
                        </th>
                        <th class="pl-2 text-left min-w-8">
                            <div class="flex gap-x-2 items-center">
                                <x-button-link :class="implode(' ', ['p-2', $request->status === App\RequestStatus::Draft ? 'bg-yellow-500': 'bg-yellow-600'])" :href="route('request.edit', $request)" :disabled="$request->status !== App\RequestStatus::Draft" title="Edit">
                                    <x-icon-edit class="@if($request->status !== App\RequestStatus::Draft->value) fill-gray-300 @else fill-white @endif dark:fill-gray-600 h-4 w-auto"/>
                                </x-button-link>
                                <button class="inline-flex items-center p-2
                                        @if($request->status === App\RequestStatus::Draft)
                                            bg-green-500
                                            hover:bg-green-600 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300
                                        @else
                                            bg-green-700
                                        @endif
                                        dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest
                                        focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150"
                                    @click="openDialog({action: 'send', request: {{ Js::from($request) }}, route: {{ Js::from(route('request.send', $request)) }}})" @disabled($request->status !== App\RequestStatus::Draft) title="Kirim"
                                >
                                    <x-icon-arrow-right :class="implode(' ', [
                                            ($request->status->value === App\RequestStatus::Draft->value
                                                    ? 'fill-white'
                                                    : 'fill-gray-300'),
                                            'dark:fill-gray-600',
                                            'h-4',
                                            'w-auto',
                                        ])"/>
                                </button>
                                <x-button-link :href="route('request.show', $request)" title="Detail">
                                    <x-icon-eye class="
                                            fill-white
                                            dark:fill-gray-600
                                            h-4
                                            w-auto
                                        "/>
                                </x-button-link>
                                <button class="inline-flex items-center p-2 @if($request->status === App\RequestStatus::Draft) bg-red-600 @else bg-red-800 @endif dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest @if($request->status === App\RequestStatus::Draft) hover:bg-red-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 @endif focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150"
                                        @disabled($request->status !== App\RequestStatus::Draft) @click="openDialog({action: 'delete', request: {{ Js::from($request) }}, route: {{ Js::from(route('request.destroy', $request)) }}})"
                                        title="Hapus"
                                >
                                    <x-icon-trash class="fill-gray-200 dark:fill-gray-600 h-4 w-auto @if($request->status === App\RequestStatus::Draft) hover:fill-gray-300 @endif"/>
                                </button>
                            </div>
                        </th>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <dialog class="rounded-md p-8 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 border-b border-gray-100 dark:border-gray-700" id="confirmDialog" closedby="any">
            <template x-if="action === 'delete'">
                <p x-text="
                    `Apakah yakin akan menghapus request dengan kode ${request.code}?`
                "></p>
            </template>
            <template x-if="action === 'send'">
                <p x-text="
                    `Apakah yakin akan mengirim request dengan kode ${request.code}?`
                "></p>
            </template>
            <div class="flex mx-auto w-fit">
                <template x-if="action === 'delete'">
                    <x-csrf-form ::action="route" method="DELETE">
                        <button type="submit">Ya</button>
                    </x-csrf-form>
                </template>
                <template x-if="action === 'send'">
                    <x-csrf-form method="POST" ::action="route">
                        <button type="submit">Ya</button>
                    </x-csrf-form>
                </template>
                <button class="ml-4" onclick="this.closest('dialog').close()">
                    Tidak
                </button>
            </div>
            <div class="absolute right-0 top-0">
                <button onclick="this.closest('dialog').close()">
                    <x-icon-cancel class="w-8 h-8"></x-icon-cancel>
                </button>
            </div>
        </dialog>
    </div>
    @endif
    </div>
    <script>
        const confirmDialog = document.getElementById('confirmDialog')
        const app = {
            action: null,
            request: null,
            route: null,
            openDialog(ctx) {
                this.action = ctx.action;
                switch (this.action) {
                    case 'delete':
                    case 'send':
                        break;
                    default:
                        throw new Error(`Unhandled action: ${this.action}`);
                }
                this.request = ctx.request;
                this.route = ctx.route;
                confirmDialog.showModal();
            }
        }
    </script>
</x-app-layout>
