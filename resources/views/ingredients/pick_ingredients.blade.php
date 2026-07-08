<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pick Ingredients</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('layouts.theme')
</head>
<body class="flex min-h-screen bg-gray-100">

    <!-- Sidebar -->
    @include('layouts.sidebar')

    <!-- Main Content -->
    <main class="flex-1 px-14 py-10">

        {{-- HEADER --}}
        <h1 class="text-2xl font-bold mb-2">Pick Ingredients</h1>
        <p class="text-gray-500 mb-6">
            Select ingredients you have to get recipe recommendations
        </p>

        {{-- FORM --}}
        <form action="{{ route('get.recommendations') }}" method="POST">
            @csrf

            {{-- INGREDIENT CHECKBOXES --}}
            <div class="grid grid-cols-3 gap-4 mb-6">
                @foreach($ingredients as $ingredient)
                    <label class="flex items-center gap-2 p-3 bg-white rounded-lg shadow hover:bg-gray-50 cursor-pointer">
                        <input type="checkbox" name="ingredients[]" value="{{ $ingredient->ingredient_name }}">
                        <span>{{ $ingredient->ingredient_name }}</span>
                    </label>
                @endforeach
            </div>

            {{-- SUBMIT BUTTON --}}
            <button type="submit"
                class="px-6 py-2.5 bg-purple-600 text-white font-semibold rounded-full hover:bg-purple-700 transition">
                Get Recipes 🍽
            </button>
        </form>

    </main>

</body>
</html>
