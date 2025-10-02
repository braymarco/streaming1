<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Gestión de Cuentas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-end mb-4">
                        <a href="{{ route('accounts.create') }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 active:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                            {{ __('Crear Nueva Cuenta') }}
                        </a>
                    </div>
                    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th scope="col" class="px-6 py-3">
                                        Cuenta
                                    </th>
                                    <th scope="col" class="px-6 py-3">
                                        Proveedor
                                    </th>
                                    <th scope="col" class="px-6 py-3">
                                        Facturación
                                    </th>
                                    <th scope="col" class="px-6 py-3">
                                        Perfiles
                                    </th>
                                    <th scope="col" class="px-6 py-3">
                                        <span class="sr-only">Acciones</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($accounts as $account)
                                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        {{ $account->email }}<br>
                                        <span class="text-xs text-gray-500">{{ $account->service->name }}</span>
                                    </th>
                                    <td class="px-6 py-4">
                                        {{ $account->provider->name ?? 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        {{ $account->billing_date }}
                                    </td>
                                    <td class="px-6 py-4">
                                        {{ $account->profiles->whereNotNull('client_id')->count() }} / {{ $account->service->profiles_count }}
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('accounts.edit', $account) }}" class="font-medium text-blue-600 dark:text-blue-500 hover:underline">Editar</a>
                                        <form action="{{ route('accounts.destroy', $account) }}" method="POST" class="inline-block ml-4">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-medium text-red-600 dark:text-red-500 hover:underline">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>