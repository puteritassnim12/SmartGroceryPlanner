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

    <h1 class="text-2xl font-bold mb-2">
        User Inventory Activity
    </h1>

    <p class="text-gray-500 mb-6">
        Select a user to review their inventory activity and item expiry status.
    </p>

    <div class="bg-white rounded-2xl p-6 shadow max-w-xl">

        <form method="GET"
              onsubmit="event.preventDefault();
              window.location.href='{{ url('admin/ingredients') }}/'+document.getElementById('user_id').value">

            <label class="block mb-2 text-sm font-semibold text-gray-600">
                Select User
            </label>

            <select id="user_id"
                    class="w-full border rounded-lg p-2 mb-4"
                    required>
                <option value="">-- Choose User --</option>

                @foreach($users as $user)
                    <option value="{{ $user->id }}">
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                @endforeach
            </select>

            <button class="bg-black text-white px-5 py-2 rounded-lg">
                View Inventory
            </button>

        </form>

    </div>

</main>
</div>
</body>
</html>

