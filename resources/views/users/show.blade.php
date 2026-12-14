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
                    {{ __('Detalle de Usuario') }}

                </h1>


                <div
                    class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default py-2 px-4 mb-4">
                    <table class="w-full text-sm text-left rtl:text-right text-body">
                        <tr class="bg-neutral-primary-soft border-b border-default hover:bg-gray-200">
                            <th scope="col" class="px-6 py-4 font-medium text-heading whitespace-nowrap">Id:</th>
                            <td scope="col"> {{ $user->id }} </td>
                        </tr>
                        <tr class="bg-neutral-primary-soft border-b border-default hover:bg-gray-200">
                            <th scope="col" class="px-6 py-4 font-medium text-heading whitespace-nowrap">Nombre:</th>
                            <td scope="col"> {{ $user->name }} </td>
                        </tr>
                        <tr class="bg-neutral-primary-soft border-b border-default hover:bg-gray-200">
                            <th scope="col" class="px-6 py-4 font-medium text-heading whitespace-nowrap">Email:</th>
                            <td scope="col"> {{ $user->email }} </td>
                        </tr>
                        <tr class="bg-neutral-primary-soft border-b border-default hover:bg-gray-200">
                            <th scope="col" class="px-6 py-4 font-medium text-heading whitespace-nowrap">Rol:</th>
                            <td scope="col"> {{ $user->roles->first()?->name ?? 'Sin rol' }} </td>
                        </tr>
                        <tr class="bg-neutral-primary-soft border-b border-default hover:bg-gray-200">
                            <th scope="col" class="px-6 py-4 font-medium text-heading whitespace-nowrap">Creado:</th>
                            <td scope="col"> {{ $user->created_at->format('d-m-Y H:i:s') }} </td>
                        </tr>
                        <tr class="bg-neutral-primary-soft border-b border-default hover:bg-gray-200">
                            <th scope="col" class="px-6 py-4 font-medium text-heading whitespace-nowrap">Actualizado:</th>
                            <td scope="col"> {{ $user->updated_at->format('d-m-Y H:i:s') }} </td>
                        </tr>
                    </table>
                </div>

                <x-nav-link href="{{ route(('users.index')) }}" class="font-medium text-white py-1 px-4 rounded-md !bg-blue-700 hover:!bg-blue-600 hover:text-white">Volver</x-nav-link>
            </div>
        </div>
    </div>
</x-app-layout>
