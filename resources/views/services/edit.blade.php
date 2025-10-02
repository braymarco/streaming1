<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Editar Servicio') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('services.update', $service) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Name -->
                        <div>
                            <x-input-label for="name" :value="__('Nombre del Servicio')" />
                            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $service->name)" required autofocus />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Profiles Count -->
                        <div class="mt-4">
                            <x-input-label for="profiles_count" :value="__('Número de Perfiles')" />
                            <x-text-input id="profiles_count" class="block mt-1 w-full" type="number" name="profiles_count" :value="old('profiles_count', $service->profiles_count)" required />
                            <x-input-error :messages="$errors->get('profiles_count')" class="mt-2" />
                        </div>

                        <!-- Price -->
                        <div class="mt-4">
                            <x-input-label for="price" :value="__('Precio por Perfil')" />
                            <x-text-input id="price" class="block mt-1 w-full" type="number" step="0.01" name="price" :value="old('price', $service->price)" required />
                            <x-input-error :messages="$errors->get('price')" class="mt-2" />
                        </div>

                        <!-- Service URL -->
                        <div class="mt-4">
                            <x-input-label for="service_url" :value="__('URL del Servicio (Opcional)')" />
                            <x-text-input id="service_url" class="block mt-1 w-full" type="url" name="service_url" :value="old('service_url', $service->service_url)" />
                            <x-input-error :messages="$errors->get('service_url')" class="mt-2" />
                        </div>

                        <!-- Logo -->
                        <div class="mt-4">
                            <x-input-label for="logo" :value="__('Logo del Servicio (Opcional)')" />
                            <input id="logo" class="block mt-1 w-full" type="file" name="logo">
                            <x-input-error :messages="$errors->get('logo')" class="mt-2" />
                            @if ($service->logo_path)
                                <img src="{{ asset('storage/' . $service->logo_path) }}" alt="{{ $service->name }}" class="mt-2 h-20">
                            @endif
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button>
                                {{ __('Actualizar Servicio') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>