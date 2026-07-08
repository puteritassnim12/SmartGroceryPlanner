<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin | Smart Grocery</title>
<script src="https://cdn.tailwindcss.com"></script>
@include('layouts.admin-theme')
</head>
<body><div class="flex min-h-screen bg-gray-100">

@include('layouts.admin-sidebar')

<main class="flex-1 px-12 py-10">

    <h1 class="text-2xl font-bold mb-2">
        Inventory for {{ $user->name }}
    </h1>

    <p class="text-gray-500 mb-6">
        Email: {{ $user->email }}
    </p>

    <div class="bg-white rounded-2xl shadow p-6 max-w-5xl">

        <table class="w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="py-3 px-4 text-left">No</th>
                    <th class="py-3 px-4 text-left">Ingredient Name</th>
                    <th class="py-3 px-4 text-center">Expiry Date</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @forelse($ingredients as $i => $item)
                    <tr>
                        <td class="py-3 px-4">{{ $i + 1 }}</td>
                        <td class="py-3 px-4">
                            {{ $item->ingredient_name }}
                        </td>
                        <td class="py-3 px-4 text-center">
                            {{ $item->expiry_date ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-6 text-center text-gray-400">
                            No ingredients found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-6">
            <a href="{{ route('admin.ingredients.index') }}"
               class="text-sm text-blue-600 hover:underline">
                &larr; Back
            </a>
        </div>

    </div>

</main>
</div>
</body>
</html>


