<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Recipe Recommendations - Smart Grocery</title>

<script src="https://cdn.tailwindcss.com"></script>

<style>
.ingredient-btn{transition:all 0.2s ease}
.ingredient-btn:hover{transform:translateY(-2px);box-shadow:0 4px 12px rgba(0,0,0,0.1)}
.recipe-panel{transition:all 0.2s ease}
.recipe-panel:hover{transform:translateY(-2px)}
.ingredient-modal-backdrop{padding:1.25rem;background:rgba(255,250,240,.16);backdrop-filter:blur(4px)}
.ingredient-modal-panel{width:min(100%,640px);max-height:min(78vh,650px);display:flex;flex-direction:column;overflow:hidden;border:1px solid rgba(255,255,255,.86);background:linear-gradient(145deg,rgba(255,255,255,.78),rgba(255,250,240,.66));box-shadow:0 20px 54px rgba(36,50,56,.18);backdrop-filter:blur(18px)}
.ingredient-modal-panel form{display:flex;flex-direction:column;min-height:0;max-height:inherit}
.ingredient-modal-header{padding:1.15rem 1.25rem .9rem;border-bottom:1px solid rgba(36,50,56,.08);background:rgba(255,255,255,.42)}
.ingredient-modal-header h3{font-size:1.35rem;line-height:1.2}
.ingredient-modal-header p:last-child{font-size:.88rem;line-height:1.45}
.ingredient-modal-scroll{padding:1rem 1.25rem;overflow-y:auto;min-height:0}
.ingredient-modal-scroll::-webkit-scrollbar{width:10px}
.ingredient-modal-scroll::-webkit-scrollbar-track{background:rgba(36,50,56,.06);border-radius:999px}
.ingredient-modal-scroll::-webkit-scrollbar-thumb{background:linear-gradient(180deg,#F5788B,#FFAE56);border-radius:999px}
.ingredient-modal-footer{padding:.85rem 1.25rem;border-top:1px solid rgba(36,50,56,.08);background:rgba(255,255,255,.46);display:flex;align-items:center;justify-content:space-between;gap:1rem}
.ingredient-category{border:1px solid rgba(255,255,255,.72);background:rgba(255,255,255,.56);border-radius:1rem;padding:.8rem;box-shadow:0 10px 26px rgba(36,50,56,.055)}
.ingredient-category-title{display:flex;align-items:center;justify-content:space-between;gap:.75rem;margin-bottom:.65rem;color:#243238}
.ingredient-category-title span{font-size:.68rem;font-weight:800;color:#F5788B;background:rgba(255,241,244,.82);border-radius:999px;padding:.2rem .5rem;white-space:nowrap}
.ingredient-chip{border:1px solid rgba(36,50,56,.08);box-shadow:0 6px 14px rgba(36,50,56,.045)}
.ingredient-chip.bg-\[\#8a9a3a\]{border-color:#8a9a3a;box-shadow:0 12px 24px rgba(112,130,56,.18)}
.ingredient-modal-close{background:rgba(255,255,255,.72);border:1px solid rgba(255,255,255,.86);box-shadow:0 10px 22px rgba(36,50,56,.08)}
@media(max-width:640px){.ingredient-modal-backdrop{align-items:flex-end;padding:.75rem}.ingredient-modal-panel{max-height:82vh;border-radius:1.5rem}.ingredient-modal-header,.ingredient-modal-scroll,.ingredient-modal-footer{padding-left:1rem;padding-right:1rem}.ingredient-modal-footer{flex-direction:column;align-items:stretch}.ingredient-modal-footer button{width:100%}}
</style>
@include('layouts.theme')
</head>
<body class="bg-gray-100 min-h-screen flex">

@include('layouts.sidebar')

<main class="flex-1 px-14 py-10">
    <div id="saveNotice" class="hidden fixed top-6 right-6 z-50 max-w-sm rounded-xl px-4 py-3 text-sm font-semibold shadow-lg"></div>

    <div class="mb-8 page-hero">
        <div class="flex items-center gap-3 mb-4">
            <a href="{{ route('ingredients.index') }}" class="text-gray-500 hover:text-gray-700">
                &larr; Back to Inventory
            </a>
        </div>
        <h1 class="text-3xl font-bold text-gray-800">Recipe Recommendations</h1>
        <p class="text-gray-600 mt-2">
            Select ingredients and see recipes with instructions.
        </p>
    </div>

    <div class="bg-white rounded-2xl shadow p-8 text-center mb-8 recipe-panel">
        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-[#f7f8ed] text-[#556b2f] text-xl font-black">
            AI
        </div>
        <h3 class="text-2xl font-bold text-gray-800 mb-3">Find Recipes That Match Your Ingredients</h3>
        <p class="text-gray-600 mb-6 max-w-md mx-auto">
            Select at least 2 ingredients from your inventory.
        </p>

        <button onclick="openIngredientModal()"
            class="px-8 py-4 bg-gradient-to-r from-[#8a9a3a] to-[#708238] text-white rounded-full font-bold hover:opacity-90 transition-all duration-200 shadow-lg">
            Find Recipes
        </button>
    </div>

    @if(isset($recommendedRecipes) && count($recommendedRecipes) > 0)
        <div id="recommendationSection" class="space-y-6">
            <h2 class="text-2xl font-bold text-gray-800">List of Recommended Recipes</h2>
            <div id="recipeContainer" class="space-y-6">
                @foreach($recommendedRecipes as $key => $item)
                    <div class="bg-white rounded-2xl shadow p-6 border border-[#eef1d0] recipe-panel">
                        <div class="flex justify-between items-center gap-4 mb-4">
                            <div>
                                <h3 class="text-xl font-bold text-gray-800">{{ $item['recipe_name'] ?? 'Unknown Recipe' }}</h3>
                                @if(isset($item['match_percentage']))
                                    <span class="text-sm text-[#708238] font-bold">{{ $item['match_percentage'] }}% Match (AI Estimate)</span>
                                @endif
                            </div>
                            <div class="flex gap-2 flex-wrap">
                                <form action="{{ route('recipes.storeFromRecommendation') }}" method="POST" class="save-recipe-form">
                                    @csrf
                                    <input type="hidden" name="recipe_name" value="{{ $item['recipe_name'] }}">
                                    @php
                                        $ingredients = isset($item['ingredients']) && is_array($item['ingredients']) ? implode(', ', $item['ingredients']) : ($item['ingredients'] ?? '');
                                        $instr = is_array($item['instructions']) ? implode("\n", $item['instructions']) : $item['instructions'];
                                    @endphp
                                    <input type="hidden" name="ingredients" value="{{ $ingredients }}">
                                    <input type="hidden" name="instructions" value="{{ $instr }}">

                                    <button type="submit"
                                            class="px-3 py-1 bg-[#eef1d0] text-[#556b2f] rounded-full text-sm hover:bg-[#d7de9b] border border-[#d7de9b] font-bold">
                                        Save Recipe
                                    </button>
                                </form>

                                <button onclick="toggleInstructions({{ $key }})"
                                        class="px-3 py-1 bg-blue-600 text-white rounded-full text-sm hover:bg-blue-700">
                                    Show Details
                                </button>
                            </div>
                        </div>

                        <div class="mb-4">
                            @if(isset($item['ingredients']) && is_array($item['ingredients']))
                                <p class="text-sm text-gray-600 mb-1">
                                    <strong>Ingredients:</strong> {{ implode(', ', $item['ingredients']) }}
                                </p>
                            @endif
                            @if(isset($item['missing_ingredients']) && count($item['missing_ingredients']) > 0)
                                <p class="text-sm text-red-500"><strong>Missing:</strong> {{ implode(', ', $item['missing_ingredients']) }}</p>
                            @endif
                        </div>

                        <div id="instructions-{{ $key }}" class="hidden mt-4 bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-medium text-gray-700 mb-2">Instructions:</h4>
                            <div class="text-gray-600 space-y-2 whitespace-pre-line">
                                {{ $instr }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @elseif(request()->routeIs('recipes.get-recommendations'))
        <div class="text-center py-10 bg-white rounded-2xl shadow">
            <div class="text-sm uppercase tracking-wide text-gray-500 mb-3">No result</div>
            <h3 class="font-bold text-gray-800">No matching recipes found</h3>
            <p class="text-gray-600">Try selecting different ingredients or checking your connection.</p>
        </div>
    @endif

    <div class="fixed inset-0 ingredient-modal-backdrop items-center justify-center z-50 hidden" id="ingredientModal">
        <div class="ingredient-modal-panel rounded-2xl shadow-xl">
            <form action="{{ route('recipes.get-recommendations') }}" method="POST" id="recommendationForm">
                @csrf
                <div class="ingredient-modal-header">
                    <div class="flex justify-between items-start gap-4">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wide text-[#F5788B] mb-2">Recipe Ingredients</p>
                            <h3 class="text-2xl font-bold text-gray-800">Select Ingredients</h3>
                            <p class="text-gray-600 mt-2">Choose at least 2 ingredients from your inventory.</p>
                        </div>
                        <button type="button" onclick="closeIngredientModal()" class="ingredient-modal-close flex h-9 w-9 items-center justify-center rounded-full text-xl text-gray-500 hover:bg-[#fff1f4] hover:text-[#F5788B]">&times;</button>
                    </div>
                </div>

                @if(isset($userIngredients) && count($userIngredients) > 0)
                    <div class="ingredient-modal-scroll space-y-4">
                        <div id="hiddenInputsContainer"></div>

                        @foreach($ingredientsByCategory as $category => $ingredients)
                            <div class="ingredient-category">
                                <h4 class="ingredient-category-title text-sm font-bold">
                                    {{ $category }}
                                    <span>{{ count($ingredients) }} items</span>
                                </h4>
                                <div class="flex flex-wrap gap-3">
                                    @foreach($ingredients as $ingredient)
                                        <button type="button"
                                                class="ingredient-btn ingredient-chip px-3.5 py-2 bg-white text-gray-800 rounded-full hover:bg-[#fff7e8] transition-all duration-200 text-sm font-semibold"
                                                data-name="{{ $ingredient->ingredient_name }}">
                                            {{ ucwords($ingredient->ingredient_name) }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="ingredient-modal-footer">
                        <p class="text-sm text-gray-600">
                            Selected: <span id="selectedCount" class="font-bold text-[#708238]">0</span> ingredients
                            <span id="minWarning" class="text-red-600 hidden"> (minimum 2 required)</span>
                        </p>

                        <button type="submit" id="findRecipesBtn"
                                class="px-5 py-2.5 bg-gradient-to-r from-[#8a9a3a] to-[#708238] text-white rounded-full font-bold hover:opacity-90 disabled:opacity-50 disabled:cursor-not-allowed"
                                disabled>
                            Find Recipes
                        </button>
                    </div>
                @else
                    <div class="ingredient-modal-scroll text-center py-8">
                        <div class="text-sm uppercase tracking-wide text-gray-500 mb-4">Empty inventory</div>
                        <h4 class="text-xl font-bold text-gray-800 mb-3">No Ingredients Found</h4>
                        <p class="text-gray-600 mb-6">Add ingredients to your inventory first!</p>
                        <a href="{{ route('ingredients.index') }}"
                           class="px-6 py-3 bg-blue-600 text-white rounded-full font-medium hover:bg-blue-700">
                           Add Ingredients
                        </a>
                    </div>
                @endif
            </form>
        </div>
    </div>
</main>

<script>
function openIngredientModal() {
    const modal = document.getElementById('ingredientModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeIngredientModal() {
    const modal = document.getElementById('ingredientModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

document.addEventListener('DOMContentLoaded', function() {
    const buttons = document.querySelectorAll('.ingredient-btn');
    const selectedCount = document.getElementById('selectedCount');
    const minWarning = document.getElementById('minWarning');
    const findBtn = document.getElementById('findRecipesBtn');
    const hiddenContainer = document.getElementById('hiddenInputsContainer');
    const selectedIngredients = new Set();
    const form = document.getElementById('recommendationForm');

    function updateUI() {
        selectedCount.textContent = selectedIngredients.size;
        hiddenContainer.innerHTML = '';
        selectedIngredients.forEach(ing => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'selected_ingredients[]';
            input.value = ing;
            hiddenContainer.appendChild(input);
        });

        if (selectedIngredients.size >= 2) {
            findBtn.disabled = false;
            minWarning.classList.add('hidden');
        } else {
            findBtn.disabled = true;
            if (selectedIngredients.size > 0) minWarning.classList.remove('hidden');
            else minWarning.classList.add('hidden');
        }
    }

    buttons.forEach(btn => {
        btn.addEventListener('click', () => {
            const ing = btn.dataset.name;
            if (selectedIngredients.has(ing)) {
                selectedIngredients.delete(ing);
                btn.classList.remove('bg-[#8a9a3a]', 'text-white');
                btn.classList.add('bg-white', 'text-gray-800');
            } else {
                selectedIngredients.add(ing);
                btn.classList.remove('bg-white', 'text-gray-800');
                btn.classList.add('bg-[#8a9a3a]', 'text-white');
            }
            updateUI();
        });
    });

    form.addEventListener('submit', function() {
        findBtn.disabled = true;
        findBtn.textContent = 'Searching...';
    });

    updateUI();
});

function toggleInstructions(id) {
    const el = document.getElementById('instructions-' + id);
    el.classList.toggle('hidden');
}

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
            button.classList.remove('bg-[#eef1d0]', 'text-[#556b2f]', 'hover:bg-[#d7de9b]');
            button.classList.add('bg-[#708238]', 'text-white');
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
