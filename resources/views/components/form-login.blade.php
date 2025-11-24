<div class="grid flex-1 place-items-center bg-white px-6 py-24 sm:py-32 lg:px-8 max-w-5xl mx-auto">
    <form method="POST" action="{{ route('login.perform') }}"
          class="w-full max-w-sm mx-auto bg-white shadow-md rounded px-6 pt-6 pb-8">
        @csrf

        <!-- Email -->
        <div class="mb-4">
            <label for="email" class="block text-gray-700 text-sm font-bold mb-2">
                Email
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full border rounded px-3 py-2 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-400">
            @error('email')
            <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-6">
            <label for="password" class="block text-gray-700 text-sm font-bold mb-2">
                Senha
            </label>
            <input id="password" type="password" name="password" required
                   class="w-full border rounded px-3 py-2 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-400">
            @error('password')
            <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="mb-4">
            <label class="inline-flex items-center">
                <input type="checkbox" name="remember" class="form-checkbox">
                <span class="ml-2 text-sm text-gray-600">Lembrar-me</span>
            </label>
        </div>

        <!-- Submit -->
        <div class="text-center">
            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-md shadow">
                Entrar
            </button>
        </div>
    </form>
</div>
