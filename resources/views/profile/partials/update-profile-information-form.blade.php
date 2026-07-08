<section>
    <style>
        .profile-icon-option{position:relative;display:block;cursor:pointer}
        .profile-icon-radio{position:absolute;opacity:0;pointer-events:none}
        .profile-icon-card{position:relative;display:flex;min-height:112px;flex-direction:column;align-items:center;justify-content:center;gap:8px;border:2px solid #e5e7eb;border-radius:16px;background:#fff;padding:14px;text-align:center;transition:all .2s ease}
        .profile-icon-card:hover{border-color:#FFAE56;background:#fffaf0;transform:translateY(-1px)}
        .profile-icon-radio:checked + .profile-icon-card{border-color:#F5788B;background:#fff1f4;box-shadow:0 10px 24px rgba(245,120,139,.14)}
        .profile-icon-radio:focus-visible + .profile-icon-card{outline:3px solid rgba(134,188,189,.42);outline-offset:3px}
        .profile-icon-radio:checked + .profile-icon-card::after{content:"\2713";position:absolute;right:9px;top:8px;display:flex;width:22px;height:22px;align-items:center;justify-content:center;border-radius:999px;background:#F5788B;color:#fff;font-size:12px;font-weight:900}
    </style>

    <!-- HEADER -->
    <header class="mb-6">
        <h2 class="text-xl font-bold text-gray-800">
            Profile Information
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            Update your account profile information and email address.
        </p>
    </header>

    <!-- EMAIL VERIFICATION FORM -->
    <form id="send-verification" method="POST" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <!-- UPDATE PROFILE FORM -->
    <form method="POST" action="{{ route('profile.update') }}" class="space-y-6">
        @csrf
        @method('PATCH')

        @php
            $profileIcons = [
                'leaf' => ['icon' => '&#127793;', 'label' => 'Leaf'],
                'basket' => ['icon' => '&#129530;', 'label' => 'Basket'],
                'carrot' => ['icon' => '&#129365;', 'label' => 'Carrot'],
                'chef' => ['icon' => '&#127859;', 'label' => 'Chef'],
            ];
            $selectedIcon = old('profile_icon', $user->profile_icon ?? 'leaf');
        @endphp

        <!-- PROFILE ICON -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-3">
                Profile Icon
            </label>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                @foreach($profileIcons as $key => $item)
                    <label class="profile-icon-option">
                        <input
                            type="radio"
                            name="profile_icon"
                            value="{{ $key }}"
                            class="profile-icon-radio"
                            {{ $selectedIcon === $key ? 'checked' : '' }}
                        >
                        <span class="profile-icon-card">
                            <span class="flex h-12 w-12 items-center justify-center rounded-full bg-gradient-to-br from-[#F5788B] to-[#FFAE56] text-lg font-black text-white">
                                {!! $item['icon'] !!}
                            </span>
                            <span class="text-sm font-bold text-gray-700">{{ $item['label'] }}</span>
                        </span>
                    </label>
                @endforeach
            </div>

            @error('profile_icon')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- NAME -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">
                Name
            </label>

            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $user->name) }}"
                required
                autofocus
                class="mt-1 w-full rounded-lg border-gray-300 px-4 py-2 focus:border-[#8a9a3a] focus:ring-[#8a9a3a]"
            >

            @error('name')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- EMAIL -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">
                Email
            </label>

            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email', $user->email) }}"
                required
                class="mt-1 w-full rounded-lg border-gray-300 px-4 py-2 focus:border-[#8a9a3a] focus:ring-[#8a9a3a]"
            >

            @error('email')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror

            <!-- EMAIL NOT VERIFIED -->
            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 text-sm text-yellow-700 bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                    Your email address is not verified.

                    <button
                        form="send-verification"
                        class="underline font-medium hover:text-yellow-900 ml-1"
                    >
                        Resend verification email
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-[#708238] font-medium">
                            Verification link sent!
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <!-- SAVE BUTTON -->
        <div class="flex items-center gap-4">
            <button
                type="submit"
                class="bg-[#708238] hover:bg-[#556b2f] text-white px-6 py-2 rounded-xl font-semibold transition"
            >
                Save Changes
            </button>

            @if (session('status') === 'profile-updated')
                <p class="text-sm text-[#708238] font-medium">
                    Saved ✔
                </p>
            @endif
        </div>

    </form>

</section>
