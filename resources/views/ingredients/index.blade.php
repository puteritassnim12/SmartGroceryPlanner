<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('layouts.theme')
</head>
<body class="flex min-h-screen bg-gray-100">

    <!-- Sidebar -->
    @include('layouts.sidebar')

    <!-- Main Content -->
    <main class="flex-1 px-14 py-10">

        {{-- TITLE --}}
        <div class="mb-6 page-hero">
            <h1 class="text-2xl font-bold text-gray-800">Inventory</h1>
            <p class="text-gray-500 mt-1">Manage your grocery items</p>
        </div>

        {{-- EXPIRED NOTIFICATION --}}
        @if($expiredCount > 0)
            <div class="mb-6 px-4 py-3 rounded-lg bg-red-100 text-red-700 flex items-center justify-center gap-2 max-w-6xl mx-auto">
                You have {{ $expiredCount }} expired item{{ $expiredCount > 1 ? 's' : '' }}!
            </div>
        @endif

        {{-- ACTION BUTTONS --}}
        <div class="mb-6 flex gap-3 justify-center">
            <a href="{{ route('ingredients.create') }}"
               class="inline-flex items-center px-6 py-2.5 bg-[#708238] text-white text-sm font-semibold rounded-full shadow hover:bg-[#556b2f] transition">
                + Add Ingredient
            </a>

            <a href="{{ route('recipes.recommend') }}"
               class="inline-flex items-center px-6 py-2.5 bg-purple-600 text-white text-sm font-semibold rounded-full shadow hover:bg-purple-700 transition">
                Get Recipe Recommendation
            </a>
        </div>

        {{-- TABLE CARD --}}
        <div class="bg-white rounded-2xl shadow px-6 py-5 max-w-6xl mx-auto table-shell">
            <table class="w-full text-sm text-gray-700 inventory-table">
                <thead class="bg-gray-100 text-gray-600">
                    <tr>
                        <th class="py-3 px-4 text-center">No</th>
                        <th class="py-3 px-4 text-left">Ingredient Name</th>
                        <th class="py-3 px-4 text-center">Expiry</th>
                        <th class="py-3 px-4 text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($ingredients as $i => $item)
                    <tr class="
                        {{ $item->expiry_date && $item->expiry_date < now()->format('Y-m-d')
                            ? 'bg-red-100 hover:bg-red-200'
                            : 'hover:bg-gray-50'
                        }}">
                        <td class="py-3 px-4 text-center">{{ $i + 1 }}</td>

                        <td class="py-3 px-4 font-medium">
                            {{ $item->ingredient_name }}
                        </td>

                        <td class="py-3 px-4 text-center
                            {{ $item->expiry_date && $item->expiry_date < now()->format('Y-m-d')
                                ? 'text-red-600 font-semibold'
                                : ''
                            }}">
                            {{ $item->expiry_date ?? '-' }}
                        </td>

                        <td class="py-3 px-4 text-center">
                            <div class="flex justify-center gap-2">

                                <a href="{{ route('ingredients.show', $item->id) }}"
                                   class="px-4 py-1.5 bg-blue-500 text-white text-xs font-medium rounded-full hover:bg-blue-600">
                                    Show
                                </a>

                                <a href="{{ route('ingredients.edit', $item->id) }}"
                                   class="px-4 py-1.5 bg-yellow-500 text-white text-xs font-medium rounded-full hover:bg-yellow-600">
                                    Edit
                                </a>

                                <form method="POST" action="{{ route('ingredients.destroy', $item->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Delete this item?')"
                                            class="px-4 py-1.5 bg-red-500 text-white text-xs font-medium rounded-full hover:bg-red-600">
                                        Delete
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-gray-400">
                            No data available
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </main>

</body>
</html>

