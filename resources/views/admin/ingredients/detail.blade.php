<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin | Smart Grocery</title>
<script src="https://cdn.tailwindcss.com"></script>
@include('layouts.admin-theme')
</head>
<body><div class="flex min-h-screen bg-gray-100">

@include('layouts.admin-sidebar')

<main class="flex-1 px-12 py-10">

    <h1 class="text-2xl font-bold mb-6">
        Ingredient Detail
    </h1>

    <div class="bg-white rounded-2xl shadow p-6 max-w-2xl">

        <p><strong>Name:</strong> {{ $ingredient->ingredient_name }}</p>
        <p><strong>Expiry Date:</strong> {{ $ingredient->expiry_date ?? '-' }}</p>
        <p><strong>Created At:</strong> {{ $ingredient->created_at->format('d M Y H:i') }}</p>
        <p><strong>Updated At:</strong> {{ $ingredient->updated_at->format('d M Y H:i') }}</p>

        <div class="mt-6">
            <a href="{{ url()->previous() }}" class="text-sm text-blue-600 hover:underline">
                &larr; Back
            </a>
        </div>

    </div>

</main>
</div>
</body>
</html>


