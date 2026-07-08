<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard | Smart Grocery Planner</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
:root{
    --rose:#BA5A5A;
    --pink:#F5788B;
    --orange:#FFAE56;
    --yellow:#F7E49B;
    --green:#A4CE8B;
    --teal:#86BCBD;
    --ink:#243238;
    --muted:#66757b;
    --paper:#fffaf0;
    --white:#ffffff;
    --line:rgba(36,50,56,.10);
    --veg-photo:url('https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&auto=format&fit=crop&w=1400&q=80');
    --veg-pattern:url('https://images.unsplash.com/photo-1542838132-92c53300491e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80');
}
*{box-sizing:border-box}
body{
    margin:0;
    font-family:"Plus Jakarta Sans",Figtree,system-ui,sans-serif;
    color:var(--ink);
    background:
        linear-gradient(180deg, rgba(255,250,240,.82), rgba(255,250,240,.94)),
        var(--veg-pattern) center / cover fixed,
        radial-gradient(circle at 18% 12%, rgba(245,120,139,.18) 0 2px, transparent 2px 34px),
        radial-gradient(circle at 76% 18%, rgba(255,174,86,.18) 0 2px, transparent 2px 36px),
        radial-gradient(circle at 14% 18%, rgba(164,206,139,.24) 0 2px, transparent 2px 34px),
        radial-gradient(circle at 82% 24%, rgba(134,188,189,.20) 0 2px, transparent 2px 38px),
        linear-gradient(135deg, rgba(255,255,255,.20) 25%, transparent 25%) 0 0 / 38px 38px,
        linear-gradient(180deg, rgba(255,174,86,.15), rgba(255,250,240,.78) 34%, rgba(134,188,189,.18)),
        #fffaf0;
}
a{text-decoration:none;color:inherit}
button{font-family:inherit}
.dashboard-wrapper{min-height:100vh}
.dashboard-main{max-width:1180px;margin:0 auto;padding:30px 24px 48px}
.top-strip{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:22px}
.welcome-pill{
    display:inline-flex;align-items:center;gap:10px;
    padding:10px 14px;border-radius:999px;
    background:rgba(255,255,255,.78);
    border:1px solid var(--line);
    color:var(--muted);
    font-size:13px;font-weight:800;
    box-shadow:0 10px 28px rgba(36,50,56,.06);
}
.profile-wrapper{position:relative;display:inline-block}
.profile-btn{
    background:var(--ink);color:#fff;border:0;
    padding:11px 16px;border-radius:999px;font-weight:800;
    cursor:pointer;display:flex;align-items:center;gap:9px;
    box-shadow:0 14px 28px rgba(36,50,56,.18);
}
.profile-avatar-small{
    width:28px;
    height:28px;
    border-radius:999px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    background:linear-gradient(135deg,var(--pink),var(--orange));
    color:#fff;
    font-size:15px;
    box-shadow:0 8px 18px rgba(245,120,139,.22);
}
.profile-menu{
    display:none;position:absolute;right:0;top:calc(100% + 10px);
    background:#fff;box-shadow:0 18px 40px rgba(36,50,56,.14);
    border:1px solid var(--line);border-radius:16px;overflow:hidden;min-width:210px;z-index:50
}
.profile-menu.show{display:block}
.profile-item{
    width:100%;display:block;padding:13px 15px;color:var(--ink);
    font-weight:700;background:#fff;border:0;text-align:left;cursor:pointer
}
.profile-item:hover{background:rgba(134,188,189,.14)}
.profile-divider{height:1px;background:var(--line)}

