<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile | Smart Grocery</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('layouts.admin-theme')
</head>
<body>
<div class="flex min-h-screen bg-gray-100">

    @include('layouts.admin-sidebar')

    <main class="flex-1 px-10 py-8">
        <div class="mx-auto max-w-4xl space-y-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wide text-[#F5788B]">Admin Account</p>
                    <h1 class="mt-1 text-3xl font-bold text-gray-900">Admin Profile</h1>
                    <p class="mt-2 text-gray-500">Manage your admin account details and security settings.</p>
                </div>

                <a href="{{ route('admin.dashboard') }}"
                   class="rounded-full bg-[#243238] px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#F5788B]">
                    Back to Admin Dashboard
                </a>
            </div>

            <section class="rounded-[1.75rem] border border-white/70 bg-white/90 p-8 shadow-sm">
                @include('profile.partials.update-profile-information-form')
            </section>

            <section class="rounded-[1.75rem] border border-white/70 bg-white/90 p-8 shadow-sm">
                @include('profile.partials.update-password-form')
            </section>

            <section class="rounded-[1.75rem] border border-white/70 bg-white/90 p-8 shadow-sm">
                @include('profile.partials.delete-user-form')
            </section>
        </div>
    </main>
</div>
</body>
</html>
