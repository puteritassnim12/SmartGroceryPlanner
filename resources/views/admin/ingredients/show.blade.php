@php
    use Carbon\Carbon;
@endphp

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
        Inventory for {{ $user->name }}
    </h1>

    <p class="text-gray-500 mb-6">
        Email: {{ $user->email }}
    </p>

    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6 max-w-5xl">
        <div class="bg-white rounded-2xl shadow p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Total Items</p>
            <p class="mt-2 text-2xl font-bold text-gray-800">{{ $totalIngredients }}</p>
        </div>

        <div class="bg-white rounded-2xl shadow p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Expired</p>
            <p class="mt-2 text-2xl font-bold text-red-600">{{ $expiredCount }}</p>
        </div>

        <div class="bg-white rounded-2xl shadow p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Expiring Soon</p>
            <p class="mt-2 text-2xl font-bold text-yellow-600">{{ $expiringSoonCount }}</p>
        </div>

        <div class="bg-white rounded-2xl shadow p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Fresh / No Date</p>
            <p class="mt-2 text-2xl font-bold text-[#708238]">{{ $freshCount }}</p>
        </div>

        <div class="bg-white rounded-2xl shadow p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Last Activity</p>
            <p class="mt-2 text-sm font-semibold text-gray-800">
                {{ $lastUpdated ? $lastUpdated->format('d M Y, h:i A') : '-' }}
            </p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow p-6 max-w-5xl">

        <table class="w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="py-3 px-4 text-left">No</th>
                    <th class="py-3 px-4 text-left">Ingredient Name</th>
                    <th class="py-3 px-4 text-center">Expiry Date</th>
                    <th class="py-3 px-4 text-center">Status</th>
                    <th class="py-3 px-4 text-center">Last Updated</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @forelse($ingredients as $i => $item)
                    @php
                        $isExpired = $item->expiry_date
                            && Carbon::parse($item->expiry_date)->lt(Carbon::today());
                        $isExpiringSoon = $item->expiry_date
                            && Carbon::parse($item->expiry_date)->betweenIncluded(Carbon::today(), Carbon::today()->addDays(3));
                    @endphp

                    <tr class="{{ $isExpired ? 'bg-red-100 text-red-700' : '' }}">
                        <td class="py-3 px-4">
                            {{ $i + 1 }}
                        </td>

                        <td class="py-3 px-4 font-medium">
                            {{ $item->ingredient_name }}
                        </td>

                        <td class="py-3 px-4 text-center">
                            @if($item->expiry_date)
                                {{ $item->expiry_date }}
                            @else
                                -
                            @endif
                        </td>

                        <td class="py-3 px-4 text-center">
                            @if($isExpired)
                                <span class="px-2 py-1 text-xs font-bold bg-red-600 text-white rounded-full">
                                    Expired
                                </span>
                            @elseif($isExpiringSoon)
                                <span class="px-2 py-1 text-xs font-bold bg-yellow-100 text-yellow-700 rounded-full">
                                    Expiring Soon
                                </span>
                            @else
                                <span class="px-2 py-1 text-xs font-bold bg-[#eef1d0] text-[#556b2f] rounded-full">
                                    Active
                                </span>
                            @endif
                        </td>

                        <td class="py-3 px-4 text-center text-gray-500">
                            {{ $item->updated_at ? $item->updated_at->format('d M Y, h:i A') : '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-6 text-center text-gray-400">
                            No ingredients found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-6">
            <a href="{{ route('admin.ingredients.index') }}"
               class="text-sm text-blue-600 hover:underline">
                &larr; Back
            </a>
        </div>

    </div>

</main>
</div>
</body>
</html>