.hero{
    display:grid;
    grid-template-columns:minmax(0,1.15fr) minmax(280px,.85fr);
    gap:24px;
    align-items:stretch;
    margin-bottom:24px;
}
.hero-panel{
    background:
        linear-gradient(145deg, rgba(255,255,255,.96) 0%, rgba(255,250,240,.91) 68%, rgba(255,245,229,.86) 100%);
    border:1px solid rgba(255,255,255,.86);
    border-radius:32px;
    padding:34px;
    box-shadow:0 24px 58px rgba(36,50,56,.10);
    backdrop-filter:blur(10px);
    position:relative;
    overflow:hidden;
}
.hero-panel::before{
    content:"";
    position:absolute;
    inset:0 auto 0 0;
    width:9px;
    background:linear-gradient(180deg,var(--pink),var(--orange),var(--green),var(--teal));
}
.hero-panel::after{
    content:none;
}
.eyebrow{
    display:inline-flex;align-items:center;gap:8px;
    padding:8px 12px;border-radius:999px;
    background:rgba(164,206,139,.26);
    color:#3e6d4d;
    font-size:12px;font-weight:900;text-transform:uppercase;letter-spacing:.08em;
    margin-bottom:18px;
}
.hero-title{
    margin:0 0 14px;
    font-size:clamp(2.4rem,5vw,4.6rem);
    line-height:.98;
    letter-spacing:0;
    font-weight:800;
    color:var(--ink);
}
.hero-title span{color:var(--pink)}
.hero-copy{
    color:var(--muted);
    font-size:1.05rem;
    line-height:1.75;
    max-width:680px;
    margin:0 0 24px;
}
.hero-actions{display:flex;flex-wrap:wrap;gap:12px}
.btn{
    display:inline-flex;align-items:center;gap:10px;
    min-height:46px;padding:12px 16px;border-radius:999px;
    font-weight:900;font-size:14px;
    transition:all .22s ease;
}
.btn-primary{background:linear-gradient(135deg,var(--pink),#ff9aa8);color:#fff;box-shadow:0 14px 28px rgba(245,120,139,.22)}
.btn-primary:hover{transform:translateY(-2px);background:#df6275}
.btn-secondary{background:linear-gradient(135deg,#fff,rgba(255,250,240,.82));color:var(--ink);border:1px solid rgba(255,255,255,.86);box-shadow:0 12px 24px rgba(36,50,56,.10)}
.btn-secondary:hover{transform:translateY(-2px);background:rgba(247,228,155,.30)}

.summary-panel{
    display:grid;
    grid-template-rows:auto 1fr;
    gap:16px;
}
.metric-card{
    background:linear-gradient(145deg,var(--ink),#30464d);
    color:#fff;
    border-radius:32px;
    padding:26px;
    box-shadow:0 24px 60px rgba(36,50,56,.14);
    min-height:210px;
}
.metric-label{font-size:13px;font-weight:800;color:rgba(255,255,255,.72);text-transform:uppercase;letter-spacing:.08em}
.metric-value{font-size:4.3rem;line-height:1;font-weight:800;margin:18px 0 10px}
.metric-note{font-size:14px;line-height:1.6;color:rgba(255,255,255,.78);margin:0}
.mini-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.mini-card{
    background:
        linear-gradient(145deg, rgba(255,255,255,.96) 0%, rgba(255,250,240,.91) 68%, rgba(255,245,229,.86) 100%);
    border:1px solid rgba(255,255,255,.84);
    border-radius:26px;
    padding:18px;
    min-height:112px;
    box-shadow:0 16px 34px rgba(36,50,56,.06);
    backdrop-filter:blur(14px);
}
.mini-card strong{display:block;font-size:22px;margin-bottom:8px;color:var(--ink)}
.mini-card span{font-size:13px;font-weight:700;color:var(--muted);line-height:1.45}

.section-head{display:flex;align-items:flex-end;justify-content:space-between;gap:16px;margin:30px 0 16px}
.section-title{font-size:1.45rem;font-weight:800;margin:0;color:var(--ink)}
.section-subtitle{font-size:14px;color:var(--muted);margin:6px 0 0}
.cards-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}
.dashboard-card{
    background:
        linear-gradient(145deg, rgba(255,255,255,.96) 0%, rgba(255,250,240,.91) 68%, rgba(255,245,229,.86) 100%);
    border:1px solid rgba(255,255,255,.84);
    border-radius:30px;
    padding:22px;
    min-height:245px;
    box-shadow:0 20px 50px rgba(36,50,56,.075);
    backdrop-filter:blur(16px);
    transition:all .24s ease;
    position:relative;
    overflow:hidden;
}
.dashboard-card::before{content:"";position:absolute;inset:0 0 auto 0;height:6px;background:var(--accent)}
.dashboard-card::after{
    content:none;
}
.dashboard-card:hover{transform:translateY(-4px);box-shadow:0 28px 64px rgba(36,50,56,.12)}
.card-icon-wrapper{
    width:54px;height:54px;border-radius:18px;
    display:flex;align-items:center;justify-content:center;
    background:var(--accent-soft);color:var(--accent-dark);
    font-size:1.35rem;margin-bottom:18px;
}
.card-title{font-size:1.12rem;font-weight:800;margin:0 0 10px;color:var(--ink)}
.card-description{color:var(--muted);font-size:.92rem;line-height:1.7;margin:0 0 22px}
.card-footer{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-top:auto}
.card-link{font-size:13px;font-weight:900;color:var(--accent-dark)}
.card-badge{
    display:inline-flex;align-items:center;
    padding:8px 11px;border-radius:999px;
    font-size:12px;font-weight:900;
    background:var(--accent-soft);color:var(--accent-dark);
}
.card-about{--accent:var(--teal);--accent-soft:rgba(134,188,189,.22);--accent-dark:#3d7274}
.card-expiry{--accent:var(--rose);--accent-soft:rgba(186,90,90,.14);--accent-dark:#974747}
.card-expiry.good{--accent:var(--green);--accent-soft:rgba(164,206,139,.24);--accent-dark:#477338}
.card-email{--accent:#708238;--accent-soft:rgba(112,130,56,.18);--accent-dark:#556b2f}
.flash-message{
    margin:0 0 18px;
    padding:14px 16px;
    border-radius:18px;
    font-weight:800;
    display:flex;
    align-items:center;
    gap:10px;
    box-shadow:0 12px 28px rgba(36,50,56,.07);
}
.flash-success{background:rgba(164,206,139,.24);border:1px solid rgba(112,130,56,.24);color:#3f642f}
.flash-error{background:rgba(245,120,139,.14);border:1px solid rgba(245,120,139,.28);color:#974747}
.notification-actions{display:grid;grid-template-columns:1fr;gap:10px;margin-top:18px}
.notification-actions form{margin:0}
.notification-button{
    width:100%;
    border:0;
    cursor:pointer;
    justify-content:center;
}
.notification-button.secondary{
    background:rgba(255,255,255,.82);
    color:var(--ink);
    border:1px solid rgba(112,130,56,.22);
    box-shadow:0 10px 22px rgba(36,50,56,.07);
}
.notification-button.secondary:hover{background:rgba(247,228,155,.32);transform:translateY(-2px)}

.about-section{
    margin-top:28px;
    background:
        linear-gradient(145deg, rgba(255,255,255,.96) 0%, rgba(255,250,240,.91) 68%, rgba(255,245,229,.86) 100%);
    border:1px solid rgba(255,255,255,.86);
    border-radius:32px;
    padding:28px;
    box-shadow:0 20px 50px rgba(36,50,56,.075);
    backdrop-filter:blur(16px);
}
.about-title{font-size:1.5rem;font-weight:800;margin:0 0 12px;color:var(--ink)}
.about-description{color:var(--muted);line-height:1.75;margin:0 0 22px;max-width:860px}
.info-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
.info-card{
    background:rgba(255,250,240,.62);
    border:1px solid rgba(255,255,255,.70);
    border-radius:24px;
    padding:16px;
}
.info-label{font-size:11px;text-transform:uppercase;letter-spacing:.08em;color:var(--muted);font-weight:900;margin-bottom:8px}
.info-value{font-weight:800;color:var(--ink);line-height:1.45}
.notice-box{
    margin-top:18px;
    border-radius:20px;
    background:linear-gradient(135deg,rgba(247,228,155,.46),rgba(164,206,139,.28));
    border:1px solid rgba(36,50,56,.08);
    padding:18px;
}
.notice-text{margin:0;color:var(--ink);line-height:1.65;font-weight:600}

@media(max-width:980px){
    .dashboard-main{padding:24px 18px 38px}
    .hero{grid-template-columns:1fr}
    .cards-grid{grid-template-columns:1fr}
    .info-grid{grid-template-columns:1fr 1fr}
}
@media(max-width:640px){
    .top-strip{align-items:flex-start;flex-direction:column}
    .hero-panel{padding:26px 22px}
    .metric-value{font-size:3.4rem}
    .mini-grid,.info-grid{grid-template-columns:1fr}
    .section-head{align-items:flex-start;flex-direction:column}
}
</style>
</head>
<body>

<div class="dashboard-wrapper">
    @include('layouts.sidebar')

    <main class="dashboard-main">
        @if(session('success'))
            <div class="flash-message flash-success">
                <i class="fas fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="flash-message flash-error">
                <i class="fas fa-triangle-exclamation"></i>
                {{ session('error') }}
            </div>
        @endif

        <div class="top-strip">
            <div class="welcome-pill">
                <i class="fas fa-leaf"></i>
                Welcome back, {{ Auth::user()->name }}
            </div>

            @php
                $profileIcons = [
                    'leaf' => '&#127793;',
                    'basket' => '&#129530;',
                    'carrot' => '&#129365;',
                    'chef' => '&#127859;',
                ];
                $profileIcon = $profileIcons[Auth::user()->profile_icon ?? 'leaf'] ?? $profileIcons['leaf'];
            @endphp

            <div class="profile-wrapper">
                <button id="profileBtn" class="profile-btn">
                    <span class="profile-avatar-small">{!! $profileIcon !!}</span>
                    Account
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div id="profileMenu" class="profile-menu">
                    <a href="{{ route('profile.edit') }}" class="profile-item">
                        <i class="fas fa-user"></i> Profile
                    </a>
                </div>
            </div>
        </div>

        <section class="hero">
            <div class="hero-panel">
                <div class="eyebrow">
                    <i class="fas fa-seedling"></i>
                    Smart Grocery Workspace
                </div>
                <h1 class="hero-title">Plan smarter, waste <span>less</span>.</h1>
                <p class="hero-copy">
                    Manage ingredients, monitor expiry dates, discover recipes, and keep your grocery routine organized from one friendly dashboard.
                </p>
                <div class="hero-actions">
                    <a href="{{ route('ingredients.index') }}" class="btn btn-primary">
                        <i class="fas fa-box-open"></i>
                        Manage Inventory
                    </a>
                    <a href="{{ route('recipes.index') }}" class="btn btn-secondary">
                        <i class="fas fa-utensils"></i>
                        View Recipes
                    </a>
                </div>
            </div>

            <div class="summary-panel">
                <div class="metric-card">
                    <div class="metric-label">Expired Ingredients</div>
                    <div class="metric-value">{{ $expiredCount }}</div>
                    <p class="metric-note">
                        {{ $expiredCount > 0 ? 'Some ingredients need your attention today.' : 'Everything looks fresh for now.' }}
                    </p>
                </div>
                <div class="mini-grid">
                    <div class="mini-card">
                        <strong>9 AM</strong>
                        <span>Daily email expiry reminder</span>
                    </div>
                    <div class="mini-card">
                        <strong>AI</strong>
                        <span>Recipe ideas from your inventory</span>
                    </div>
                </div>
            </div>
        </section>

        <div class="section-head">
            <div>
                <h2 class="section-title">Quick Actions</h2>
                <p class="section-subtitle">Choose what you want to manage next.</p>
            </div>
        </div>

        <div class="cards-grid">
            <a href="#about-system" class="dashboard-card card-about">
                <div class="card-icon-wrapper">
                    <i class="fas fa-circle-info"></i>
                </div>
                <h3 class="card-title">About This System</h3>
                <p class="card-description">
                    Learn how Smart Grocery Planner helps manage inventory, expiry reminders, recipes, and shopping lists.
                </p>
                <div class="card-footer">
                    <span class="card-link">View details</span>
                    <span class="card-badge">Guide</span>
                </div>
            </a>

            <a href="{{ route('ingredients.index') }}" class="dashboard-card card-expiry {{ $expiredCount == 0 ? 'good' : '' }}">
                <div class="card-icon-wrapper">
                    <i class="fas {{ $expiredCount > 0 ? 'fa-triangle-exclamation' : 'fa-circle-check' }}"></i>
                </div>
                <h3 class="card-title">Expiry Alerts</h3>
                <p class="card-description">
                    Check ingredients that are expired or close to expiry, then decide what to use first.
                </p>
                <div class="card-footer">
                    <span class="card-link">Manage items</span>
                    <span class="card-badge">{{ $expiredCount }} item{{ $expiredCount != 1 ? 's' : '' }}</span>
                </div>
            </a>

            <div class="dashboard-card card-email">
                <div class="card-icon-wrapper">
                    <i class="fas fa-envelope"></i>
                </div>
                <h3 class="card-title">Daily Email Alerts</h3>
                <p class="card-description">
                    Receive a personal reminder at 9:00 AM for expired ingredients and items expiring within the next 3 days.
                </p>

                <div class="notification-actions">
                    <form method="POST" action="{{ route('email.test') }}">
                        @csrf
                        <button type="submit" class="btn btn-secondary notification-button secondary">
                            <i class="fas fa-paper-plane"></i>
                            Send Email Manual
                        </button>
                    </form>
                </div>
                <div class="card-footer">
                    <span class="card-link">Sent to {{ Auth::user()->email }}</span>
                    <span class="card-badge">9 AM</span>
                </div>
            </div>
        </div>

        <section id="about-system" class="about-section">
            <h2 class="about-title">About This System</h2>
            <p class="about-description">
                Smart Grocery Planner is built to help households reduce food waste by tracking ingredients, expiry dates, recipe recommendations, and shopping needs in one organized system.
            </p>

            <div class="info-grid">
                <div class="info-card">
                    <div class="info-label">System Admin</div>
                    <div class="info-value">Smart Grocery Admin Team</div>
                </div>
                <div class="info-card">
                    <div class="info-label">Support Email</div>
                    <div class="info-value">admin@smartgrocery.com</div>
                </div>
                <div class="info-card">
                    <div class="info-label">Purpose</div>
                    <div class="info-value">Inventory and waste reduction</div>
                </div>
                <div class="info-card">
                    <div class="info-label">Technology</div>
                    <div class="info-value">Laravel, AI, MySQL</div>
                </div>
                <div class="info-card">
                    <div class="info-label">Feature</div>
                    <div class="info-value">Daily email expiry alerts</div>
                </div>
                <div class="info-card">
                    <div class="info-label">Project</div>
                    <div class="info-value">Netcentric Computing</div>
                </div>
            </div>

            <div class="notice-box">
                <p class="notice-text">
                    Need help? Contact the administrator for account, email notification, or inventory support.
                </p>
            </div>
        </section>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (event) {
            event.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                window.scrollTo({ top: target.offsetTop - 120, behavior: 'smooth' });
            }
        });
    });

    const profileBtn = document.getElementById('profileBtn');
    const profileMenu = document.getElementById('profileMenu');

    if (profileBtn && profileMenu) {
        profileBtn.addEventListener('click', () => profileMenu.classList.toggle('show'));
        document.addEventListener('click', event => {
            if (!profileBtn.contains(event.target) && !profileMenu.contains(event.target)) {
                profileMenu.classList.remove('show');
            }
        });
    }
});
</script>

</body>
</html>
