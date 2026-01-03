<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 min-h-screen items-center justify-center flex">
    <div class="bg-white rounded p-4 shadow space-y-2 max-w-md w-full">
        <h2 class="w-full text-red-500 font-bold text-2xl text-center">Create an Account</h2>
        <form action="{{ route('register') }}" method="post" class="w-full flex flex-col space-y-2">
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

            <div class="w-full flex flex-col space-y-1 mb-6">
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


            <button type="submit"
                class="w-full inline-flex items-center justify-center rounded bg-black/20 px-4 py-2 text-sm font-semibold transition hover:bg-red-500 hover:text-white cursor-pointer focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
            Create Account</button>

        </form>

        <a href="{{ route('show.login') }}" class="w-full flex justify-end text-sm text-red-600 hover:underline">
            Already have an account? Login
        </a>

    </div>

</body>

</html>