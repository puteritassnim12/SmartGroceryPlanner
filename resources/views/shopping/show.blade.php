<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping List - {{ $recipe->recipe_name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @include('layouts.theme')
</head>
<body class="flex min-h-screen bg-gray-100">

    <!-- Sidebar -->
    @include('layouts.sidebar')

    <!-- Main Content -->
    <main class="flex-1 px-10 py-8" x-data="shoppingList()">

        {{-- HEADER --}}
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold">
                Shopping List for "{{ $recipe->recipe_name }}"
            </h1>
        </div>

        {{-- ================= AI ITEMS ================= --}}
        @if(count($shoppingList) > 0)
        <div class="bg-white p-6 rounded-xl shadow max-w-2xl mb-6">
            <h2 class="text-xl font-semibold mb-4 text-red-600">
                Items to Buy (AI Generated)
            </h2>

            <table class="w-full">
                <thead>
                    <tr class="border-b bg-red-50">
                        <th class="py-3 px-2 w-12 text-center">No</th>
                        <th class="py-3 px-2 text-left">Ingredient</th>
                        <th class="py-3 px-2 text-left">Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($shoppingList as $index => $item)
                    <tr class="border-b">
                        <td class="py-3 px-2 text-center">{{ $index + 1 }}</td>
                        <td class="py-3 px-2 font-medium">{{ $item['name'] }}</td>
                        <td class="py-3 px-2 text-gray-600">{{ $item['qty'] ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        {{-- ================= CUSTOM ITEMS ================= --}}
        <div class="bg-white p-6 rounded-xl shadow max-w-2xl mb-6">
            <h2 class="text-xl font-semibold mb-4 text-blue-600">
                Add Custom Items
            </h2>

            <div class="flex gap-2 mb-4">
                <input type="text" x-model="newItemName" placeholder="Item name" class="flex-1 border rounded-lg px-4 py-2">
                <input type="text" x-model="newItemQty" placeholder="Quantity (optional)" class="w-32 border rounded-lg px-4 py-2">
                <button @click="addCustomItem()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">Add</button>
            </div>

            <template x-if="customItems.length > 0">
                <table class="w-full">
                    <thead>
                        <tr class="border-b bg-blue-50">
                            <th class="py-3 px-2 w-12 text-center">No</th>
                            <th class="py-3 px-2 text-left">Item</th>
                            <th class="py-3 px-2 text-left">Quantity</th>
                            <th class="py-3 px-2 w-12"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(item, idx) in customItems" :key="idx">
                            <tr class="border-b">
                                <td class="py-3 px-2 text-center" x-text="aiCount + idx + 1"></td>
                                <td class="py-3 px-2 font-medium" x-text="item.name"></td>
                                <td class="py-3 px-2 text-gray-600" x-text="item.qty || '-'"></td>
                                <td class="py-3 px-2 text-right">
                                    <button @click="removeCustomItem(idx)" class="text-red-500 text-xl">&times;</button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </template>
        </div>

        {{-- ================= ACTION BUTTONS ================= --}}
        <div class="flex gap-4 mt-8 max-w-2xl">
            {{-- DOWNLOAD PDF --}}
            <form method="POST" action="{{ route('shopping.pdf') }}" x-ref="pdfForm" @submit.prevent="downloadPdf()">
                @csrf
                <input type="hidden" name="recipe_name" value="{{ $recipe->recipe_name }}">
                <input type="hidden" name="all_items" x-ref="allItems">
                <button class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-xl font-semibold">⬇ Download PDF</button>
            </form>

            {{-- VIEW RECIPE --}}
            <a href="{{ route('recipes.show', $recipe) }}" class="bg-[#708238] hover:bg-[#556b2f] text-white px-6 py-3 rounded-xl font-semibold">View Recipe</a>

            {{-- BACK --}}
            <a href="{{ route('shopping.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-xl font-semibold">Back</a>
        </div>

    </main>

    {{-- ================= ALPINE SCRIPT ================= --}}
    <script>
    function shoppingList() {
        return {
            customItems: [],
            newItemName: '',
            newItemQty: '',
            aiCount: {{ count($shoppingList) }},

            addCustomItem() {
                if (!this.newItemName.trim()) return;
                this.customItems.push({
                    name: this.newItemName.trim(),
                    qty: this.newItemQty.trim()
                });
                this.newItemName = '';
                this.newItemQty = '';
            },

            removeCustomItem(idx) {
                this.customItems.splice(idx, 1);
            },

            downloadPdf() {
                const aiItems = @json($shoppingList);
                const custom = this.customItems.map(item => ({
                    name: item.name,
                    qty: item.qty || '-'
                }));
                const allItems = [...aiItems, ...custom];
                this.$refs.allItems.value = JSON.stringify(allItems);
                this.$refs.pdfForm.submit();
            }
        }
    }
    </script>

</body>
</html>
