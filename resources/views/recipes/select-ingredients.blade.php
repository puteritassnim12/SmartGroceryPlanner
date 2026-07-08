<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Select Ingredients - Smart Grocery</title>
<script src="https://cdn.tailwindcss.com"></script>
@include('layouts.theme')
</head>
<body class="bg-gray-50 min-h-screen flex">

<!-- SIDEBAR -->
@include('layouts.sidebar')

<!-- MAIN CONTENT -->
<main class="flex-1 px-8 py-10">

    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-3xl font-bold">Select Ingredients</h1>

        <a href="{{ route('recipes.index') }}"
           class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-2 rounded-lg font-medium transition">
            Back to Recipe
        </a>
    </div>

    <div class="grid md:grid-cols-3 gap-6">

        <!-- LEFT: INVENTORY -->
        <div class="md:col-span-2 bg-white p-6 rounded-xl shadow">
            <h2 class="font-bold mb-4">Your Inventory</h2>
            @if(isset($userIngredients) && count($userIngredients) > 0)
                <div class="space-y-5">
                    @foreach($ingredientsByCategory as $category => $ingredients)
                        <div>
                            <h3 class="text-sm font-bold text-gray-700 mb-3">{{ $category }}</h3>
                            <div class="flex flex-wrap gap-2">
                                @foreach($ingredients as $ingredient)
                                    <button type="button"
                                        class="ingredient-btn px-4 py-2 bg-[#eef1d0] rounded-full"
                                        data-ingredient="{{ $ingredient->ingredient_name }}">
                                        {{ ucfirst($ingredient->ingredient_name) }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-600">No available ingredients found.</p>
            @endif
        </div>

        <!-- RIGHT: SELECTED INGREDIENTS -->
        <div class="bg-white p-6 rounded-xl shadow">
            <h2 class="font-bold mb-4">Selected Ingredients</h2>

            <form method="POST" action="{{ route('recipes.ai') }}">
                @csrf
                <div id="ingredients-hidden-inputs"></div>

                <div id="selected-list" class="space-y-2 mb-4 text-sm text-gray-700">
                    No ingredients selected (please select atleast 2)
                </div>

                <button id="submitBtn"
                    disabled
                    class="w-full bg-[#708238] text-white py-3 rounded-lg hover:bg-[#556b2f] transition">
                    Get AI Recipe
                </button>
            </form>
        </div>

    </div>
</main>

<script>
    let selectedIngredients = new Set();

    function updateHiddenInputs() {
        const container = document.getElementById('ingredients-hidden-inputs');
        container.innerHTML = '';

        selectedIngredients.forEach(ing => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'ingredients[]';
            input.value = ing;
            container.appendChild(input);
        });
    }

    function updateUI() {
        const list = document.getElementById('selected-list');
        const btn = document.getElementById('submitBtn');

        if (selectedIngredients.size === 0) {
            list.innerHTML = 'No ingredients selected (please select atleast 2)';
            btn.disabled = true;
            return;
        }

        btn.disabled = selectedIngredients.size < 2;
        list.innerHTML = '';

        selectedIngredients.forEach(ing => {
            const div = document.createElement('div');
            div.className = 'flex justify-between bg-[#f7f8ed] p-2 rounded';
            div.innerHTML = `${ing} <button type="button" class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded" onclick="removeIngredient('${ing}')">✕</button>`;
            list.appendChild(div);
        });

        updateHiddenInputs();
    }

    function removeIngredient(ing) {
        selectedIngredients.delete(ing);
        updateUI();
    }

    document.querySelectorAll('.ingredient-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            selectedIngredients.add(btn.dataset.ingredient);
            updateUI();
        });
    });
</script>

</body>
</html>
