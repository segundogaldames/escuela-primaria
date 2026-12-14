<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Usuarios') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-4">
                <h1 class="text-2xl my-4">
                    {{ __('Editar Usuario') }}

                </h1>


                <div
                    class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default py-2 px-4">
                    <form action="{{ route('users.update', $user) }}" method="post">
                        @csrf
                        @method('PUT')
                        @include('users._form')
                        <x-button type="submit">Guardar</x-button>
                        <x-nav-link href="{{ route(('users.index')) }}" class="font-medium text-white h-9 py-1 px-4 rounded-md !bg-blue-700 hover:!bg-blue-600 hover:text-white">Volver</x-nav-link>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
