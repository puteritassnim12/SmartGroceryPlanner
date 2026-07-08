<style>
    :root {
        --sg-pink: #F5788B;
        --sg-orange: #FFAE56;
        --sg-yellow: #F7E49B;
        --sg-green: #A4CE8B;
        --sg-teal: #86BCBD;
        --sg-ink: #243238;
        --sg-muted: #66757b;
        --sg-soft: #fffaf0;
    }

    body {
        padding-top: 94px;
    }

    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1000;
        width: 100%;
        min-height: 0;
        background: rgba(255, 250, 240, .94);
        color: var(--sg-ink);
        border-bottom: 1px solid rgba(36, 50, 56, .08);
        box-shadow: 0 16px 40px rgba(36, 50, 56, .10);
        backdrop-filter: blur(18px);
        font-family: "Plus Jakarta Sans", Figtree, system-ui, sans-serif;
    }

    .sidebar-shell {
        max-width: 1180px;
        margin: 0 auto;
        min-height: 76px;
        padding: 12px 24px;
        display: grid;
        grid-template-columns: auto 1fr auto;
        align-items: center;
        gap: 18px;
    }

    .sidebar-header {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 15px;
        font-weight: 800;
        color: var(--sg-ink);
        white-space: nowrap;
    }

    .brand-mark {
        width: 42px;
        height: 42px;
        border-radius: 14px;
        background: linear-gradient(135deg, var(--sg-pink), var(--sg-orange));
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 900;
        box-shadow: 0 10px 22px rgba(245, 120, 139, .26);
    }

    .brand-copy span,
    .user-name {
        display: block;
        font-size: 13px;
        font-weight: 800;
        color: var(--sg-ink);
    }

    .brand-copy small,
    .user-email {
        display: block;
        margin-top: 2px;
        color: var(--sg-muted);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
    }

    .menu {
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        min-width: 0;
    }

    .menu a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 10px 14px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 800;
        color: var(--sg-muted);
        text-decoration: none;
        transition: all .22s ease;
        white-space: nowrap;
    }

    .menu a:hover {
        background: rgba(255, 174, 86, .16);
        color: var(--sg-ink);
    }

    .active-dashboard,
    .active-users,
    .active-ingredients {
        color: var(--sg-ink) !important;
        box-shadow: 0 8px 18px rgba(36, 50, 56, .10);
    }

    .active-dashboard { background: rgba(245, 120, 139, .18) !important; }
    .active-users { background: rgba(164, 206, 139, .28) !important; }
    .active-ingredients { background: rgba(255, 174, 86, .28) !important; }

    .nav-right {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        min-width: 0;
    }

    .sidebar-user {
        display: flex;
        gap: 10px;
        align-items: center;
        min-width: 0;
    }

    .avatar {
        width: 38px;
        height: 38px;
        border-radius: 999px;
        background: linear-gradient(135deg, var(--sg-pink), var(--sg-orange));
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 900;
        font-size: 14px;
        flex-shrink: 0;
    }

    .user-name {
        max-width: 140px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .user-email {
        max-width: 170px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        text-transform: none;
        letter-spacing: 0;
    }

    .logout form {
        margin: 0;
    }

    .logout button {
        width: auto;
        min-height: 42px;
        padding: 10px 14px;
        border-radius: 999px;
        background: var(--sg-ink);
        border: none;
        color: white;
        font-weight: 800;
        font-size: 13px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all .22s ease;
        white-space: nowrap;
    }

    .logout button:hover {
        background: var(--sg-pink);
        transform: translateY(-1px);
    }

    @media (max-width: 980px) {
        body {
            padding-top: 150px;
        }

        .sidebar-shell {
            grid-template-columns: 1fr auto;
            gap: 12px;
        }

        .menu {
            grid-column: 1 / -1;
            justify-content: flex-start;
            overflow-x: auto;
            padding-bottom: 4px;
        }
    }

    @media (max-width: 640px) {
        body {
            padding-top: 158px;
        }

        .sidebar-shell {
            padding: 10px 14px;
        }

        .brand-copy small,
        .sidebar-user {
            display: none;
        }
    }
</style>

<aside class="sidebar">
    <div class="sidebar-shell">
        <div class="sidebar-header">
            <div class="brand-mark">AD</div>
            <div class="brand-copy">
                <span>Smart Grocery</span>
                <small>Admin Panel</small>
            </div>
        </div>

        <nav class="menu">
            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active-dashboard' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('admin.users.index') }}"
               class="{{ request()->routeIs('admin.users.*') ? 'active-users' : '' }}">
                Manage Users
            </a>

            <a href="{{ route('admin.ingredients.index') }}"
               class="{{ request()->routeIs('admin.ingredients.*') ? 'active-ingredients' : '' }}">
                User Inventory
            </a>
        </nav>

        <div class="nav-right">
            @php
                $profileIcons = [
                    'leaf' => '&#127793;',
                    'basket' => '&#129530;',
                    'carrot' => '&#129365;',
                    'chef' => '&#127859;',
                ];
                $profileIcon = $profileIcons[Auth::user()->profile_icon ?? 'leaf'] ?? $profileIcons['leaf'];
            @endphp

            <a href="{{ route('admin.profile.edit') }}" class="sidebar-user" title="Edit Admin Profile">
                <div class="avatar">
                    {!! $profileIcon !!}
                </div>
                <div>
                    <div class="user-name">{{ Auth::user()->name }}</div>
                    <div class="user-email">{{ Auth::user()->email }}</div>
                </div>
            </a>

            <div class="logout">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</aside>
