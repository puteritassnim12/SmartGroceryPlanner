<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan Ingredient</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('layouts.theme')
</head>
<body class="flex min-h-screen bg-gray-100">

    <!-- Sidebar -->
    @include('layouts.sidebar')

    <!-- Main Content -->
    <main class="flex-1 px-12 py-10">

        <h1 class="text-3xl font-bold mb-6">Scan Ingredient</h1>

        <!-- Scan Form -->
        <form id="scan-form" enctype="multipart/form-data">
            @csrf

            <div class="bg-white rounded-3xl shadow-md p-14 border-2 border-dashed text-center max-w-4xl mx-auto">

                <!-- Camera Icon + Text -->
                <div id="camera-icon" class="mb-6 flex flex-col items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-20 h-20 text-gray-400"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M6.827 6.175A2.31 2.31 0 0 1 8.818 5h6.364
                                 a2.31 2.31 0 0 1 1.991 1.175l.45.75H20
                                 a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H4
                                 a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h1.323l.45-.75z" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0z" />
                    </svg>
                    <p class="font-medium text-gray-700">Upload Ingredient Image</p>
                    <p class="text-sm text-gray-400">JPG, PNG supported</p>
                </div>

                <!-- Image Preview -->
                <div class="mb-6">
                    <img id="image-preview" class="hidden mx-auto w-48 rounded-xl shadow">
                </div>

                <!-- File Input -->
                <input type="file"
                       name="ingredient_image"
                       id="ingredient_image"
                       accept="image/*"
                       required
                       class="mx-auto mb-6">

                <!-- Submit Button -->
                <button type="submit"
                        class="bg-[#708238] hover:bg-[#556b2f] text-white px-10 py-3 rounded-xl font-semibold">
                    Scan Ingredient
                </button>
            </div>
        </form>

        <!-- Loading -->
        <div id="loading" class="hidden mt-6 text-center">🔍 Analyzing image...</div>

        <!-- Scan Another Button -->
        <div class="mt-4">
            <button type="button"
                    onclick="resetScanner()"
                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded-xl font-semibold">
                Scan Another Image
            </button>
        </div>

        <!-- Result Table -->
        <div id="result-table" class="hidden mt-10 max-w-4xl mx-auto">
            <table class="min-w-full bg-white shadow rounded-xl">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="px-6 py-3">Ingredient</th>
                        <th class="px-6 py-3">Category</th>
                        <th class="px-6 py-3">Expiry Date</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Action</th>
                    </tr>
                </thead>
                <tbody id="table-body"></tbody>
            </table>
        </div>

    </main>

    <!-- Scripts -->
    <script>
    // Image preview
    const ingredientInput = document.getElementById('ingredient_image');
    const imagePreview = document.getElementById('image-preview');
    const cameraIcon = document.getElementById('camera-icon');

    ingredientInput.addEventListener('change', e => {
        if (!e.target.files.length) {
            return;
        }

        const reader = new FileReader();
        reader.onload = () => {
            imagePreview.src = reader.result;
            imagePreview.classList.remove('hidden');
            cameraIcon.classList.add('hidden');
        };
        reader.readAsDataURL(e.target.files[0]);
    });

    // Form submission
    document.getElementById('scan-form').addEventListener('submit', async e => {
        e.preventDefault();
        const formData = new FormData(e.target);
        document.getElementById('loading').classList.remove('hidden');

        const res = await fetch("{{ route('scan.process') }}", {
            method: "POST",
            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
            body: formData
        });
        const data = await res.json();
        document.getElementById('loading').classList.add('hidden');

        if(!data.success){
            alert(data.error || 'Error scanning ingredient');
            return;
        }

        const tableBody = document.getElementById('table-body');
        tableBody.innerHTML = `
            <tr>
                <td class="px-6 py-4">${data.ingredient}</td>
                <td class="px-6 py-4">${data.category}</td>
                <td class="px-6 py-4">${data.expiry}</td>
                <td class="px-6 py-4 text-[#708238] font-bold">Detected ✔</td>
                <td class="px-6 py-4">
                    <button class="bg-[#708238] hover:bg-[#556b2f] text-white px-4 py-2 rounded add-inventory-btn"
                        data-name="${data.ingredient}"
                        data-category="${data.category}"
                        data-expiry="${data.expiry}">
                        Add to Inventory
                    </button>
                </td>
            </tr>
        `;
        document.getElementById('result-table').classList.remove('hidden');

        // Add to inventory
        document.querySelector('.add-inventory-btn').addEventListener('click', function() {
            const btn = this;
            const payload = {
                name: btn.dataset.name,
                category: btn.dataset.category,
                expiry: btn.dataset.expiry,
                _token: '{{ csrf_token() }}'
            };
            fetch("{{ route('scan.addToInventory') }}", {
                method: "POST",
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify(payload)
            })
            .then(res => res.json())
            .then(res => {
                if(res.success){
                    btn.textContent = 'Added ✅';
                    btn.disabled = true;
                } else {
                    alert(res.message || 'Failed to add');
                }
            });
        });
    });

    function resetScanner() {
        document.getElementById('scan-form').reset();
        document.getElementById('loading').classList.add('hidden');
        document.getElementById('result-table').classList.add('hidden');
        document.getElementById('table-body').innerHTML = '';

        imagePreview.src = '';
        imagePreview.classList.add('hidden');
        cameraIcon.classList.remove('hidden');

        document.getElementById('scan-form').scrollIntoView({ behavior: 'smooth' });
    }
    </script>

</body>
</html>
