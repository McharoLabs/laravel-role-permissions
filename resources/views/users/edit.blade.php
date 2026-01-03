<x-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-2 text-sm leading-tight text-gray-600">
            <a href="{{ route('users.index') }}" class="hover:text-red-500">
                Users
            </a>

            <span>&rsaquo;</span>

            <span class="font-semibold text-gray-800">
                Edit
            </span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-xl sm:px-6 lg:px-8">
            <div class=" bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('users.update', $user) }}" method="post" class="space-y-2">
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

                            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="rounded border bg-gray-100 p-2 {{ $nameBorder }}
                                       outline-none transition focus:border-black/70" required>

                            @error('name')
                                <p class="mt-1 text-sm text-red-500">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        @php
                            $emailBorder = $errors->has('email')
                                ? 'border-red-500'
                                : 'border-gray-100';
                        @endphp

                        <div class="flex w-full flex-col space-y-1">
                            <label for="email" class="font-medium">
                                Email:
                            </label>

                            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="rounded border bg-gray-100 p-2 {{ $emailBorder }}
                                       outline-none transition focus:border-black/70" required>

                            @error('email')
                                <p class="mt-1 text-sm text-red-500">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-4">
                            @if ($roles->isNotEmpty())
                                @foreach ($roles as $role)
                                    <div class="flex items-center space-x-2">
                                        <input {{ $hasRoles->contains($role->name) ? 'checked' : '' }} type="checkbox" name="roles[]" id="role_{{ $role->id }}" value="{{ $role->name }}">
                                        <label for="role_{{ $role->id }}">{{ $role->name }}</label>
                                    </div>
                                @endforeach
                            @endif
                        </div>

                        <button type="submit"
                            class="w-full mt-6 inline-flex items-center justify-center rounded bg-black/20 px-4 py-2 text-sm font-semibold transition hover:bg-red-500 hover:text-white cursor-pointer focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                            Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layout>