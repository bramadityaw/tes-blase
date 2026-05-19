<x-app-layout>
    <div x-data="app" class="md:flex">
        <div class="w-full xl:w-3/5 xl:mr-6" x-data="assetItems">
            <template x-if="items.length === 0">
                <div class="w-full text-gray-800 dark:text-gray-200 px-4 my-2">
                    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
                        {{ __('No data yet') }}.
                    </h2>
                </div>
            </template>
            <template x-if="items.length !== 0">
            <table class="w-full rounded-xl text-gray-800 dark:text-gray-200">
                <thead class="border border-gray-600 dark:border-gray-50 ">
                    <tr class="w-full">
                        <th class="pl-2 text-left">Nama Barang</th>
                        <th class="pl-2 text-left">Jumlah Item</th>
                        <th class="pl-2 text-left" colspan="2">Satuan</th>
                    </tr>
                </thead>
                <tbody class="border border-gray-600 dark:border-gray-50">
                    <template x-for="item of items" :key="item.id">
                        <tr class="w-full border border-gray-600 dark:border-gray-50">
                            <th class="pl-2 text-left">
                                <span x-text="item.asset.name"></span>
                            </th>
                            <th class="pl-2 text-left flex justify-between">
                                <x-text-input
                                    id="edit_amount"
                                    class="max-w-16"
                                    type="number"
                                    min="1"
                                    @change="store(item.id, 'amount')"
                                    x-model:value="item.asset.amount"
                                />
                            </th>
                            <th class="pl-2 text-left">
                                <div class="flex w-full justify-between gap-x-2 items-center">
                                    <template
                                        x-if="(await availableUnits(item.id)).length == 1"
                                    >
                                            <span x-text="(await availableUnits(item.id))[0].name"></span>
                                    </template>
                                    <template
                                        x-if="(await availableUnits(item.id)).length > 1"
                                    >
                                        <select
                                            x-model="item.unit_id"
                                            @change="store(item.id, 'unit')"
                                            class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 invalid:text-gray-500 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                            <template x-for="unit of (await availableUnits(item.id))">
                                                <option :value="unit.id">
                                                    <span x-text="unit.name"></span>
                                                </option>
                                            </template>
                                        </select>
                                    </template>
                                </div>
                            </th>
                            <th>
                                <button @click="confirmDelete(item.id)" class="inline-flex items-center p-2 bg-red-600 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-red-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                    <x-icon-trash class="fill-white dark:fill-gray-600 h-4 w-auto"/>
                                </button>
                            </th>
                        </tr>
                    </template>
                </tbody>
            </table>
            </template>
        </div>
        <div class="w-full xl:w-2/5 px-4 mt-4 md:mt-0">
            <x-input-label class="mb-2" for="asset_search">Cari Barang</x-input-label>
            <template x-if="errors.assets">
                <ul class="text-sm text-red-600 dark:text-red-400 space-y-1">
                    <template x-for="err in errors.assets">
                        <li x-text="err"></li>
                    </template>
                </ul>
            </template>
            <div x-data="asset" @change="init()" class="flex flex-col gap-y-2">
                <x-search-select :assets="$assets"/>
                <div class="flex items-end gap-x-4 justify-between w-full xl:w-auto">
                    <template x-if="!isOptionsEmpty && isSelected">
                        <div class="flex flex-col justify-between">
                            <x-input-label for="amount">Jumlah Barang</x-input-label>
                            <x-text-input
                                type="number"
                                value="1"
                                min="1"
                                x-model="amount"
                                class="w-16 ml-1"
                            />
                        </div>
                    </template>
                    <template x-if="!isOptionsEmpty && isSelected">
                        <div class="flex flex-col justify-between">
                            <x-input-label for="unit">Satuan</x-input-label>
                            <select
                                id="unit"
                                class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 invalid:text-gray-500 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                <template x-if="id">
                                    <template
                                        x-for="unit of (
                                            (await axios.get(`/asset/${id}?units=1`)).data
                                        )">
                                        <option :value="unit.id">
                                            <span x-text="unit.name"></span>
                                        </option>
                                    </template>
                                </template>
                            </select>
                        </div>
                    </template>
                    <template x-if="!isOptionsEmpty && isSelected">
                        <x-primary-button @click="addToStore()">
                            <x-icon-plus class="fill-white dark:fill-gray-600 h-4 w-auto"/>
                        </x-primary-button>
                    </template>
                </div>
            </div>
            <x-csrf-form
                method="POST"
                :action="route('requests.store')"
                @submit.prevent="handleSubmit($event)">
                <div class="mt-4">
                    <x-input-label class="mb-2" for="description">Alasan</x-input-label>
                    <x-text-area id="description" name="description"></x-text-area>
                </div>
                <div class="mt-4">
                    <x-primary-button type="submit" @click="isDraft = true">
                        Simpan Draf
                    </x-primary-button>
                    <x-secondary-button type="submit" @click="isDraft = false">
                        Ajukan
                    </x-secondary-button>
                </div>
            </x-csrf-form>
        </div>
    </div>
    <dialog x-data="deleteDialog" @close="respond($event)" class="rounded-md p-8 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 border-b border-gray-100 dark:border-gray-700" id="confirmDelete" closedby="any">
        <template x-if="toDelete">
            <div class="w-4/5">
                <p x-text="
                    `Apakah yakin akan menghapus ${toDelete.name} dari invoice?`
                "></p>
                <div class="flex mx-auto w-fit">
                    <form method="dialog">
                        <button value="confirm">Ya</button>
                    </form>
                    <form method="dialog">
                        <button class="ml-4" value="cancel">
                            Tidak
                        </button>
                    </form>
                </div>
                <div class="absolute right-0 top-0">
                    <form method="dialog">
                        <button value="cancel">
                            <x-icon-cancel class="w-8 h-8"/>
                        </button>
                    </form>
                </div>
            </div>
        </template>
    </dialog>

