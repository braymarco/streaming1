<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Realizar Venta Rápida') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    @if ($selectedProfile)
                        {{-- Step 3: Assign Client and Finalize --}}
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Paso 3: Asignar Cliente y Finalizar</h3>
                        <form action="{{ route('sales.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="profile_id" value="{{ $selectedProfile->id }}">

                            <!-- Client -->
                            <div>
                                <x-input-label for="client_id" :value="__('Asignar a Cliente')" />
                                <select id="client_id" name="client_id" class="block mt-1 w-full border-gray-700 bg-gray-900 text-gray-300 focus:border-indigo-600 focus:ring-indigo-600 rounded-md shadow-sm" required>
                                    <option value="">-- Seleccione un cliente --</option>
                                    @foreach ($clients as $client)
                                        <option value="{{ $client->id }}">{{ $client->name }} ({{ $client->whatsapp_number }})</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('client_id')" class="mt-2" />
                            </div>

                            <!-- Profile Name -->
                            <div class="mt-4">
                                <x-input-label for="profile_name" :value="__('Nombre del Perfil')" />
                                <x-text-input id="profile_name" class="block mt-1 w-full" type="text" name="profile_name" :value="old('profile_name', $selectedProfile->name)" required />
                                <x-input-error :messages="$errors->get('profile_name')" class="mt-2" />
                            </div>

                            <!-- PIN -->
                            <div class="mt-4">
                                <x-input-label for="pin" :value="__('PIN (Opcional)')" />
                                <x-text-input id="pin" class="block mt-1 w-full" type="text" name="pin" :value="old('pin', $selectedProfile->pin)" />
                                <x-input-error :messages="$errors->get('pin')" class="mt-2" />
                            </div>

                            <!-- Due Date -->
                            <div class="mt-4">
                                <x-input-label for="due_at" :value="__('Fecha de Vencimiento')" />
                                <x-text-input id="due_at" class="block mt-1 w-full" type="date" name="due_at" :value="old('due_at')" required />
                                <x-input-error :messages="$errors->get('due_at')" class="mt-2" />
                            </div>

                            <!-- Amount -->
                            <div class="mt-4">
                                <x-input-label for="amount" :value="__('Monto de Venta')" />
                                <x-text-input id="amount" class="block mt-1 w-full" type="number" step="0.01" name="amount" :value="old('amount', $selectedService->price)" required />
                                <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                            </div>

                            <div class="flex items-center justify-end mt-4">
                                <a href="{{ route('sales.create', ['service_id' => $selectedService->id]) }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">Atrás</a>
                                <x-primary-button class="ms-4">
                                    {{ __('Confirmar Venta') }}
                                </x-primary-button>
                            </div>
                        </form>

                    @elseif ($selectedService)
                        {{-- Step 2: Select Profile --}}
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Paso 2: Selecciona un Perfil Disponible para {{ $selectedService->name }}</h3>
                        <form action="{{ route('sales.create') }}" method="GET">
                            <input type="hidden" name="service_id" value="{{ $selectedService->id }}">

                            <div class="space-y-4">
                                @forelse ($accounts as $account)
                                    <div class="p-4 border rounded-lg border-gray-700">
                                        <p class="font-semibold text-white">{{ $account->email }}</p>
                                        <div class="mt-2 space-y-2">
                                            @foreach($account->profiles as $profile)
                                            <label class="flex items-center p-3 rounded-lg hover:bg-gray-700">
                                                <input type="radio" name="profile_id" value="{{ $profile->id }}" class="text-indigo-600 focus:ring-indigo-600">
                                                <span class="ms-3 text-sm text-gray-300">{{ $profile->name }}</span>
                                            </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @empty
                                    <p>No hay perfiles disponibles para este servicio.</p>
                                @endforelse
                            </div>

                            <div class="flex items-center justify-between mt-4">
                                <a href="{{ route('sales.create') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">Atrás</a>
                                <x-primary-button>
                                    {{ __('Siguiente') }}
                                </x-primary-button>
                            </div>
                        </form>

                    @else
                        {{-- Step 1: Select Service --}}
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Paso 1: Seleccionar Servicio</h3>
                        <form action="{{ route('sales.create') }}" method="GET">
                            <div>
                                <x-input-label for="service_id" :value="__('Servicio a Vender')" />
                                <select id="service_id" name="service_id" class="block mt-1 w-full border-gray-700 bg-gray-900 text-gray-300 focus:border-indigo-600 focus:ring-indigo-600 rounded-md shadow-sm" required onchange="this.form.submit()">
                                    <option value="">-- Seleccione un servicio --</option>
                                    @foreach ($services as $service)
                                        <option value="{{ $service->id }}">{{ $service->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </form>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>