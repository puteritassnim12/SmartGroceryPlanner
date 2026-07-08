<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Ingredient</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('layouts.theme')
</head>
<body class="flex min-h-screen bg-gray-100">

    <!-- Sidebar -->
    @include('layouts.sidebar')

    <!-- Main Content -->
    <main class="flex-1 px-14 py-10 max-w-xl">

        {{-- HEADER --}}
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Add Ingredient</h2>
            <a href="{{ route('ingredients.index') }}"
               class="px-5 py-2 rounded-full bg-gray-200 hover:bg-gray-300">
                ← Back to Inventory
            </a>
        </div>

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <p class="mb-4 text-[#708238] font-medium">{{ session('success') }}</p>
        @endif

        {{-- FORM --}}
        <form method="POST" action="{{ route('ingredients.store') }}"
              class="bg-white p-6 rounded-2xl shadow space-y-4">
            @csrf

            <input name="ingredient_name"
                   placeholder="Ingredient Name"
                   class="border rounded px-4 py-2 w-full">

    

            <input name="expiry_date"
                   type="date"
                   class="border rounded px-4 py-2 w-full">

            <select name="category"
                    class="border rounded px-4 py-2 w-full">
                <option value="">-- Select Category --</option>
                <option value="Vegetable">Vegetable</option>
                <option value="Meat">Meat</option>
                <option value="Seafood">Seafood</option>
                <option value="Dairy">Dairy</option>
                <option value="Fruit">Fruit</option>
                <option value="Beverage">Beverage</option>
                <option value="Other">Other</option>
            </select>

            <textarea name="notes"
                      class="border rounded px-4 py-2 w-full"
                      placeholder="Notes (optional)"></textarea>

            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('ingredients.index') }}"
                   class="px-5 py-2 rounded-full bg-gray-300 hover:bg-gray-400 transition">
                    Cancel
                </a>

                <button class="px-6 py-2 rounded-full bg-[#708238] text-white hover:bg-[#556b2f] transition">
                    Save
                </button>
            </div>
        </form>

    </main>

</body>
</html>
