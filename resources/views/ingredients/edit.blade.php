<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Ingredient</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('layouts.theme')
</head>
<body class="flex min-h-screen bg-gray-100">

    <!-- Sidebar -->
    @include('layouts.sidebar')

    <!-- Main Content -->
    <main class="flex-1 px-14 py-10 max-w-xl">

        {{-- HEADER --}}
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Edit Ingredient</h2>

            <a href="{{ request('from') === 'show'
                ? route('ingredients.show', $ingredient->id)
                : route('ingredients.index') }}"
               class="px-5 py-2 rounded-full bg-gray-200 hover:bg-gray-300">
                ← Back
            </a>
        </div>

        {{-- FORM --}}
        <form method="POST" action="{{ route('ingredients.update', $ingredient->id) }}"
              class="bg-white p-6 rounded-2xl shadow space-y-4">
            @csrf
            @method('PUT')

            <input type="hidden" name="from" value="{{ request('from') }}">

            @if($errors->any())
                <div class="rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <input name="ingredient_name"
                   value="{{ old('ingredient_name', $ingredient->ingredient_name) }}"
                   class="border rounded px-4 py-2 w-full" placeholder="Ingredient Name">

            <input name="expiry_date"
                   type="date"
                   value="{{ old('expiry_date', $ingredient->expiry_date) }}"
                   class="border rounded px-4 py-2 w-full">

            <select name="category" class="border rounded px-4 py-2 w-full">
                <option value="">-- Select Category --</option>
                <option value="Vegetable" {{ old('category', $ingredient->category) == 'Vegetable' ? 'selected' : '' }}>Vegetable</option>
                <option value="Fruit" {{ old('category', $ingredient->category) == 'Fruit' ? 'selected' : '' }}>Fruit</option>
                <option value="Meat" {{ old('category', $ingredient->category) == 'Meat' ? 'selected' : '' }}>Meat</option>
                <option value="Seafood" {{ old('category', $ingredient->category) == 'Seafood' ? 'selected' : '' }}>Seafood</option>
                <option value="Dairy" {{ old('category', $ingredient->category) == 'Dairy' ? 'selected' : '' }}>Dairy</option>
                <option value="Beverage" {{ old('category', $ingredient->category) == 'Beverage' ? 'selected' : '' }}>Beverage</option>
                <option value="Other" {{ old('category', $ingredient->category) == 'Other' ? 'selected' : '' }}>Other</option>
            </select>

            <textarea name="notes" class="border rounded px-4 py-2 w-full" placeholder="Notes">{{ old('notes', $ingredient->notes) }}</textarea>

            <div class="flex justify-end gap-3 pt-4">
                <button class="px-6 py-2 rounded-full bg-blue-600 text-white hover:bg-blue-700 transition">
                    Update
                </button>
            </div>
        </form>

    </main>

</body>
</html>
