<section>

    <!-- HEADER -->
    <header class="mb-6">
        <h2 class="text-xl font-bold text-gray-800">
            Update Password
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            Use a long, random password to keep your account secure.
        </p>
    </header>

    <!-- UPDATE PASSWORD FORM -->
    <form method="POST" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- CURRENT PASSWORD -->
        <div>
            <label for="current_password" class="block text-sm font-medium text-gray-700">
                Current Password
            </label>

            <input
                id="current_password"
                name="current_password"
                type="password"
                autocomplete="current-password"
                class="mt-1 w-full rounded-lg border-gray-300 px-4 py-2
                       focus:border-[#8a9a3a] focus:ring-[#8a9a3a]"
            >

            @error('current_password', 'updatePassword')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- NEW PASSWORD -->
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">
                New Password
            </label>

            <input
                id="password"
                name="password"
                type="password"
                autocomplete="new-password"
                class="mt-1 w-full rounded-lg border-gray-300 px-4 py-2
                       focus:border-[#8a9a3a] focus:ring-[#8a9a3a]"
            >

            @error('password', 'updatePassword')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- CONFIRM PASSWORD -->
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                Confirm Password
            </label>

            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                autocomplete="new-password"
                class="mt-1 w-full rounded-lg border-gray-300 px-4 py-2
                       focus:border-[#8a9a3a] focus:ring-[#8a9a3a]"
            >

            @error('password_confirmation', 'updatePassword')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- ACTIONS -->
        <div class="flex items-center gap-4">
            <button
                type="submit"
                class="bg-[#708238] hover:bg-[#556b2f] text-white
                       px-6 py-2 rounded-xl font-semibold transition"
            >
                Save Password
            </button>

            @if (session('status') === 'password-updated')
                <p class="text-sm text-[#708238] font-medium">
                    Password updated ✔
                </p>
            @endif
        </div>

    </form>

</section>
