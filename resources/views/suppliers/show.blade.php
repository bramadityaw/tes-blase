<x-app-layout>
    <div class="flex w-full gap-x-4">
        <section>
            <x-button-link href="{{ route('suppliers.index') }}">
                <x-icon-arrow-left class="fill-white dark:fill-gray-600 h-4 w-auto"/>
            </x-button-link>
        </section>
        <section class="w-full">
            <table class="rounded-xl text-gray-800 dark:text-gray-200">
                <tr>
                    <td>Nama Supplier</td>
                    <td class="text-right px-2">:</td>
                    <td>{{ $supplier->name }}</td>
                </tr>
                <tr>
                    <td>Penanggung Jawab</td>
                    <td class="text-right px-2">:</td>
                    <td>{{ $supplier->pic }}</td>
                </tr>
                <tr>
                    <td>No. Telpon</td>
                    <td class="text-right px-2">:</td>
                    <td>{{ $supplier->phone_no }}</td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td class="text-right px-2">:</td>
                    <td>{{ $supplier->address }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td class="float-right">
                        <x-button-link :href="route('suppliers.edit', $supplier)">
                            Ubah
                        </x-button-link>
                    </td>
                </tr>
            </table>
        </section>
    </div>
</x-app-layout>
