<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ingredient Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('layouts.theme')
</head>
<body class="flex min-h-screen bg-gray-100">

    <!-- Sidebar -->
    @include('layouts.sidebar')

    <!-- Main Content -->
    <main class="flex-1 px-14 py-10 max-w-2xl">

        {{-- HEADER --}}
        <div class="flex justify-between mb-6">
            <h2 class="text-2xl font-bold">Ingredient Details</h2>

            <div class="flex gap-3">
                <a href="{{ route('ingredients.index') }}"
                   class="px-5 py-2 rounded-full bg-gray-200">
                    ← Back
                </a>

                <a href="{{ route('ingredients.edit', [$ingredient->id, 'from' => 'show']) }}"
                   class="px-5 py-2 rounded-full bg-yellow-500 text-white">
                    Update
                </a>
            </div>
        </div>

        {{-- DETAILS CARD --}}
        <div class="bg-white rounded-2xl shadow p-6 space-y-3">
            <p><b>Name:</b> {{ $ingredient->ingredient_name }}</p>
            <p><b>Category:</b> {{ $ingredient->category ?? '-' }}</p>
            <p><b>Expiry Date:</b> {{ $ingredient->expiry_date ?? '-' }}</p>
            <p><b>Added On:</b> {{ $ingredient->created_at->format('Y-m-d') }}</p>

            <p><b>Status:</b>
                @if($ingredient->expiry_date && $ingredient->expiry_date < now()->format('Y-m-d'))
                    <span class="text-red-600 font-bold">Expired</span>
                @elseif($ingredient->expiry_date && $ingredient->expiry_date <= now()->addDays(3)->format('Y-m-d'))
                    <span class="text-yellow-600 font-bold">Expiring Soon</span>
                @else
                    <span class="text-[#708238] font-bold">Fresh</span>
                @endif
            </p>

            <p><b>Notes:</b> {{ $ingredient->notes ?? '-' }}</p>
        </div>

    </main>
</body>
</html>
