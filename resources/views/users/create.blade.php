<x-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-2 text-sm leading-tight text-gray-600">
            <a href="{{ route('users.index') }}" class="hover:text-red-500">
                Users
            </a>

            <span>&rsaquo;</span>

            <span class="font-semibold text-gray-800">
                Create
            </span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-xl sm:px-6 lg:px-8">
            <div class=" bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('users.store') }}" method="post" class="w-full flex flex-col space-y-2">
            @csrf
            
            <div class="w-full flex flex-col space-y-1">
                <label for="name">Name:</label>
                <input type="name" name="name" id="name" value="{{ old('name') }}"
                    class="
                    bg-gray-100 rounded p-2 
                    border 
                    {{ $errors->has('name') ? 'border-red-500' : 'border-gray-100' }}
                    focus:border-black/70 outline-none transition"
                    required>
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
            </div>

            <div class="w-full flex flex-col space-y-1">
                <label for="email">Email:</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}"
                    class="
                    bg-gray-100 rounded p-2 
                    border 
                    {{ $errors->has('email') ? 'border-red-500' : 'border-gray-100' }}
                    focus:border-black/70 outline-none transition"
                    required>
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
            </div>

            <div class="w-full flex flex-col space-y-1">
                <label for="password">Password:</label>
                <input type="password" name="password" id="password"
                    class="
                    bg-gray-100 rounded p-2 
                    border 
                    {{ $errors->has('password') ? 'border-red-500' : 'border-gray-100' }}
                    focus:border-black/70 outline-none transition"
                    required>
                    @error('password')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
            </div>

            <div class="w-full flex flex-col space-y-1 ">
                <label for="password_confirmation">Confirm Password:</label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                    class="
                    bg-gray-100 rounded p-2 
                    border 
                    {{ $errors->has('password_confirmation') ? 'border-red-500' : 'border-gray-100' }}
                    focus:border-black/70 outline-none transition"
                    required>
                    @error('password_confirmation')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
            </div>

            <div class="grid grid-cols-4 mb-6">
                            @if ($roles->isNotEmpty())
                                @foreach ($roles as $role)
                                    <div class="flex items-center space-x-2">
                                        <input type="checkbox" name="roles[]" id="role_{{ $role->id }}" value="{{ $role->name }}">
                                        <label for="role_{{ $role->id }}">{{ $role->name }}</label>
                                    </div>
                                @endforeach
                            @endif
                        </div>


            <button type="submit"
                class="w-full inline-flex items-center justify-center rounded bg-black/20 px-4 py-2 text-sm font-semibold transition hover:bg-red-500 hover:text-white cursor-pointer focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
            Create</button>

        </form>
                </div>
            </div>
        </div>
    </div>
</x-layout>