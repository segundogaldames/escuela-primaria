<div class="mb-5">
    <x-label for="name" class="">Rol</x-label>
    <x-input type="text" id="name" name="name" value="{{ old('name', $role?->name ?? '' ) }}" class="w-full"
        placeholder="Nombre del rol" />
    @error('name')
        <p class="text-red-700 text-sm mt-2">{{ $message }}</p>
    @enderror
</div>
