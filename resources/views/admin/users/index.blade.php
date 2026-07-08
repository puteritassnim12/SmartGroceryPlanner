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

{{-- HEADER --}}
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Manage Users</h1>
        <p class="text-gray-500">List of registered users</p>
    </div>

    {{-- ADD USER BUTTON --}}
    <button
        onclick="document.getElementById('addUserModal').classList.remove('hidden')"
        class="px-5 py-2 bg-[#8a9a3a] text-white rounded-xl hover:bg-[#708238] transition">
        + Add User
    </button>
</div>

@if(session('success'))
<div class="mb-4 px-4 py-3 bg-[#eef1d0] text-[#556b2f] rounded-xl">
    {{ session('success') }}
</div>
@endif

{{-- TABLE --}}
<div class="bg-white rounded-3xl shadow-md p-8">
<div class="overflow-hidden rounded-2xl border border-gray-200">
<table class="w-full text-sm">

<thead class="bg-gray-100">
<tr>
    <th class="px-6 py-4 text-center w-16">No</th>
    <th class="px-6 py-4 text-left">Name</th>
    <th class="px-6 py-4 text-center w-48">Action</th>
</tr>
</thead>

<tbody class="divide-y">

@foreach($users as $index => $user)
<tr class="hover:bg-gray-50">

<td class="px-6 py-4 text-center">{{ $index+1 }}</td>

<td class="px-6 py-4 font-medium">{{ $user->name }}</td>

<td class="px-6 py-4 text-center space-x-2">

<button
onclick="document.getElementById('modal-{{ $user->id }}').classList.remove('hidden')"
class="px-4 py-1.5 bg-blue-500 text-white rounded-lg text-xs">
Show
</button>

<form action="{{ route('admin.users.destroy',$user) }}" method="POST" class="inline">
@csrf @method('DELETE')
<button onclick="return confirm('Delete user?')"
class="px-4 py-1.5 bg-red-500 text-white rounded-lg text-xs">
Delete
</button>
</form>

{{-- SHOW / EDIT MODAL --}}
<div id="modal-{{ $user->id }}" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50">
<div class="bg-white rounded-2xl p-6 w-full max-w-md">

<h2 class="font-bold text-lg mb-4">User Details</h2>

<form method="POST" action="{{ route('admin.users.update',$user) }}">
@csrf @method('PUT')

<div class="mb-4 text-left">
<label class="block text-sm text-gray-600">Name</label>
<input type="text" name="name" value="{{ $user->name }}"
class="w-full px-4 py-2 border rounded-xl">
</div>

<div class="mb-6 text-left">
<label class="block text-sm text-gray-600">Email</label>
<input type="email" name="email" value="{{ $user->email }}"
class="w-full px-4 py-2 border rounded-xl">
</div>

<div class="flex justify-end gap-2">
<button type="button"
onclick="document.getElementById('modal-{{ $user->id }}').classList.add('hidden')"
class="px-4 py-2 bg-gray-200 rounded-xl">
Cancel
</button>
<button class="px-4 py-2 bg-[#8a9a3a] text-white rounded-xl">
Update
</button>
</div>

</form>
</div>
</div>

</td>
</tr>
@endforeach

</tbody>
</table>
</div>
</div>

{{-- ADD USER MODAL --}}
<div id="addUserModal" class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50">
<div class="bg-white rounded-2xl p-6 w-full max-w-md">

<h2 class="font-bold text-lg mb-4">Add New User</h2>

<form method="POST" action="{{ route('admin.users.store') }}">
@csrf

<div class="mb-4 text-left">
<label class="block text-sm">Name</label>
<input type="text" name="name" class="w-full px-4 py-2 border rounded-xl" required>
</div>

<div class="mb-4 text-left">
<label class="block text-sm">Email</label>
<input type="email" name="email" class="w-full px-4 py-2 border rounded-xl" required>
</div>

<div class="mb-6 text-left">
<label class="block text-sm">Password</label>
<input type="password" name="password" class="w-full px-4 py-2 border rounded-xl" required>
</div>

<div class="flex justify-end gap-2">
<button type="button"
onclick="document.getElementById('addUserModal').classList.add('hidden')"
class="px-4 py-2 bg-gray-200 rounded-xl">
Cancel
</button>
<button class="px-4 py-2 bg-[#8a9a3a] text-white rounded-xl">
Create User
</button>
</div>

</form>
</div>
</div>

</main>
</div>
</body>
</html>

