<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $recipe->recipe_name }} - Smart Grocery</title>
<script src="https://cdn.tailwindcss.com"></script>
@include('layouts.theme')
</head>
<body class="bg-gray-100 min-h-screen flex">

<!-- SIDEBAR -->
@include('layouts.sidebar')

<!-- MAIN CONTENT -->
<main class="flex-1 px-10 py-8">
    @php
        $instructionSteps = preg_split('/\r\n|\r|\n|(?<=\.)\s+(?=(?:Step\s*)?\d+[\.\)]\s*|[A-Z])/', trim($recipe->instructions ?? ''));
        $instructionSteps = array_values(array_filter(array_map('trim', $instructionSteps)));
    @endphp

    @if(session('success'))
    <div class="mb-4 bg-[#f7f8ed] border border-[#d7de9b] text-[#556b2f] px-4 py-3 rounded-lg max-w-3xl">
        {{ session('success') }}
    </div>
    @endif

    <div class="flex items-start justify-between max-w-3xl mb-4">
        <h1 class="text-3xl font-bold">
            {{ $recipe->recipe_name }}
        </h1>

        <form method="POST" action="{{ route('recipes.toggleFavorite', $recipe->id) }}">
            @csrf
            <button type="submit"
                class="{{ $recipe->savedByUser ? 'bg-red-500 hover:bg-red-600' : 'bg-blue-600 hover:bg-blue-700' }} text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                {{ $recipe->savedByUser ? 'Remove from Favorites' : 'Add to Favorites' }}
            </button>
        </form>
    </div>

    <div class="bg-white p-6 rounded-xl shadow max-w-3xl">

        <!-- Ingredients -->
        @if($recipe->ingredients)
        <h2 class="text-xl font-semibold mb-3">Ingredients</h2>
        <div class="flex flex-wrap gap-2 mb-6">
            @foreach(array_filter(array_map('trim', explode(',', $recipe->ingredients))) as $ing)
                <span class="bg-yellow-50 border border-yellow-200 text-yellow-800 text-sm px-3 py-1 rounded-full">
                    {{ $ing }}
                </span>
            @endforeach
        </div>
        @endif

        <!-- Instructions -->
        <h2 class="text-xl font-semibold mb-3">Instructions</h2>
        <div class="space-y-3 mb-6">
            @foreach($instructionSteps as $step)
                <div class="flex gap-3 rounded-xl border border-gray-200 bg-gray-50 p-4">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#708238] text-sm font-bold text-white">
                        {{ $loop->iteration }}
                    </div>
                    <p class="text-sm leading-relaxed text-gray-700">
                        {{ preg_replace('/^(?:Step\s*)?\d+[\.\)]\s*/i', '', $step) }}
                    </p>
                </div>
            @endforeach
        </div>

        <!-- Actions -->
        <div class="flex gap-3 flex-wrap pt-4 border-t">
            <form method="POST" action="{{ route('recipes.shopping', $recipe->id) }}">
                @csrf
                <button class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2 rounded-lg font-medium transition-colors">
                    Generate Shopping List
                </button>
            </form>

            @if(request('from') === 'favorites')
                <a href="{{ route('recipes.favorites') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                    Back to Favorites
                </a>
            @else
                <a href="{{ route('recipes.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                    Back to Recipes
                </a>
            @endif
        </div>

    </div>

</main>

</body>
</html>
