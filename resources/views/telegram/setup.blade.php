<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Telegram Notifications | Smart Grocery Planner</title>

<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

<style>
/* ===== INLINE CSS (WELCOME-STYLE, SERVER SAFE) ===== */
*{box-sizing:border-box}
body{margin:0;font-family:Figtree,sans-serif;background:#f3f4f6}
.flex{display:flex}
.min-h-screen{min-height:100vh}
.flex-1{flex:1}
.bg-gray-100{background:#f3f4f6}
.bg-white{background:#fff}
.rounded-xl{border-radius:1rem}
.shadow{box-shadow:0 10px 15px -3px rgba(0,0,0,.1)}
.p-6{padding:1.5rem}
.px-10{padding-left:2.5rem;padding-right:2.5rem}
.py-8{padding-top:2rem;padding-bottom:2rem}
.mb-6{margin-bottom:1.5rem}
.mb-8{margin-bottom:2rem}
.mt-6{margin-top:1.5rem}
.max-w-2xl{max-width:42rem}
.text-3xl{font-size:1.875rem}
.text-2xl{font-size:1.5rem}
.text-xl{font-size:1.25rem}
.font-bold{font-weight:700}
.font-semibold{font-weight:600}
.text-gray-600{color:#4b5563}
.text-gray-500{color:#6b7280}
.text-[#556b2f]{color:#6b7d2a}
.text-red-700{color:#b91c1c}
.text-indigo-900{color:#312e81}
.bg-[#eef1d0]{background:#eef1d0}
.bg-red-100{background:#fee2e2}
.bg-indigo-50{background:#eef2ff}
.border{border:1px solid}
.border-indigo-200{border-color:#c7d2fe}
.gap-4{gap:1rem}
.gap-3{gap:.75rem}
button,a{text-decoration:none;border:none;cursor:pointer}
.btn-blue{background:#2563eb;color:#fff;padding:.75rem 1.5rem;border-radius:.75rem;font-weight:600}
.btn-blue:hover{background:#1d4ed8}
.btn-red{background:#dc2626;color:#fff;padding:.75rem 1.5rem;border-radius:.75rem;font-weight:600}
.btn-red:hover{background:#b91c1c}
.btn-green{background:#7a8f2a;color:#fff;padding:.75rem 1.5rem;border-radius:.75rem;font-weight:600}
.btn-gray{background:#4b5563;color:#fff;padding:.75rem 1.5rem;border-radius:.75rem;font-weight:600}
.btn-gray:hover{background:#374151}
.inline-flex{display:inline-flex;align-items:center}
.text-sm{font-size:.875rem}
.mt-4{margin-top:1rem}
.command-box{display:block;background:#111827;color:#fff;border-radius:.75rem;padding:1rem;margin-top:.75rem;font-family:Consolas,monospace;word-break:break-all}
</style>
@include('layouts.theme')
</head>

<body>

<div class="flex min-h-screen bg-gray-100">

@include('layouts.sidebar')

<main class="flex-1 px-10 py-8">

{{-- FROM REGISTRATION --}}
@if(session('from_registration'))
<div class="mb-8 p-6 bg-indigo-50 border border-indigo-200 rounded-xl">
    <h1 class="text-2xl font-bold text-indigo-900 mb-2">
        Account Created Successfully!
    </h1>
    <p class="text-gray-600 mb-4">
        Please connect your Telegram to receive expiry alerts.
    </p>
    <a href="{{ route('dashboard') }}" class="font-semibold" style="color:#4f46e5">
        Skip and go to Dashboard ->
    </a>
</div>
@endif

<h1 class="text-3xl font-bold mb-6">Telegram Notifications</h1>

{{-- FLASH MESSAGE --}}
@if(session('success'))
<div class="mb-6 p-4 bg-[#eef1d0] text-[#556b2f] rounded-xl">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="mb-6 p-4 bg-red-100 text-red-700 rounded-xl">
    {{ session('error') }}
</div>
@endif

<div class="max-w-2xl">

{{-- STATUS CARD --}}
<div class="bg-white p-6 rounded-xl shadow mb-6">
    <h2 class="text-xl font-semibold mb-4">Connection Status</h2>

    @if($isConnected)
        <div class="flex gap-4 mb-4">
            <div style="width:48px;height:48px;background:#eef1d0;border-radius:50%;display:flex;align-items:center;justify-content:center">
                OK
            </div>
            <div>
                <p class="font-semibold text-[#556b2f]">Connected</p>
                <p class="text-gray-500 text-sm">
                    Your Telegram is receiving notifications
                </p>
            </div>
        </div>

        <div class="flex gap-4">
            <form action="{{ route('telegram.test') }}" method="POST">
                @csrf
                <button class="btn-blue">Send Test Notification</button>
            </form>

            <form action="{{ route('telegram.disconnect') }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn-red"
                        onclick="return confirm('Are you sure you want to disconnect?')">
                    Disconnect
                </button>
            </form>

            <a href="{{ route('dashboard') }}" class="btn-gray inline-flex">
                Back to Dashboard
            </a>
        </div>
    @else
        <div class="flex gap-4 mb-6">
            <div style="width:48px;height:48px;background:#f3f4f6;border-radius:50%;display:flex;align-items:center;justify-content:center">
                OFF
            </div>
            <div>
                <p class="font-semibold">Not Connected</p>
                <p class="text-gray-500 text-sm">
                    Connect your Telegram to receive expiry alerts
                </p>
            </div>
        </div>

        <div class="flex gap-4">
            <a href="{{ $linkUrl }}" target="_blank" class="btn-blue inline-flex gap-3">
                Connect Telegram
            </a>

            <form action="{{ route('telegram.sync') }}" method="POST">
                @csrf
                <button class="btn-green">Sync After Sending Start</button>
            </form>
        </div>

        <p class="text-gray-500 text-sm mt-4">
            If Telegram opens an old chat and does not connect, copy this command and send it to the bot:
        </p>
        <code class="command-box">{{ $startCommand }}</code>
    @endif
</div>

{{-- HOW IT WORKS --}}
<div class="bg-white p-6 rounded-xl shadow mb-6">
    <h2 class="text-xl font-semibold mb-4">How It Works</h2>

    <ol class="text-gray-600">
        <li class="mb-2">1. Click <strong>Connect Telegram</strong></li>
        <li class="mb-2">2. Press <strong>Start</strong> in Telegram</li>
        <li class="mb-2">3. If it does not connect, send the command above and click <strong>Sync After Sending Start</strong></li>
        <li>4. Receive expiry notifications automatically</li>
    </ol>
</div>

{{-- NOTIFICATIONS --}}
<div class="bg-white p-6 rounded-xl shadow">
    <h2 class="text-xl font-semibold mb-4">What You'll Receive</h2>

    <ul class="text-gray-600">
        <li class="mb-2">Daily expiry summary</li>
        <li class="mb-2">Urgent alerts for expiring today</li>
    </ul>
</div>

</div>

</main>
</div>

</body>
</html>
