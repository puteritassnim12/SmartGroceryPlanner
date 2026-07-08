<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Shopping List | Smart Grocery Planner</title>

<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

<style>
/* ==== BASIC TAILWIND-LIKE INLINE ==== */
*{box-sizing:border-box}
body{margin:0;font-family:Figtree,sans-serif;background:#f3f4f6}
.flex{display:flex}
.min-h-screen{min-height:100vh}
.bg-gray-100{background:#f3f4f6}
.bg-white{background:#fff}
.rounded-xl{border-radius:1rem}
.shadow{box-shadow:0 10px 15px -3px rgba(0,0,0,.1)}
.shadow-lg{box-shadow:0 20px 25px -5px rgba(0,0,0,.1)}
.transition{transition:.2s}
.flex-1{flex:1}
.p-6{padding:1.5rem}
.p-8{padding:2rem}
.px-10{padding-left:2.5rem;padding-right:2.5rem}
.py-8{padding-top:2rem;padding-bottom:2rem}
.mb-2{margin-bottom:.5rem}
.mb-4{margin-bottom:1rem}
.mb-6{margin-bottom:1.5rem}
.text-3xl{font-size:1.875rem}
.text-xl{font-size:1.25rem}
.font-bold{font-weight:700}
.font-semibold{font-weight:600}
.text-gray-600{color:#4b5563}
.text-gray-500{color:#6b7280}
.text-gray-400{color:#9ca3af}
.text-[#708238]{color:#7a8f2a}
.bg-[#f7f8ed]{background:#f7f8ed}
.grid{display:grid}
.gap-6{gap:1.5rem}
@media(min-width:768px){.md-cols-2{grid-template-columns:repeat(2,1fr)}}
@media(min-width:1024px){.lg-cols-3{grid-template-columns:repeat(3,1fr)}}
.btn-yellow{background:#eab308;color:#fff;padding:.6rem 1rem;border-radius:.75rem;border:none;width:100%;font-weight:500}
.btn-yellow:hover{background:#ca8a04}
.btn-blue{background:#2563eb;color:#fff;padding:.6rem 1.2rem;border-radius:.75rem;text-decoration:none}
.btn-blue:hover{background:#1d4ed8}
</style>
@include('layouts.theme')
</head>

<body>

<div class="flex min-h-screen bg-gray-100">

    {{-- SIDEBAR --}}
    @include('layouts.sidebar')

    {{-- CONTENT --}}
    <main class="flex-1 px-10 py-8">

        <h1 class="text-3xl font-bold mb-2">Shopping List</h1>
        <p class="text-gray-600 mb-6">
            Select a recipe to generate a shopping list based on your inventory.
        </p>

        @if(session('success'))
        <div class="mb-4 bg-[#f7f8ed] text-[#708238] p-4 rounded-xl">
            {{ session('success') }}
        </div>
        @endif

        @if($recipes->isEmpty())
        <div class="bg-white p-8 rounded-xl shadow text-center">
            <p class="text-gray-500 text-xl mb-4">No recipes available yet.</p>
            <a href="{{ route('recipes.index') }}" class="btn-blue">
                Go to Recipes
            </a>
        </div>
        @else

        <div class="grid md-cols-2 lg-cols-3 gap-6">
            @foreach($recipes as $recipe)
            <div class="bg-white p-6 rounded-xl shadow transition hover:shadow-lg">

                <h3 class="text-xl font-semibold mb-2">
                    {{ $recipe->recipe_name }}
                </h3>

                @if($recipe->ingredients)
                <p class="text-gray-500 mb-4">
                    {{ Str::limit($recipe->ingredients, 80) }}
                </p>
                @else
                <p class="text-gray-400 mb-4"><i>No ingredients listed</i></p>
                @endif

                <form method="POST" action="{{ route('recipes.shopping', $recipe->id) }}">
                    @csrf
                    <button class="btn-yellow">
                        Generate Shopping List
                    </button>
                </form>

            </div>
            @endforeach
        </div>

        @endif

    </main>
</div>

</body>
</html>
