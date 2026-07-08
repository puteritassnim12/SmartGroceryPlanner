<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Recipes - Smart Grocery</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@include('layouts.theme')
</head>
<body class="bg-gray-100 min-h-screen flex">

<!-- SIDEBAR -->
@include('layouts.sidebar')

<!-- MAIN CONTENT -->
<main class="flex-1 px-10 py-8">

<div class="flex items-center justify-between mb-6">
    <h1 class="text-3xl font-bold">Recipes</h1>
    <div class="flex gap-3">
        <a href="{{ route('recipes.favorites') }}"
           class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-lg font-medium transition-colors">
           Favorite Recipes
        </a>
        <a href="{{ route('recipes.select-ingredients') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg font-medium transition-colors">
           Recipe Recommendations
        </a>
    </div>
</div>

@if(session('success'))
<div class="mb-4 bg-[#f7f8ed] border border-[#d7de9b] text-[#556b2f] px-4 py-3 rounded-lg">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
    {{ session('error') }}
</div>
@endif

@if($recipes->isEmpty())
<div class="bg-white p-8 rounded-xl shadow text-center">
    <p class="text-gray-500 text-lg mb-4">No recipes available yet.</p>
    <a href="{{ route('recipes.select-ingredients') }}"
       class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
        Get Recipes Recommendations
    </a>
</div>
@else
<div class="space-y-4">
@foreach($recipes as $recipe)
<div class="bg-white p-5 rounded-xl shadow" x-data="{ open: false }">
    <div class="flex justify-between items-center cursor-pointer" @click="open = !open">
        <div class="flex items-center gap-3">
            <h3 class="text-xl font-bold">{{ $recipe->recipe_name }}</h3>
            @if(in_array($recipe->id, $savedIds))
                <span class="bg-red-100 text-red-600 text-xs px-2 py-1 rounded-full font-medium">Favorited</span>
            @endif
        </div>
        <span class="text-gray-400 transition-transform duration-200" :class="open ? 'rotate-180' : ''">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
            </svg>
        </span>
    </div>

    <div x-show="open" x-collapse class="mt-4 space-y-3">

        @if($recipe->ingredients)
        <div>
            <p class="text-sm font-semibold text-gray-700 mb-1">Ingredients:</p>
            <div class="flex flex-wrap gap-1">
                @foreach(array_filter(array_map('trim', explode(',', $recipe->ingredients))) as $ing)
                    <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full">{{ $ing }}</span>
                @endforeach
            </div>
        </div>
        @endif

        <div>
            <p class="text-sm font-semibold text-gray-700 mb-1">Instructions:</p>
            <div class="rounded-lg bg-gray-50 border border-gray-200 px-4 py-3 text-sm leading-relaxed text-gray-600">
                {{ Str::limit(preg_replace('/\s+/', ' ', $recipe->instructions), 220) }}
            </div>
        </div>

        <div class="flex gap-2 flex-wrap pt-2">
            <form method="POST" action="{{ route('recipes.toggleFavorite', $recipe->id) }}">
                @csrf
                <button type="submit"
                    class="{{ in_array($recipe->id, $savedIds) ? 'bg-red-500 hover:bg-red-600' : 'bg-blue-600 hover:bg-blue-700' }} text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                    {{ in_array($recipe->id, $savedIds) ? 'Unfavorite' : 'Add to Favorites' }}
                </button>
            </form>

            <form method="POST" action="{{ route('recipes.shopping', $recipe->id) }}">
                @csrf
                <button class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                    Shopping List
                </button>
            </form>

            <a href="{{ route('recipes.show', $recipe->id) }}"
               class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
               See Detail
            </a>

            <form method="POST" action="{{ route('recipes.destroy', $recipe->id) }}"
                  onsubmit="return confirm('Are you sure you want to delete this recipe?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                    Delete
                </button>
            </form>
        </div>
    </div>
</div>
@endforeach
</div>
@endif

</main>
</body>
</html>
