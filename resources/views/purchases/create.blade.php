<x-app-layout>
    <div class="px-4 xl:px-0">
        <x-section-title>
            Catat Pembelian
        </x-section-title>
        <div x-data="app" class="md:flex md:gap-x-4">
            <div class="w-full mb-4 xl:w-3/5 xl:mr-6 xl:mb-0" x-data="assetItems">
                <template x-if="items.length === 0">
                    <div class="w-full text-gray-800 dark:text-gray-200 px-4 my-2">
                        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
                            {{ __('No data yet') }}.
                        </h2>
                    </div>
                </template>
                <template x-if="items.length !== 0">
                    <div class="overflow-x-auto">
                        <table class="w-full rounded-xl text-gray-800 dark:text-gray-200">
                            <thead class="border border-gray-600 dark:border-gray-50 ">
                                <tr class="w-full">
                                    <th class="pl-2 text-left">Nama Barang</th>
                                    <th class="pl-2 text-left">Jumlah</th>
                                    <th class="pl-2 text-left">Satuan</th>
                                    <th class="pl-2 text-left" colspan="2">Harga</th>
                                </tr>
                            </thead>
                            <tbody class="border border-gray-600 dark:border-gray-50">
                                <template x-for="item of items" :key="item.id">
                                    <tr class="w-full border border-gray-600 dark:border-gray-50">
                                        <th class="pl-2 text-left">
                                            <span x-text="item.asset.name"></span>
                                        </th>
                                        <th class="pl-2 text-left">
                                            <div class="flex gap-x-2 items-center">
                                                    <x-text-input
                                                        id="edit_amount"
                                                        class="max-w-16"
                                                        type="number"
                                                        min="1"
                                                        @change="store(item.id, 'amount')"
                                                        x-model="item.asset.amount"
                                                    />
                                            </div>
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
                                                            <option
                                                                :selected="item.asset.unit_id == unit.id"
                                                                :value="unit.id">
                                                                <span x-text="unit.name"></span>
                                                            </option>
                                                        </template>
                                                    </select>
                                                </template>
                                                <x-button-link
                                                    x-bind:href="'/asset/'
                                                            + item.id
                                                            + '?next='
                                                            + window.location.href">
                                                    <x-icon-plus class="fill-gray-200 dark:fill-gray-600 h-4 w-auto"/>
                                                </x-button-link>
                                            </div>
                                        </th>
                                        <th class="pl-2 text-left">
                                            <div class="flex gap-x-2 items-center">
                                                <span>Rp</span>
                                                <x-text-input
                                                    class="max-w-36"
                                                    id="edit_price"
                                                    x-mask:dynamic="$money($input, ',')"
                                                    x-model="item.asset.price"
                                                    @change="store(item.id, 'price')"
                                                />
                                            </div>
                                        </th>
                                        <th>
                                            <button @click="confirmDelete(item.id)">
                                                <x-icon-trash class="fill-red-600 h-6 w-auto"/>
                                            </button>
                                        </th>
                                    </tr>
                                </template>
                                <tr>
                                    <th class="pl-2 text-left" colspan="3">Total Biaya:</th>
                                    <th class="pl-2 text-left">
                                        <span x-text="Support.rupiah(totalPrice)"></span>
                                    </th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </template>
            </div>
            <div class="w-full xl:w-2/5">
                <x-input-label class="mb-2" for="asset_search">Cari Asset</x-input-label>
                <template x-if="errors.purchases">
                    <ul class="text-sm text-red-600 dark:text-red-400 space-y-1">
                        <template x-for="err in errors.purchases">
                            <li x-text="err"></li>
                        </template>
                    </ul>
                </template>
                <div x-data="asset" @change="init()">
                    <x-search-select :assets="$assets"/>
                    <div class="flex items-end gap-x-4 justify-between w-full xl:w-auto">
                        <template x-if="!isOptionsEmpty && isSelected">
                            <div class="flex flex-col justify-between">
                                <x-input-label for="amount">Jumlah Barang</x-input-label>
                                <x-text-input
                                    id="amount"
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
                                    x-model="unit"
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
                            <div class="flex flex-col justify-between">
                                <x-input-label for="price">Harga Per Satuan</x-input-label>
                                <div class="flex items-center gap-x-2">
                                    <span class="text-gray-800 dark:text-gray-200">Rp.</span>
                                    <x-text-input
                                        id="price"
                                        x-mask:dynamic="$money($input, ',')"
                                        x-model="price"
                                        class="w-full ml-1"
                                    />
                                </div>
                            </div>
                        </template>
                        <template x-if="!isOptionsEmpty && isSelected">
                            <x-primary-button @click="addToStore()">
                                <x-icon-plus class="fill-gray-200 dark:fill-gray-600 h-4 w-auto"/>
                            </x-primary-button>
                        </template>
                    </div>
                </div>
                <x-csrf-form
                    method="POST"
                    :action="route('purchases.store')"
                    @submit.prevent="handleSubmit($event)">
                    <div class="mt-4">
                        <x-input-label class="mb-2" for="proof">Bukti Pembelian</x-input-label>
                        <template x-if="errors.proof">
                            <ul class="text-sm text-red-600 dark:text-red-400 space-y-1">
                                <template x-for="err in errors.proof">
                                    <li x-text="err"></li>
                                </template>
                            </ul>
                        </template>
                        <x-text-input type="file" id="proof" name="proof" accept="image/png, image/jpeg, application/pdf"></x-text-input>
                    </div>
                    <div class="mt-4">
                        <x-primary-button>
                            Simpan
                        </x-primary-button>
                    </div>
                </x-csrf-form>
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
        </div>
    </div>
