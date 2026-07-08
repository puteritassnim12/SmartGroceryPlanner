<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | Smart Grocery</title>
<script src="https://cdn.tailwindcss.com"></script>
@include('layouts.admin-theme')
<style>
.profile-wrapper{position:relative;display:inline-block}
.profile-btn{background:#243238;color:white;padding:.6rem 1rem;border-radius:9999px;font-weight:800;cursor:pointer;border:none;display:flex;align-items:center;gap:.5rem;transition:all .3s;box-shadow:0 12px 24px rgba(36,50,56,.14)}
.profile-btn:hover{background:#F5788B;transform:translateY(-1px)}
.profile-menu{display:none;position:absolute;right:0;top:calc(100% + .5rem);background:#fff;box-shadow:0 5px 20px rgba(0,0,0,0.1);border-radius:1rem;overflow:hidden;min-width:200px;z-index:50}
.profile-menu.show{display:block}
.profile-item{display:block;width:100%;padding:.75rem 1rem;color:#111827;font-weight:500;text-align:left;transition:all .2s}
.profile-item:hover{background:#fff7e8;color:#F5788B}
.profile-divider{height:1px;background:#e5e7eb;margin:0}
.admin-main{background:linear-gradient(180deg,rgba(247,248,237,.72),rgba(255,250,240,.55));}
.admin-header{padding-bottom:1.5rem;border-bottom:1px solid rgba(36,50,56,.09)}
.summary-card{position:relative;overflow:hidden;border:1px solid rgba(36,50,56,.08);background:rgba(255,255,255,.92);border-radius:16px;padding:1.35rem 1.4rem;box-shadow:0 10px 28px rgba(36,50,56,.055)}
.summary-card::before{content:"";position:absolute;left:0;top:0;bottom:0;width:4px;background:var(--card-accent,#708238)}
.summary-card:nth-child(1){--card-accent:#86BCBD}.summary-card:nth-child(2){--card-accent:#FFAE56}.summary-card:nth-child(3){--card-accent:#F5788B}.summary-card:nth-child(4){--card-accent:#708238}
.summary-label{font-size:.72rem;font-weight:800;text-transform:uppercase;color:#788388}
.summary-value{margin-top:.55rem;font-size:2rem;line-height:1;font-weight:800;color:#243238}
.summary-note{margin-top:.65rem;font-size:.75rem;line-height:1.5;color:#8a9498}
.admin-panel{border:1px solid rgba(36,50,56,.08);background:rgba(255,255,255,.94);border-radius:18px;padding:1.5rem;box-shadow:0 12px 30px rgba(36,50,56,.05)}
.panel-title{font-size:1.05rem;font-weight:800;color:#243238}
.status-tile{min-height:138px;border-radius:14px;padding:1.15rem;border:1px solid;display:flex;flex-direction:column;justify-content:space-between}
.status-expired{background:#fff8f5;border-color:#efd8d0;color:#925d54}
.status-soon{background:#fffaf0;border-color:#f2dfb7;color:#91702e}
.status-fresh{background:#f7f9ee;border-color:#dce4b6;color:#53672f}
.status-label{font-size:.76rem;font-weight:800;text-transform:uppercase}
.status-value{font-size:2.05rem;line-height:1;font-weight:800;color:#243238}
.status-note{font-size:.75rem;color:currentColor;opacity:.78}
.quick-link{display:flex;align-items:center;justify-content:space-between;border:1px solid rgba(36,50,56,.1);border-radius:12px;padding:.9rem 1rem;font-size:.88rem;font-weight:750;color:#4f5d62;transition:.2s}
.quick-link::after{content:"\2192";color:#708238;font-size:1.1rem}
.quick-link:hover{border-color:#aebd68;background:#f7f8ed;color:#405327;transform:translateX(2px)}
.activity-row{border:1px solid rgba(36,50,56,.075);border-radius:12px;padding:.85rem 1rem;transition:.2s}
.activity-row:hover{background:#fffaf0;border-color:rgba(255,174,86,.3)}
.user-chip{border:1px solid rgba(36,50,56,.075);border-radius:12px;padding:1rem;background:#fff}
@media(max-width:768px){.admin-main{padding:1.5rem 1rem!important}.admin-header{align-items:flex-start;flex-direction:column}.profile-wrapper{align-self:flex-end}}
</style>
</head>
<body>
<div class="flex min-h-screen bg-gray-100">

@include('layouts.admin-sidebar')

<main class="admin-main flex-1 px-10 py-8">

    @if(session('success'))
        <div class="mb-6 rounded-xl border border-[#d7de9b] bg-[#f7f8ed] px-5 py-4 font-semibold text-[#556b2f]">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 font-semibold text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <div class="admin-header mb-7 flex items-start justify-between gap-6">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-[#F5788B]">System Administration</p>
            <h1 class="mt-1 text-3xl font-bold text-gray-900">Admin Dashboard</h1>
            <p class="mt-2 max-w-2xl text-gray-500">
                Monitor user adoption, inventory health, recipe activity, and recent system usage.
            </p>
        </div>

        <div class="profile-wrapper">
            <button id="profileBtn" class="profile-btn">
                {{ Auth::user()->name }}
                <span class="text-xs">v</span>
            </button>
            <div id="profileMenu" class="profile-menu">
                <a href="{{ route('admin.profile.edit') }}" class="profile-item">Profile</a>
            </div>
        </div>
    </div>

    <div class="mb-7 grid grid-cols-1 gap-4 md:grid-cols-4">
        <div class="summary-card">
            <p class="summary-label">Registered Users</p>
            <p class="summary-value">{{ $totalUsers }}</p>
            <p class="summary-note">{{ $activeInventoryUsers }} users have inventory records</p>
        </div>

        <div class="summary-card">
            <p class="summary-label">Inventory Items</p>
            <p class="summary-value">{{ $totalIngredients }}</p>
            <p class="summary-note">{{ $expiredIngredients }} expired items need attention</p>
        </div>

        <div class="summary-card">
            <p class="summary-label">Saved Recipes</p>
            <p class="summary-value">{{ $totalRecipes }}</p>
            <p class="summary-note">Recipes generated or saved by users</p>
        </div>

        <div class="summary-card">
            <p class="summary-label">Email Coverage</p>
            <p class="summary-value">{{ $emailRate }}%</p>
            <p class="summary-note">{{ $emailsSentToday }} daily alert(s) sent today</p>
        </div>
    </div>

    <div class="mb-8 grid grid-cols-1 gap-6 xl:grid-cols-3">
        <section class="admin-panel xl:col-span-2">
            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h2 class="panel-title">Inventory Health</h2>
                    <p class="text-sm text-gray-500">Current item status across all users</p>
                </div>
                <a href="{{ route('admin.ingredients.index') }}"
                   class="rounded-lg bg-[#708238] px-4 py-2 text-sm font-semibold text-white hover:bg-[#556b2f]">
                    Review Users
                </a>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="status-tile status-expired">
                    <p class="status-label">Expired</p>
                    <p class="status-value">{{ $expiredIngredients }}</p>
                    <p class="status-note">Past expiry date</p>
                </div>
                <div class="status-tile status-soon">
                    <p class="status-label">Expiring Soon</p>
                    <p class="status-value">{{ $expiringSoonIngredients }}</p>
                    <p class="status-note">Within 3 days</p>
                </div>
                <div class="status-tile status-fresh">
                    <p class="status-label">Fresh / No Date</p>
                    <p class="status-value">{{ $freshIngredients }}</p>
                    <p class="status-note">No urgent action</p>
                </div>
            </div>
        </section>

        <section class="admin-panel">
            <h2 class="panel-title">Quick Actions</h2>
            <p class="mb-5 mt-1 text-sm text-gray-500">Common admin tasks</p>

            <div class="space-y-3">
                <a href="{{ route('admin.users.index') }}"
                   class="quick-link">
                    Manage Users
                </a>
                <a href="{{ route('admin.ingredients.index') }}"
                   class="quick-link">
                    Review User Inventory
                </a>
            </div>
        </section>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
        <section class="admin-panel">
            <h2 class="panel-title">Most Active Inventories</h2>
            <p class="mb-5 mt-1 text-sm text-gray-500">Users with the highest number of items</p>

            <div class="space-y-3">
                @forelse($topInventoryUsers as $user)
                    <a href="{{ route('admin.ingredients.show', $user) }}"
                       class="activity-row flex items-center justify-between">
                        <div>
                            <p class="font-semibold text-gray-900">{{ $user->name }}</p>
                            <p class="text-sm text-gray-500">{{ $user->email }}</p>
                        </div>
                        <span class="rounded-full bg-[#eef1d0] px-3 py-1 text-sm font-bold text-[#556b2f]">
                            {{ $user->ingredients_count }} items
                        </span>
                    </a>
                @empty
                    <p class="rounded-xl bg-gray-50 p-4 text-sm text-gray-500">No inventory activity yet.</p>
                @endforelse
            </div>
        </section>

        <section class="admin-panel">
            <h2 class="panel-title">Recent Inventory Activity</h2>
            <p class="mb-5 mt-1 text-sm text-gray-500">Latest item updates from users</p>

            <div class="space-y-3">
                @forelse($recentIngredients as $item)
                    <div class="activity-row">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-semibold text-gray-900">{{ $item->ingredient_name }}</p>
                                <p class="text-sm text-gray-500">
                                    {{ optional($item->user)->name ?? 'Unknown user' }}
                                    @if($item->expiry_date)
                                        - expires {{ $item->expiry_date }}
                                    @endif
                                </p>
                            </div>
                            <span class="text-xs text-gray-400">
                                {{ $item->updated_at ? $item->updated_at->diffForHumans() : '-' }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="rounded-xl bg-gray-50 p-4 text-sm text-gray-500">No recent inventory updates.</p>
                @endforelse
            </div>
        </section>
    </div>

    <section class="admin-panel mt-6">
        <h2 class="panel-title">Newest Users</h2>
        <p class="mb-5 mt-1 text-sm text-gray-500">Recently registered user accounts</p>

        <div class="grid grid-cols-1 gap-3 md:grid-cols-5">
            @forelse($recentUsers as $user)
                <div class="user-chip">
                    <p class="font-semibold text-gray-900">{{ $user->name }}</p>
                    <p class="truncate text-sm text-gray-500">{{ $user->email }}</p>
                    <p class="mt-2 text-xs text-gray-400">{{ $user->created_at->format('d M Y') }}</p>
                </div>
            @empty
                <p class="text-sm text-gray-500">No users yet.</p>
            @endforelse
        </div>
    </section>

</main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const profileBtn = document.getElementById('profileBtn');
    const profileMenu = document.getElementById('profileMenu');

    profileBtn.addEventListener('click', () => profileMenu.classList.toggle('show'));
    document.addEventListener('click', e => {
        if (!profileBtn.contains(e.target) && !profileMenu.contains(e.target)) {
            profileMenu.classList.remove('show');
        }
    });
});
</script>
</body>
</html>
