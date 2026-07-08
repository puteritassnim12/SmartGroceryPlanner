<x-app-layout>
    <div class="flex min-h-screen bg-gray-100">

        {{-- SIDEBAR USER --}}
        @include('layouts.sidebar')

        {{-- CONTENT --}}
        <main class="flex-1 px-14 py-10">
            {{ $slot }}
        </main>

    </div>
</x-app-layout>
