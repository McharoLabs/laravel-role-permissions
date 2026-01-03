<x-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-2 text-sm leading-tight text-gray-600">
            <a href="{{ route('articles.index') }}" class="hover:text-red-500">
                Articles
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
                    <form action="{{ route('articles.update', $article) }}" method="post" class="space-y-2">
                        @csrf
                        @method('PUT')

                        @php
                            $nameBorder = $errors->has('title')
                                ? 'border-red-500'
                                : 'border-gray-100';
                        @endphp

                        <div class="flex w-full flex-col space-y-1">
                            <label for="title" class="font-medium">
                                Title:
                            </label>

                            <input type="text" name="title" id="title" value="{{ old('title', $article->title) }}" class="rounded border bg-gray-100 p-2 {{ $nameBorder }}
                                       outline-none transition focus:border-black/70" required>

                            @error('title')
                                <p class="mt-1 text-sm text-red-500">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        @php
                            $contentBorder = $errors->has('content')
                                ? 'border-red-500'
                                : 'border-gray-100';
                        @endphp

                        <div class="flex w-full flex-col space-y-1">
                            <label for="content" class="font-medium">
                                Content:
                            </label>

                            <textarea cols="30" rows="10" name="content" id="content" class="rounded border bg-gray-100 p-2 {{ $contentBorder }}
                                       outline-none transition focus:border-black/70">{{ old('content', $article->content) }}</textarea>

                            @error('content')
                                <p class="mt-1 text-sm text-red-500">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        @php
                            $nameBorder = $errors->has('author')
                                ? 'border-red-500'
                                : 'border-gray-100';
                        @endphp

                        <div class="flex w-full flex-col space-y-1">
                            <label for="author" class="font-medium">
                                Author:
                            </label>

                            <input type="text" name="author" id="author" value="{{ old('author', $article->author) }}" class="rounded border bg-gray-100 p-2 {{ $nameBorder }}
                                       outline-none transition focus:border-black/70" required>

                            @error('author')
                                <p class="mt-1 text-sm text-red-500">
                                    {{ $message }}
                                </p>
                            @enderror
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