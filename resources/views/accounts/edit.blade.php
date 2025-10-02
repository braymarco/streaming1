<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Editar Cuenta') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('accounts.update', $account) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Service -->
                        <div>
                            <x-input-label for="service_id" :value="__('Servicio')" />
                            <select id="service_id" name="service_id" class="block mt-1 w-full border-gray-700 bg-gray-900 text-gray-300 focus:border-indigo-600 focus:ring-indigo-600 rounded-md shadow-sm" required>
                                @foreach ($services as $service)
                                    <option value="{{ $service->id }}" @selected(old('service_id', $account->service_id) == $service->id)>{{ $service->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('service_id')" class="mt-2" />
                        </div>

                        <!-- Email -->
                        <div class="mt-4">
                            <x-input-label for="email" :value="__('Email')" />
                            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $account->email)" required />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <!-- Password -->
                        <div class="mt-4">
                            <x-input-label for="password" :value="__('Nueva Contraseña (Opcional)')" />
                            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" />
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <!-- Billing Date -->
                        <div class="mt-4">
                            <x-input-label for="billing_date" :value="__('Fecha de Facturación')" />
                            <x-text-input id="billing_date" class="block mt-1 w-full" type="date" name="billing_date" :value="old('billing_date', $account->billing_date)" required />
                            <x-input-error :messages="$errors->get('billing_date')" class="mt-2" />
                        </div>

                        <!-- Provider -->
                        <div class="mt-4">
                            <x-input-label for="provider_id" :value="__('Proveedor (Opcional)')" />
                            <select id="provider_id" name="provider_id" class="block mt-1 w-full border-gray-700 bg-gray-900 text-gray-300 focus:border-indigo-600 focus:ring-indigo-600 rounded-md shadow-sm">
                                <option value="">Ninguno</option>
                                @foreach ($providers as $provider)
                                    <option value="{{ $provider->id }}" @selected(old('provider_id', $account->provider_id) == $provider->id)>{{ $provider->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('provider_id')" class="mt-2" />
                        </div>

                        <!-- Notes -->
                        <div class="mt-4">
                            <x-input-label for="notes" :value="__('Notas (Opcional)')" />
                            <textarea id="notes" name="notes" class="block mt-1 w-full border-gray-700 bg-gray-900 text-gray-300 focus:border-indigo-600 focus:ring-indigo-600 rounded-md shadow-sm">{{ old('notes', $account->notes) }}</textarea>
                            <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                        </div>

                        <!-- Is Hidden -->
                        <div class="block mt-4">
                            <label for="is_hidden" class="inline-flex items-center">
                                <input id="is_hidden" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="is_hidden" value="1" @checked(old('is_hidden', $account->is_hidden))>
                                <span class="ms-2 text-sm text-gray-600">{{ __('Ocultar cuenta') }}</span>
                            </label>
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button>
                                {{ __('Actualizar Cuenta') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>