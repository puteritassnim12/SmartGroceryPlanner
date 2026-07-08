<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans">

<div class="flex min-h-screen">

    {{-- SIDEBAR --}}
    @include('layouts.admin-sidebar')

    <div class="flex-1 flex flex-col">

        {{-- TOP BAR --}}
        <header class="bg-white border-b px-10 py-4 flex justify-between items-center">
            <h2 class="text-lg font-semibold text-gray-800">
                Admin Panel
            </h2>

            <div class="flex items-center gap-6">
                <span class="text-sm text-gray-600">
                    {{ Auth::user()->name }}
                </span>

                <a href="{{ route('admin.profile.edit') }}"
                   class="text-sm text-gray-600 hover:text-gray-800">
                    Profile
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-sm text-red-500 hover:text-red-600">
                        Logout
                    </button>
                </form>
            </div>
        </header>

        {{-- PAGE CONTENT --}}
        <main class="flex-1 px-12 py-10">
            @yield('content')
        </main>

    </div>
</div>

</body>
</html>
