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
                    {{ __('Detalle de Rol') }}

                </h1>


                <div
                    class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default py-2 px-4">
                    <table>
                        <tr>
                            <th>Id:</th>
                            <td> {{ $role->id }} </td>
                        </tr>
                        <tr>
                            <th>Nombre:</th>
                            <td> {{ $role->name }} </td>
                        </tr>
                        <tr>
                            <th>Creado:</th>
                            <td> {{ $role->created_at->format('d-m-Y H:i:s') }} </td>
                        </tr>
                        <tr>
                            <th>Actualizado:</th>
                            <td> {{ $role->updated_at->format('d-m-Y H:i:s') }} </td>
                        </tr>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
