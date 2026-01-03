<x-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-2 text-sm leading-tight text-gray-600">
            <a href="{{ route('roles.index') }}" class="hover:text-red-500">
                Roles
            </a>

            <span>&rsaquo;</span>

            <span class="font-semibold text-gray-800">
                Edit
            </span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('roles.update', $role) }}" method="post">
                        @csrf
                        @method('PUT')

                        @php
                            $nameBorder = $errors->has('name')
                                ? 'border-red-500'
                                : 'border-gray-100';
                        @endphp

                        <div class="flex w-full flex-col space-y-1">
                            <label for="name" class="font-medium">
                                Name:
                            </label>

                            <input type="text" name="name" id="name" value="{{ old('name', $role->name) }}" class="rounded border bg-gray-100 p-2 {{ $nameBorder }}
                                       outline-none transition focus:border-black/70" required>

                            @error('name')
                                <p class="mt-1 text-sm text-red-500">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-4">
                            @if ($permissions->isNotEmpty())
                                @foreach ($permissions as $permission)
                                    <div class="flex items-center space-x-2">
                                        <input {{ $hasPermissions->contains($permission->name) ? 'checked' : '' }} type="checkbox" name="permissions[]" id="permission_{{ $permission->id }}" value="{{ $permission->name }}">
                                        <label for="permission_{{ $permission->id }}">{{ $permission->name }}</label>
                                    </div>
                                @endforeach
                            @endif
                        </div>

                        <button type="submit"
                            class="w-full mt-6 inline-flex items-center justify-center rounded bg-black/20 px-4 py-2 text-sm font-semibold transition hover:bg-red-500 hover:text-white cursor-pointer focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                            Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layout>