@push('scripts')
<script>
/**
 * This page contains the form for creating a purchase/invoice,
 * The form needs to track two states:
 *
 * 1. Reactive, in-memory state
 * 2. sessionStorage state
 *
 * seesionStorage is needed so that when the user encounters a new asset
 * to purchase, they can create a new asset in the master data and continue
 * inputting the newly recorded asset in the invoice.
 */

// This function is needed because x-mask formats
// the input element's value. We need to change it
// back to a number.
function normalizePrice(price) {
    switch (typeof price) {
        case 'number':
            return price;
        case 'string':
            return Number(price.replace(/,|\./g, ''));
        case 'object':
            if (price instanceof Array) {
                return Number((price+'').replace(/,|\./g, ''));
            }
    }
    throw new UnreachableError(price);
}

const confirmDelete = document.getElementById("confirmDelete");
document.addEventListener('alpine:init', function () {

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

    Alpine.data('app', () => ({
        setErrors(errs) {
            this.errors = {...errs};
        },
        errors: {
            purchases: null,
            proof: null,
        },
        handleSubmit: async function(e) {
            const routePath = e.target.action;
            const httpMethod = e.target.method;
            const formInputs = e.target.elements;
            const csrfToken = formInputs._token.value;

            try {
                const response = await axios.post(routePath, {
                    _token: csrfToken,
                    purchases: JSON.stringify([...assets.iter()]),
                    proof: formInputs.proof.files[0],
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
                const errors = err.response?.data.errors;
                this.setErrors(errors);
            }
        }
    }));

    /**
     * The sessionStorage state is managed by the AssetStorage class, which is
     * avaliable globally. The instance named assets handles retrieving.
     * removing, iterating, parsing and stringifying the values inside sessionStorage.
     */
    const leader = {{ Js::from(Route::currentRouteName()) }}
        + ":" + {{ Js::from(Auth::user()->id) }};
    const assets = new AssetStorage(sessionStorage, leader);

    Alpine.data('assetItems', () => ({
        assets,
        items: [...assets.iter()],
        currentlyEditing: new Map(),
        get totalPrice() {
            return this.items.reduce((acc, curr) => {
                const price = Number(normalizePrice(curr.asset.price));
                const amount = Number(curr.asset.amount);
                return acc + price * amount;
            }, 0);
        },
        isEditing(id, type /* 'amount' | 'price' | 'any' */) {
            if (type === 'any') return !!this.currentlyEditing.get(id);
            return type && this.currentlyEditing.get(id) === type;
        },
        edit(id, type /* 'amount' | 'price' | 'any'*/) {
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
        store(id, type /* 'amount' | 'price' | 'unit' */) {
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

    Alpine.data('searchSelect', () => ({
        open: false,
        search: '',
        selected: null,
        get isEmpty() {
            return this.filteredOptions.length === 0;
        },
        get filteredOptions() {
            return this.search != '' && [...this.$refs.select.options]
            .map(o => ({text: o.text, value: o.value}))
            .filter((o) => {
                const id = o.value;
                return o.text.toLowerCase().includes(this.search.toLowerCase()) && !assets.has(id);
            })
        },
        selectOption: function(option) {
            this.$refs.select.value = option.value;
            this.search = option.text;
            const id = option.value;
            this.selected = {
                id,
                name: option.text,
            };
            this.open = false;
            this.$dispatch('change');
            option.text = '';
        },
        clear() {
            this.search = '';
            this.selected = null;
        }
    }));

    Alpine.data('asset', () => ({
        assetSearcher: null,
        id: null,
        name: null,
        price: 10_000,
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
            const price = Number(this.price.replace(/,|\./g, ''));

            if (this.id && this.name) {
                const asset = {
                    name: this.name,
                    amount: this.amount,
                    price,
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

