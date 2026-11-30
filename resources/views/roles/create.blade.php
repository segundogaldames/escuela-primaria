<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Roles') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-4">
                <h1 class="text-2xl my-4">
                    {{ __('Nuevo Rol') }}

                </h1>


                <div
                    class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default py-2 px-4">
                    <form action="{{ route('roles.store') }}" method="post">
                        @csrf
                        <div class="mb-5">
                            <x-label for="name" class="">Rol</x-label>
                            <x-input type="text" id="name" name="name" class="w-full"
                                placeholder="Nombre del rol" />
                            @error('name')
                                <p class="text-red-700 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                        <x-button type="submit">Guardar</x-button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
