<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Favorite Recipes - Smart Grocery</title>
<script src="https://cdn.tailwindcss.com"></script>
@include('layouts.theme')
</head>
<body class="bg-gray-100 min-h-screen flex">

<!-- SIDEBAR -->
@include('layouts.sidebar')

<!-- MAIN CONTENT -->
<main class="flex-1 px-10 py-8">

<div class="flex items-center justify-between mb-6">
    <h1 class="text-3xl font-bold">Favorite Recipes</h1>
    <a href="{{ route('recipes.index') }}"
       class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-2 rounded-lg font-medium transition-colors">
        Back to Recipes
    </a>
</div>

@if(session('success'))
<div class="mb-4 bg-[#f7f8ed] border border-[#d7de9b] text-[#556b2f] px-4 py-3 rounded-lg">
    {{ session('success') }}
</div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

@forelse($recipes as $recipe)
<div class="bg-white p-6 rounded-xl shadow border-l-4 border-red-400">

    <h3 class="text-xl font-bold mb-2">{{ $recipe->recipe_name }}</h3>

    @if($recipe->ingredients)
    <div class="flex flex-wrap gap-1 mb-3">
        @foreach(array_slice(array_filter(array_map('trim', explode(',', $recipe->ingredients))), 0, 5) as $ing)
            <span class="bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded-full">{{ $ing }}</span>
        @endforeach
        @if(count(array_filter(array_map('trim', explode(',', $recipe->ingredients)))) > 5)
            <span class="text-gray-400 text-xs px-2 py-1">+{{ count(array_filter(array_map('trim', explode(',', $recipe->ingredients)))) - 5 }} more</span>
        @endif
    </div>
    @endif

    <div class="mb-4 rounded-lg bg-gray-50 border border-gray-200 px-4 py-3 text-sm leading-relaxed text-gray-600">
        {{ Str::limit(preg_replace('/\s+/', ' ', $recipe->instructions), 140) }}
    </div>

    <div class="flex gap-2 flex-wrap">
        <a href="{{ route('recipes.show', [$recipe->id, 'from' => 'favorites']) }}"
           class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
            See Detail
        </a>

        <form method="POST" action="{{ route('recipes.shopping', $recipe->id) }}">
            @csrf
            <button class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                Shopping List
            </button>
        </form>

        <form method="POST" action="{{ route('recipes.favorite.delete', $recipe->id) }}"
              onsubmit="return confirm('Remove from favorites?');">
            @csrf
            @method('DELETE')
            <button class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                Remove
            </button>
        </form>
    </div>
</div>
@empty
<div class="col-span-2 bg-white p-8 rounded-xl shadow text-center">
    <p class="text-gray-500 text-lg mb-4">No favorite recipes yet.</p>
    <a href="{{ route('recipes.index') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
        Browse Recipes
    </a>
</div>
@endforelse

</div>

</main>
</body>
</html>
