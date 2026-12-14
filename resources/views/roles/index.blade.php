<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Roles') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-4">
                <h1 class="text-2xl my-4">
                    {{ __('Lista de Roles') }}
                    <x-nav-link href="{{ route('roles.create') }}"
                        class="text-gray-700 text-xl !bg-gray-200 hover:!bg-gray-500 rounded-md py-2 px-4 hover:!text-gray-200">Nuevo
                        Rol</x-nav-link>
                </h1>


                <div
                    class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
                    <x-messages></x-messages>
                    <table class="w-full text-sm text-left rtl:text-right text-body">
                        <thead class="text-sm text-body bg-neutral-secondary-medium border-b border-default-medium">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-medium">
                                    Id
                                </th>
                                <th scope="col" class="px-6 py-3 font-medium">
                                    Nombre
                                </th>
                                <th scope="col" class="px-6 py-3 font-medium">

                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($roles as $role)
                                <tr
                                    class="bg-neutral-primary-soft border-b border-default hover:bg-gray-200">
                                    <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                                        {{ $role->id }}
                                    </th>
                                    <td class="px-6 py-4">
                                        {{ $role->name }}
                                    </td>

                                    <td class="px-6 py-4 text-right">
                                        <x-nav-link href="{{ route('roles.show', $role) }}"
                                            class="font-medium text-white !bg-green-700 hover:!bg-green-600 py-1 px-4 rounded-md">
                                            <x-heroicon-o-eye class="h-6 w-6 text-white"></x-heroicon-o-eye>

                                        </x-nav-link>
                                        <x-nav-link href="{{ route('roles.edit', $role) }}"
                                            class="font-medium text-white !bg-amber-500 hover:!bg-amber-400 py-1 px-4 rounded-md">
                                            <x-heroicon-o-pencil-square class="h-6 w-6 text-white"></x-heroicon-o-pencil-square>

                                        </x-nav-link>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
