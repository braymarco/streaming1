<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Renovar Perfil') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    @if ($selectedProfile)
                        {{-- Step 3: Renewal Form --}}
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Renovar Perfil para: {{ $selectedProfile->client->name }}</h3>
                        <form action="{{ route('renewals.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="profile_id" value="{{ $selectedProfile->id }}">

                            <div class="p-4 border rounded-lg border-gray-700 bg-gray-900">
                                <p><strong>Servicio:</strong> {{ $selectedProfile->account->service->name }}</p>
                                <p><strong>Cuenta:</strong> {{ $selectedProfile->account->email }}</p>
                                <p><strong>Perfil:</strong> {{ $selectedProfile->name }}</p>
                                <p><strong>Vencimiento Actual:</strong> {{ \Carbon\Carbon::parse($selectedProfile->due_at)->format('d M, Y') }}</p>
                            </div>

                            <!-- New Due Date -->
                            <div class="mt-4">
                                <x-input-label for="due_at_after" :value="__('Nueva Fecha de Vencimiento')" />
                                <x-text-input id="due_at_after" class="block mt-1 w-full" type="date" name="due_at_after" :value="old('due_at_after')" required />
                                <x-input-error :messages="$errors->get('due_at_after')" class="mt-2" />
                            </div>

                            <!-- Amount -->
                            <div class="mt-4">
                                <x-input-label for="amount" :value="__('Monto de Renovación')" />
                                <x-text-input id="amount" class="block mt-1 w-full" type="number" step="0.01" name="amount" :value="old('amount', $selectedProfile->account->service->price)" required />
                                <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                            </div>

                            <div class="flex items-center justify-end mt-4">
                                <a href="{{ route('renewals.create') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">Cancelar</a>
                                <x-primary-button class="ms-4">
                                    {{ __('Confirmar Renovación') }}
                                </x-primary-button>
                            </div>
                        </form>

                    @else
                        {{-- Step 1 & 2: Search and Select Profile --}}
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Paso 1: Busca el Perfil a Renovar</h3>
                        <form action="{{ route('renewals.create') }}" method="GET">
                            <div class="flex">
                                <x-text-input id="search" class="block w-full" type="text" name="search" placeholder="Buscar por nombre de cliente, email de la cuenta o teléfono..." :value="request('search')" />
                                <x-primary-button class="ms-3">
                                    {{ __('Buscar') }}
                                </x-primary-button>
                            </div>
                        </form>

                        @if (request()->has('search'))
                        <div class="mt-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Paso 2: Selecciona un Perfil</h3>
                            <div class="space-y-4">
                                @forelse ($profiles as $profile)
                                    <a href="{{ route('renewals.create', ['profile_id' => $profile->id]) }}" class="block p-4 border rounded-lg border-gray-700 hover:bg-gray-700">
                                        <p class="font-semibold text-white">{{ $profile->client->name }} - {{ $profile->name }} ({{ $profile->account->service->name }})</p>
                                        <p class="text-sm text-gray-400">Cuenta: {{ $profile->account->email }}</p>
                                        <p class="text-sm text-gray-400">Vence: {{ \Carbon\Carbon::parse($profile->due_at)->format('d M, Y') }}</p>
                                    </a>
                                @empty
                                    <p>No se encontraron perfiles con ese término de búsqueda.</p>
                                @endforelse
                            </div>
                        </div>
                        @endif
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>