<style>
    :root {
        --sg-rose: #BA5A5A;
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
        font-family: Figtree, system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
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
        letter-spacing: 0;
        text-transform: none;
        white-space: nowrap;
        padding: 0;
        border: 0;
    }

    .brand-mark {
        width: 42px;
        height: 42px;
        border-radius: 14px;
        background: linear-gradient(135deg, var(--sg-green), var(--sg-teal));
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--sg-ink);
        font-weight: 900;
        box-shadow: 0 10px 22px rgba(134, 188, 189, .28);
    }

    .brand-copy span {
        display: block;
    }

    .brand-copy small {
        display: block;
        margin-top: 2px;
        color: var(--sg-muted);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .sidebar-user {
        padding: 0;
        border: 0;
        display: flex;
        gap: 10px;
        align-items: center;
        min-width: 0;
    }

    .avatar {
        width: 38px;
        height: 38px;
        border-radius: 9999px;
        background: linear-gradient(135deg, #F5788B, #FFAE56);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 18px;
        flex-shrink: 0;
        text-decoration: none;
        box-shadow: 0 10px 22px rgba(245, 120, 139, .22);
        transition: all .22s ease;
    }

    .avatar:hover {
        transform: translateY(-1px);
        box-shadow: 0 14px 28px rgba(245, 120, 139, .28);
    }

    .user-name {
        font-size: 13px;
        font-weight: 800;
        color: var(--sg-ink);
        max-width: 140px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .user-email {
        font-size: 11px;
        color: var(--sg-muted);
        max-width: 170px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .menu {
        flex: none;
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
        margin: 0;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 800;
        color: var(--sg-muted);
        text-decoration: none;
        transition: all .22s ease;
        white-space: nowrap;
    }

    .menu a:hover {
        background: rgba(134, 188, 189, .16);
        color: var(--sg-ink);
    }

    .active-dashboard,
    .active-inventory,
    .active-scan,
    .active-recipe,
    .active-shopping {
        color: var(--sg-ink) !important;
        box-shadow: 0 8px 18px rgba(36, 50, 56, .10);
    }

    .active-dashboard { background: var(--sg-yellow) !important; }
    .active-inventory { background: var(--sg-green) !important; }
    .active-scan { background: rgba(134, 188, 189, .32) !important; }
    .active-recipe { background: rgba(186, 90, 90, .18) !important; }
    .active-shopping { background: rgba(247, 228, 155, .70) !important; }

    .logout {
        padding: 0;
        border: 0;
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
        background: var(--sg-rose);
        color: white;
        transform: translateY(-1px);
    }

    .nav-right {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        min-width: 0;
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

        .menu::-webkit-scrollbar {
            height: 0;
        }

        .sidebar-user .user-email {
            display: none;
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

        .menu a,
        .logout button {
            font-size: 12px;
            padding: 9px 12px;
        }
    }
</style>

<aside class="sidebar">
    <div class="sidebar-shell">
        <div class="sidebar-header">
            <div class="brand-mark">SG</div>
            <div class="brand-copy">
                <span>Smart Grocery</span>
                <small>User Dashboard</small>
            </div>
        </div>

        <nav class="menu">
            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active-dashboard' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('ingredients.index') }}"
               class="{{ request()->routeIs('ingredients.*') ? 'active-inventory' : '' }}">
                Inventory
            </a>

            <a href="{{ route('scan.index') }}"
               class="{{ request()->routeIs('scan.*') ? 'active-scan' : '' }}">
                Scan
            </a>

            <a href="{{ route('recipes.index') }}"
               class="{{ request()->routeIs('recipes.*') || request()->routeIs('recipes.favorites') ? 'active-recipe' : '' }}">
                Recipes
            </a>

            <a href="{{ route('shopping.index') }}"
               class="{{ request()->routeIs('shopping.*') ? 'active-shopping' : '' }}">
                Shopping List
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

            <div class="sidebar-user">
                <a href="{{ route('profile.edit') }}" class="avatar" title="Edit Profile">
                    {!! $profileIcon !!}
                </a>
                <div>
                    <div class="user-name">
                        {{ Auth::user()->name }}
                    </div>
                    <div class="user-email">
                        {{ Auth::user()->email }}
                    </div>
                </div>
            </div>

            <div class="logout">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">
                        <span aria-hidden="true">↪</span>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</aside>
