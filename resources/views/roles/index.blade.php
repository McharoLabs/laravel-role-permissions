<x-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center space-x-2 text-sm leading-tight text-gray-600">
            <a href="{{ route('roles.index') }}" class="hover:text-red-500">
                Roles
            </a>

            @can(\App\Enums\Permissions::CREATE_ROLES->value)
                <button type="button" onclick="window.location='{{ route('roles.create') }}'"
                    class="inline-flex items-center justify-center rounded bg-black/20 px-4 py-2 text-sm font-semibold transition hover:bg-red-500 hover:text-white cursor-pointer focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                    Create</button>
            @endcan
        </div>
    </x-slot>

       <div class="py-12">
        <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    #
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Name
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Permissions
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Created
                                </th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Action
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($roles as $index => $role)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $index + 1 }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $role->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap max-w-xs">
                                    <div class="group relative">
                                        <span class="block truncate">
                                            {{ $role->permissions->pluck('name')->implode(', ') }}
                                        </span>

                                        <!-- Full permissions tooltip -->
                                        <div
                                            class="absolute z-10 hidden group-hover:block bg-gray-900 text-white text-xs rounded p-2 mt-1 max-w-md whitespace-normal">
                                            {{ $role->permissions->pluck('name')->implode(', ') }}
                                        </div>
                                    </div>
                                </td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $role->created_at->format('d M, Y') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right space-x-2">
                                        @can(\App\Enums\Permissions::EDIT_ROLES->value)
                                            <a href="{{ route('roles.edit', $role->id) }}" class="inline-block rounded bg-blue-600 px-3 py-1 text-white text-sm font-semibold hover:bg-blue-700 transition">
                                                Edit
                                            </a>
                                        @endcan

                                        @can(\App\Enums\Permissions::DELETE_ROLES->value)
                                            <form action="{{ route('roles.destroy', $role->id) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                            <button type="submit" class="rounded bg-red-600 px-3 py-1 text-white text-sm font-semibold hover:bg-red-700 transition">
                                                Delete
                                            </button>
                                        </form>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    {{ $roles->links() }}
</x-layout>