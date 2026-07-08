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

<h1 class="text-2xl font-bold mb-6">User Details</h1>

<div class="bg-white rounded-3xl shadow-md p-8 max-w-xl">

<p class="mb-2"><b>Name:</b> {{ $user->name }}</p>
<p class="mb-2"><b>Email:</b> {{ $user->email }}</p>
<p class="mb-2"><b>Role:</b> {{ ucfirst($user->role) }}</p>
<p class="mb-6"><b>Registered:</b> {{ $user->created_at->format('d M Y') }}</p>

<hr class="my-6">

<h2 class="font-semibold mb-4">Edit User</h2>

<form method="POST" action="{{ route('admin.users.update', $user) }}">
@csrf
@method('PUT')

<div class="mb-4">
    <label>Name</label>
    <input type="text" name="name" value="{{ $user->name }}"
           class="w-full border rounded-lg px-4 py-2">
</div>

<div class="mb-4">
    <label>Email</label>
    <input type="email" name="email" value="{{ $user->email }}"
           class="w-full border rounded-lg px-4 py-2">
</div>

<button class="px-6 py-2 bg-[#8a9a3a] text-white rounded-lg">
    Update User
</button>

</form>

</div>
</main>
</div>
</body>
</html>