@push('scripts')
<script>
document.addEventListener('alpine:init', function () {
    const confirmDelete = document.getElementById("confirmDelete");

    Alpine.data('deleteDialog', () => ({
        toDelete: null,
        confirm(id) {
            this.toDelete = Object.assign({id}, assets.retrieve(id));
            confirmDelete.showModal();
        },
        respond(e) {
            const returnValue = e.target.returnValue;
            if (!returnValue) {
                confirmDelete.showModal();
                return;
            }
            const assetItems = Alpine.$data(document.querySelector('[x-data="assetItems"]'));
            switch (returnValue) {
                case 'confirm':
                    assetItems.removeItem(this.toDelete.id);
                default:
                    confirmDelete.close();
            }
        }
    }));

    /**
     * The sessionStorage state is managed by the AssetStorage class, which is
     * available globally. The instance named 'assets' handles retrieving.
     * removing, iterating, parsing and stringifying the values inside sessionStorage.
     *
     * The leader/prefix is used to differentiate asset items stored in sessionStorage,
     * since the class is available in every window.
     */
    const leader = {{ Js::from(Route::currentRouteName()) }}
        + ":" + {{ Js::from(Auth::user()->id) }};
    const assets = new AssetStorage(sessionStorage, leader);

    Alpine.data('app', () => ({
        setErrors(errs) {
            this.errors = {...errs};
        },
        errors: {
            assets: null,
        },
        isDraft: true,
        handleSubmit: async function(e) {
            const routePath = e.target.action;
            const httpMethod = e.target.method;
            const formInputs = e.target.elements;
            const csrfToken = formInputs._token.value;

            try {
                const response = await axios.post(routePath, {
                    _token: csrfToken,
                    assets: JSON.stringify([...assets.iter()]),
                    description: formInputs.description.value,
                    isDraft: this.isDraft ? 1 : 0,
                }, {
                        headers: {
                            'Content-Type': 'multipart/form-data',
                        },
                   });
            } catch (err) {
                if (err.response.status === 302) {
                    const redirectResponse = err.response.data;
                    assets.clear();
                    location.href = redirectResponse.route;
                    return;
                }
                if (err.response.status === 500) {
                    Toastify({
                        text: `Ada masalah server\n`,
                        className: 'rounded-md p-8 bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-200 border-b border-gray-100 dark:border-gray-800 absolute right-10',
                        selector: document.querySelector('[x-data="app"]'),
                    }).showToast();
                }
                const errors = err.response?.data.errors;
                this.setErrors(errors);
            }
        }
    }));

    Alpine.data('assetItems', () => ({
        assets,
        items: [...assets.iter()],
        currentlyEditing: new Map(),
        isEditing(id, type /* 'amount' | 'any' */) {
            if (type === 'any') return !!this.currentlyEditing.get(id);
            return type && this.currentlyEditing.get(id) === type;
        },
        edit(id, type /* 'amount' | 'any'*/) {
            if (this.isEditing(id, type)) {
                this.currentlyEditing.set(id, null);
                return;
            }
            this.currentlyEditing.set(id, type);
        },
        availableUnits: async function(id) {
            const path = `/asset/${id}`;
            const units = [];

            try {
                const response = await axios.get(path);
                const asset = response.data;
                units.push(asset.unit);
            } catch (e) {
                @if(config('app.debug')) throw e; @endif
                return [];
            }

            try {
                const response = await axios.get(path + '?conversions=1');
                const conversions = response.data;
                for (let conv of conversions) {
                    units.push(conv);
                }
            } catch (e) {
                @if(config('app.debug')) throw e; @endif
                return [];
            }
            return units;
        },
        findItem(id) {
            return this.items.find(e => e.id === id);
        },
        store(id, type /* 'amount' | 'unit' */) {
            const item = this.findItem(id);
            let inputElement;
            switch (type) {
                case 'unit':
                    inputElement = this.$el.closest('th')
                        .querySelector('select[x-model="item.unit_id"]');
                    break;
                default:
                    inputElement = this.$el.closest('th')
                        .querySelector(`input#edit_${type}`);
                    break;
            }
            // Removing '.'s and ','s is fine, since UUIDs do not have them.
            const value = inputElement.value.replace(/,|\./g, '');
            const converted = Number(value);
            item.asset[type] = isNaN(converted) ? value : converted;
            this.assets.store(id, item.asset);
            this.currentlyEditing.clear();
            inputElement.value = value;
        },
        confirmDelete(id) {
            const dialog = Alpine.$data(document.querySelector('dialog[x-data="deleteDialog"]'));
            dialog.confirm(id, this);
        },
        removeItem(id) {
            if (!id) throw new Error(`removeItem: id is ${id}`);
            this.assets.remove(id);
            this.items = this.items.filter((item) => item.id != id);
            this.currentlyEditing.clear();
        },
    }));
    Alpine.data('asset', () => ({
        assetSearcher: null,
        id: null,
        name: null,
        amount: 1,
        unit_id: null,
        init() {
            const assetSearcher = this.$el.querySelector('[x-data="searchSelect"]');
            this.assetSearcher = Alpine.$data(assetSearcher);
            this.id     = this.assetSearcher.selected?.id;
            this.name   = this.assetSearcher.selected?.name;
        },
        get isOptionsEmpty() {
            return this.assetSearcher.isEmpty;
        },
        get isSelected() {
            return this.id !== undefined && this.id !== null;
        },
        addToStore() {
            const assetItems = Alpine.$data(document.querySelector('[x-data="assetItems"]'));
            const unitSelector = this.$el.parentElement.querySelector('select#unit');
            const unit_id = unitSelector.selectedOptions[0].value;

            if (this.id && this.name) {
                const asset = {
                    name: this.name,
                    amount: this.amount,
                    unit_id,
                };
                assetItems.items.push({id: this.id, asset})
                assets.store(this.id, asset);
                this.clear();
            }
        },
        clear() {
            this.id      = null;
            this.name    = null;
            this.unit_id = null;
            this.assetSearcher.clear();
        }
    }));
});
</script>
@endpush
</x-app-layout>
