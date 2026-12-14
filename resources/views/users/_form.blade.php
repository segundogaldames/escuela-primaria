<div>
    <x-label for="name" value="{{ __('Nombre') }}" />
    <x-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $user?->name ?? '')" required autofocus autocomplete="name" placeholder="Nombre del usuario" />
    @error('name')
        <p class="text-red-700 text-sm mt-2">{{ $message }}</p>
    @enderror
</div>

<div class="mt-4">
    <x-label for="email" value="{{ __('Email') }}" />
    <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $user?->email ?? '')" required autocomplete="username" />
    @error('email')
        <p class="text-red-700 text-sm mt-2">{{ $message }}</p>
    @enderror
</div>

@if ($action == 'create')
<div class="mt-4">
    <x-label for="password" value="{{ __('Password') }}" />
    <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
    @error('password')
        <p class="text-red-700 text-sm mt-2">{{ $message }}</p>
    @enderror
</div>

<div class="mt-4">
    <x-label for="password_confirmation" value="{{ __('Confirm Password') }}" />
    <x-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
</div>

@endif

<div class="mt-4 mb-5">
    @php
        $selectedRoleId = old('role', isset($user) ? $user->roles->first()?->id : null);
    @endphp
    <x-label for="role" class="">Rol</x-label>
    <x-select-input name="role">
        <option value="">Seleccione un rol...</option>
        @foreach ($roles as $role)
            <option value="{{ $role->id }}" @selected((string) $selectedRoleId === (string) $role->id)> {{ $role->name }} </option>
        @endforeach
    </x-select-input>
    @error('role')
        <p class="text-red-700 text-sm mt-2">{{ $message }}</p>
    @enderror
</div>
