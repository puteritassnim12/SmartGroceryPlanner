<h2>User Dashboard</h2>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-semibold">Logout</button>
</form>
