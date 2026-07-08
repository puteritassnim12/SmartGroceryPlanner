<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AI Recipe Results</title>
<script src="https://cdn.tailwindcss.com"></script>
@include('layouts.theme')
</head>
<body class="bg-gray-100 min-h-screen flex">

<!-- SIDEBAR -->
@include('layouts.sidebar')

<!-- MAIN CONTENT -->
<main class="flex-1 px-10 py-8">
<div id="saveNotice" class="hidden fixed top-6 right-6 z-50 max-w-sm rounded-xl px-4 py-3 text-sm font-semibold shadow-lg"></div>

<h1 class="text-3xl font-bold mb-6">AI Recipe Results</h1>

@if(session('error'))
<div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
    {{ session('error') }}
</div>
@endif

@if(session('success'))
<div class="mb-4 bg-[#f7f8ed] border border-[#d7de9b] text-[#556b2f] px-4 py-3 rounded-lg">
    {{ session('success') }}
</div>
@endif

@foreach($recipes as $recipe)
<div class="bg-white shadow rounded-xl p-6 mb-6 max-w-3xl">
    <h2 class="text-2xl font-bold text-[#556b2f]">{{ $recipe['name'] }}</h2>

    @if(!empty($recipe['description']))
    <p class="text-gray-600 mt-2">{{ $recipe['description'] }}</p>
    @endif

    <h3 class="mt-4 font-semibold">Ingredients</h3>
    <div class="mt-2 flex flex-wrap gap-2">
        @foreach($recipe['ingredients'] as $i)
            <span class="rounded-full border border-[#d7de9b] bg-[#f7f8ed] px-3 py-1 text-sm text-[#556b2f]">
                {{ $i }}
            </span>
        @endforeach
    </div>

    <h3 class="mt-4 font-semibold">Steps</h3>
    <div class="mt-2 space-y-3">
        @foreach($recipe['steps'] as $s)
            <div class="flex gap-3 rounded-xl border border-gray-200 bg-gray-50 p-4">
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#708238] text-sm font-bold text-white">
                    {{ $loop->iteration }}
                </div>
                <p class="text-sm leading-relaxed text-gray-700">{{ $s }}</p>
            </div>
        @endforeach
    </div>

    <form method="POST" action="{{ route('recipes.storeFromRecommendation') }}" class="save-recipe-form mt-4">
        @csrf
        @php
            $savedIngredients = implode(', ', $recipe['ingredients'] ?? []);
            $savedInstructions = implode("\n", $recipe['steps'] ?? []);

            if (!empty($recipe['description'])) {
                $savedInstructions = $recipe['description'] . "\n\n" . $savedInstructions;
            }
        @endphp
        <input type="hidden" name="recipe_name" value="{{ $recipe['name'] }}">
        <input type="hidden" name="ingredients" value="{{ $savedIngredients }}">
        <input type="hidden" name="instructions" value="{{ $savedInstructions }}">
        <button type="submit"
            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg font-medium transition-colors">
            Save to Recipe
        </button>
    </form>
</div>
@endforeach

<a href="{{ route('recipes.select-ingredients') }}"
   class="inline-block bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-medium transition-colors">
    Back to Select Ingredients
</a>
</main>
<script>
function showSaveNotice(message, success = true) {
    const notice = document.getElementById('saveNotice');
    notice.textContent = message;
    notice.className = success
        ? 'fixed top-6 right-6 z-50 max-w-sm rounded-xl bg-[#f7f8ed] border border-[#d7de9b] text-[#556b2f] px-4 py-3 text-sm font-semibold shadow-lg'
        : 'fixed top-6 right-6 z-50 max-w-sm rounded-xl bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm font-semibold shadow-lg';

    setTimeout(() => {
        notice.classList.add('hidden');
    }, 3500);
}

document.querySelectorAll('.save-recipe-form').forEach(form => {
    form.addEventListener('submit', async event => {
        event.preventDefault();

        const button = form.querySelector('button[type="submit"]');
        const originalText = button.textContent;
        button.disabled = true;
        button.textContent = 'Saving...';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: new FormData(form),
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                button.disabled = false;
                button.textContent = originalText;
                showSaveNotice(data.message || 'Failed to save recipe.', false);
                return;
            }

            button.textContent = 'Saved';
            button.classList.remove('bg-blue-600', 'hover:bg-blue-700');
            button.classList.add('bg-[#708238]');
            showSaveNotice(data.message || 'Recipe saved successfully.');
        } catch (error) {
            button.disabled = false;
            button.textContent = originalText;
            showSaveNotice('Failed to save recipe. Please try again.', false);
        }
    });
});
</script>
</body>
</html>
