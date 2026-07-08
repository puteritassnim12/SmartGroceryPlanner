<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Smart Grocery Planner - AI-Powered Food Management</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Styles (TAILWIND INLINE - JANGAN BUANG) -->
    <style>
        /* ===== TAILWIND CSS ASAL LARAVEL (KEKAL) ===== */
        /* ! tailwindcss v3.2.4 */
        *,::before,::after{box-sizing:border-box;border-width:0;border-style:solid;border-color:#e5e7eb}
        body{margin:0;font-family:"Plus Jakarta Sans",Figtree,sans-serif}
        .min-h-screen{min-height:100vh}
        .flex{display:flex}
        .grid{display:grid}
        .items-center{align-items:center}
        .justify-center{justify-content:center}
        .justify-between{justify-content:space-between}
        .text-center{text-align:center}
        .rounded-xl{border-radius:0.75rem}
        .rounded-2xl{border-radius:1rem}
        .shadow-2xl{box-shadow:0 25px 50px -12px rgba(0,0,0,0.25)}
        .p-6{padding:1.5rem}
        .p-10{padding:2.5rem}
        .mt-6{margin-top:1.5rem}
        .mt-10{margin-top:2.5rem}
        .mt-12{margin-top:3rem}
        .text-sm{font-size:.875rem}
        .text-xl{font-size:1.25rem}
        .text-4xl{font-size:2.25rem}
        .font-semibold{font-weight:600}
        .font-bold{font-weight:700}
        .text-white{color:#fff}
        .text-gray-600{color:#4b5563}
        .text-gray-900{color:#111827}
        .bg-white{background:#fff}
        .bg-[#708238]{background:#7a8f2a}
        .bg-[#8a9a3a]{background:#9aa64a}
        .bg-[#708238]{background:#708238}
        .border{border-width:1px}
        .border-gray-200{border-color:#e5e7eb}
        .hover\:shadow-lg:hover{box-shadow:0 10px 15px -3px rgba(0,0,0,.1)}
        .transition{transition:all .2s}
        .max-w-4xl{max-width:56rem}
        .max-w-6xl{max-width:72rem}
        .mx-auto{margin-left:auto;margin-right:auto}
        .gap-6{gap:1.5rem}
        .grid-cols-1{grid-template-columns:repeat(1,1fr)}
        @media (min-width:768px){
            .md\:grid-cols-3{grid-template-columns:repeat(3,1fr)}
            .md\:grid-cols-2{grid-template-columns:repeat(2,1fr)}
        }
        
        /* ===== STYLES TAMBAHAN ===== */
        :root{
            --sg-pink:#F5788B;
            --sg-orange:#FFAE56;
            --sg-yellow:#F7E49B;
            --sg-green:#A4CE8B;
            --sg-teal:#86BCBD;
            --sg-ink:#243238;
            --sg-muted:#66757b;
            --sg-paper:#fffaf0;
        }

        body{
            color:var(--sg-ink);
            background:var(--sg-paper);
            font-size: 15px;
        }

        .header-nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 50;
            background: rgba(36, 50, 56, .72);
            color: white;
            padding: 1rem 2rem;
            box-shadow: 0 18px 42px rgba(0,0,0,0.18);
            backdrop-filter: blur(18px);
        }
        
        .nav-links a {
            margin-left: 2rem;
            font-size: .9rem;
            font-weight: 700;
            transition: color 0.3s;
        }
        
        .nav-links a:hover {
            color: var(--sg-yellow);
        }
        
        .hero-section {
            background:
                        linear-gradient(110deg, rgba(36,50,56,.82) 0%, rgba(36,50,56,.58) 47%, rgba(245,120,139,.26) 100%),
                        url('https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            min-height: 92vh;
            display: flex;
            align-items: center;
            color: white;
            padding: 8rem 2rem 5rem;
            position: relative;
            overflow: hidden;
        }

        .hero-section::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: -1px;
            height: 90px;
            background: linear-gradient(180deg, transparent, var(--sg-paper));
        }

        .hero-section > div {
            position: relative;
            z-index: 1;
        }

        .hero-section h1 {
            font-size: clamp(2.8rem, 6vw, 5.6rem);
            line-height: .95;
            letter-spacing: 0;
            max-width: 780px;
            margin-left: 0;
            margin-right: auto;
        }

        .hero-section p {
            line-height: 1.8;
            font-size: 1.05rem !important;
        }

        .hero-section .max-w-6xl > div {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: center;
            gap: 2.2rem;
            text-align: left;
        }

        .hero-section .max-w-6xl > div > div:first-child {
            width: 100%;
            max-width: 940px;
            margin: 0;
        }

        .hero-section .max-w-6xl > div > div:last-child {
            width: 100%;
            display: flex;
            justify-content: center;
        }

        .hero-section .flex.flex-wrap {
            justify-content: flex-start;
        }
        
        .feature-icon {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, var(--sg-pink), var(--sg-orange));
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.25rem;
            color: white;
            font-size: 1.55rem;
            box-shadow: 0 16px 34px rgba(245, 120, 139, .25);
        }
        
        .feature-card {
            background: linear-gradient(145deg, rgba(255,255,255,.96), rgba(255,250,240,.82));
            border: 1px solid rgba(36,50,56,.08);
            border-radius: 1.35rem;
            padding: 1.7rem 1.55rem;
            text-align: center;
            transition: all 0.3s;
            height: 100%;
            box-shadow: 0 18px 46px rgba(36,50,56,.07);
            position: relative;
            overflow: hidden;
            min-height: 255px;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }

        .feature-card h3 {
            font-size: 1.08rem;
            line-height: 1.32;
            margin-bottom: .8rem;
        }

        .feature-card p {
            font-size: .93rem;
            line-height: 1.7;
            margin: 0;
        }

        .feature-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 22px;
            right: 22px;
            height: 5px;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--sg-pink), var(--sg-orange), var(--sg-green), var(--sg-teal));
        }
        
        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 28px 64px rgba(36,50,56,.12);
        }
        
        .ai-badge {
            background: linear-gradient(135deg, var(--sg-pink), var(--sg-orange));
            color: white;
            padding: 0.4rem 0.9rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 800;
            display: inline-block;
            margin-left: 0.5rem;
            vertical-align: middle;
            box-shadow: 0 12px 24px rgba(245,120,139,.28);
        }
        
        .stat-card {
            background: rgba(255,255,255,.93);
            border-radius: 1.35rem;
            padding: 1.8rem 1.5rem;
            box-shadow: 0 20px 42px rgba(36,50,56,.13);
            text-align: center;
            border: 1px solid rgba(255,255,255,.55);
        }
        
        .stat-number {
            font-size: clamp(2.2rem, 4vw, 3.1rem);
            font-weight: 800;
            color: var(--sg-pink);
            margin-bottom: 0.5rem;
        }

        .stat-card h3 {
            font-size: 1rem;
            line-height: 1.35;
            margin-bottom: .55rem;
        }

        .stat-card p {
            line-height: 1.6;
        }
        
        .how-it-works-step {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1.25rem;
            background: rgba(255,255,255,.78);
            border: 1px solid rgba(36,50,56,.08);
            border-radius: 1.35rem;
            padding: 1.25rem;
            box-shadow: 0 16px 36px rgba(36,50,56,.06);
        }
        
        .step-number {
            width: 46px;
            height: 46px;
            background: linear-gradient(135deg, var(--sg-teal), var(--sg-green));
            border-radius: 16px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            margin-right: 1.05rem;
            flex-shrink: 0;
        }

        .how-it-works-step h3 {
            font-size: 1rem;
            line-height: 1.35;
        }

        .how-it-works-step p {
            font-size: .94rem;
            line-height: 1.7;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--sg-pink), var(--sg-orange));
            color: white;
            padding: 0.85rem 2rem;
            border-radius: 9999px;
            font-weight: 800;
            display: inline-block;
            text-decoration: none;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            box-shadow: 0 14px 30px rgba(245,120,139,.28);
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #df6275, #f59b3a);
            transform: translateY(-2px);
            box-shadow: 0 18px 38px rgba(245,120,139,.34);
        }
        
        .footer {
            background: var(--sg-ink);
            color: white;
            padding: 3rem 2rem;
        }
        
        .system-tech {
            background: linear-gradient(145deg, #fff, #fff7e8);
            border-radius: 1.35rem;
            padding: 1.65rem;
            border-left: 6px solid var(--sg-orange);
            box-shadow: 0 18px 44px rgba(36,50,56,.08);
        }

        .system-tech h3 {
            font-size: 1.05rem;
            line-height: 1.35;
        }

        .system-tech li {
            font-size: .95rem;
            line-height: 1.65;
        }

        section {
            position: relative;
        }

        section.bg-gray-50,
        section.bg-white {
            background:
                radial-gradient(circle at 10% 20%, rgba(255,174,86,.14), transparent 26%),
                radial-gradient(circle at 90% 10%, rgba(134,188,189,.16), transparent 24%),
                var(--sg-paper) !important;
        }

        .hero-section .bg-white {
            background: rgba(255,255,255,.94);
            border: 1px solid rgba(255,255,255,.45);
            border-radius: 1.45rem;
            box-shadow: 0 30px 70px rgba(0,0,0,.22);
            backdrop-filter: blur(10px);
            padding: 1.75rem !important;
            max-width: 430px;
            margin-left: auto;
        }

        .hero-section .bg-white h3 {
            font-size: 1.35rem;
            line-height: 1.3;
            margin-bottom: 1.35rem;
        }

        .hero-section .bg-white h3,
        .hero-section .bg-white h4 {
            color: var(--sg-ink);
        }

        .hero-section .bg-white h4 {
            font-size: .98rem;
            line-height: 1.35;
        }

        .hero-section .bg-white p {
            color: var(--sg-muted);
            font-size: .86rem;
            line-height: 1.55;
        }

        .hero-section .bg-white .space-y-4 > div {
            padding: .75rem;
            border-radius: 1rem;
            background: rgba(255,250,240,.62);
            border: 1px solid rgba(36,50,56,.06);
        }

        a.bg-white {
            box-shadow: 0 14px 30px rgba(255,255,255,.22);
            transition: all .3s;
            padding: .48rem 1rem !important;
            font-size: .82rem !important;
            line-height: 1.1 !important;
            min-height: 0 !important;
            font-weight: 800 !important;
        }

        a.bg-white:hover {
            transform: translateY(-2px);
            background: #fff7e8;
        }

        .learn-more-btn {
            padding: .5rem 1rem !important;
            font-size: .8rem !important;
            border-radius: 999px !important;
            font-weight: 800 !important;
            letter-spacing: 0 !important;
        }

        /* SMALLER WELCOME BOXES */
        .hero-section .bg-white {
            width: min(100%, 800px) !important;
            max-width: 800px !important;
            padding: 1.2rem !important;
            border-radius: 1.35rem !important;
        }

        .hero-section .bg-white h3 {
            font-size: 1.25rem !important;
            margin-bottom: .9rem !important;
        }

        .hero-section .bg-white .space-y-4 {
            gap: .65rem !important;
        }

        .hero-section .bg-white .space-y-4 > div {
            padding: .65rem !important;
            border-radius: .9rem !important;
        }

        .feature-card,
        .stat-card,
        .system-tech {
            padding: 1.15rem !important;
            border-radius: 1.15rem !important;
        }

        .feature-card {
            min-height: 205px !important;
        }

        .feature-icon {
            width: 46px !important;
            height: 46px !important;
            border-radius: 14px !important;
            font-size: 1rem !important;
            margin-bottom: .9rem !important;
        }

        .feature-card h3,
        .stat-card h3,
        .system-tech h3,
        .how-it-works-step h3 {
            font-size: .95rem !important;
        }

        .feature-card p,
        .stat-card p,
        .system-tech li,
        .how-it-works-step p {
            font-size: .84rem !important;
            line-height: 1.5 !important;
        }

        .stat-number {
            font-size: 2.25rem !important;
        }

        .how-it-works-step {
            padding: .9rem !important;
            border-radius: 1.15rem !important;
            margin-bottom: .85rem !important;
        }

        .step-number {
            width: 38px !important;
            height: 38px !important;
            border-radius: 12px !important;
            font-size: .9rem !important;
        }

        /* FINAL AESTHETIC PASS */
        .hero-section .bg-white {
            border-radius: 2rem;
            padding: 2.2rem !important;
            width: min(100%, 980px);
            max-width: 980px;
            margin: 0 auto;
            background: linear-gradient(145deg, rgba(255,255,255,.97), rgba(255,248,236,.92));
            text-align: left;
        }

        .hero-section .md\:w-2\/5 {
            display: flex;
            justify-content: center;
        }

        .hero-section .bg-white h3 {
            text-align: center;
            font-size: clamp(1.35rem, 2.5vw, 1.9rem);
            margin-bottom: 1.6rem;
        }

        .hero-section .bg-white .space-y-4 {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1rem;
        }

        .hero-section .bg-white .space-y-4 > div {
            padding: 1rem;
            border-radius: 1.25rem;
            background: rgba(255,250,240,.78);
            border: 1px solid rgba(36,50,56,.07);
            border-bottom: 1px solid rgba(36,50,56,.07);
            gap: .75rem;
            box-shadow: 0 12px 28px rgba(36,50,56,.06);
            align-items: flex-start;
        }

        .hero-section .bg-white .space-y-4 > div:last-child {
            border-bottom: 1px solid rgba(36,50,56,.07);
            padding-bottom: 1rem;
        }

        .hero-section .bg-white h4 {
            font-size: .95rem;
            line-height: 1.35;
            margin-bottom: .25rem;
        }

        .hero-section .bg-white p {
            font-size: .82rem;
            line-height: 1.5;
        }

        .hero-section .text-\[\#708238\] {
            width: 30px;
            height: 30px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--sg-green), var(--sg-teal));
            color: var(--sg-ink) !important;
            margin-top: 0 !important;
            flex-shrink: 0;
        }

        .feature-card {
            text-align: left;
            min-height: 0;
            padding: 2.15rem;
            border-radius: 2rem;
            background: linear-gradient(145deg, rgba(255,255,255,.98), rgba(255,248,236,.88));
            border-color: rgba(36,50,56,.07);
        }

        .feature-card::before {
            left: 28px;
            right: auto;
            width: 72px;
            height: 6px;
        }

        .feature-icon {
            margin: 0 0 1.35rem;
            width: 58px;
            height: 58px;
            border-radius: 20px;
            font-size: 1.35rem;
        }

        .feature-card h3 {
            font-size: 1.22rem;
            line-height: 1.25;
            margin-bottom: .9rem;
            color: var(--sg-ink) !important;
        }

        .feature-card p {
            font-size: .96rem;
            color: var(--sg-muted);
        }

        .stat-card {
            text-align: left;
            border-radius: 2rem;
            padding: 2.15rem;
            background: rgba(255,255,255,.96);
        }

        .stat-number {
            font-size: clamp(2.7rem, 5vw, 4rem);
            line-height: 1;
            color: var(--sg-ink);
        }

        .stat-number::after {
            content: "";
            display: block;
            width: 54px;
            height: 5px;
            margin-top: 12px;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--sg-pink), var(--sg-orange));
        }

        .how-it-works-step {
            background: rgba(255,255,255,.86);
            border-radius: 1.75rem;
            padding: 1.55rem;
            align-items: flex-start;
            border: 1px solid rgba(36,50,56,.07);
        }

        .step-number {
            border-radius: 18px;
            background: linear-gradient(135deg, var(--sg-pink), var(--sg-orange));
            box-shadow: 0 12px 26px rgba(245,120,139,.22);
        }

        .system-tech {
            border-left: 0;
            border-top: 6px solid var(--sg-orange);
            border-radius: 2rem;
            padding: 2.1rem;
            background: rgba(255,255,255,.95);
        }

        .system-tech h3 i,
        .system-tech li i {
            color: var(--sg-pink) !important;
        }

        section .text-center.mb-12 h2 {
            font-size: clamp(2rem, 4vw, 3rem);
            line-height: 1.05;
            color: var(--sg-ink);
        }

        section .text-center.mb-12 p {
            line-height: 1.75;
            font-size: .94rem;
        }

        @media (max-width: 768px) {
            .header-nav {
                position: relative;
                flex-wrap: wrap;
                gap: 1rem;
            }

            .hero-section {
                padding-top: 4rem;
            }

            .hero-section .bg-white .space-y-4 {
                grid-template-columns: 1fr;
            }

            .hero-section .bg-white {
                padding: 1.35rem !important;
            }
        }

        /* ORGANIZED WELCOME LAYOUT PASS */
        .header-nav {
            padding: .9rem clamp(1rem, 4vw, 3rem);
        }

        .header-nav > .flex:first-child {
            gap: clamp(1rem, 3vw, 2.25rem);
        }

        .header-nav > .flex:first-child > div:first-child {
            margin-right: 0 !important;
            line-height: 1.15;
        }

        .hero-section {
            min-height: 88vh;
            padding: 7.25rem clamp(1.25rem, 4vw, 3rem) 5.5rem;
        }

        .hero-section .max-w-6xl {
            width: 100%;
        }

        .hero-section .md\:flex {
            width: 100%;
            display: grid;
            grid-template-columns: minmax(0, 1.08fr) minmax(360px, .92fr);
            gap: clamp(2rem, 5vw, 4.75rem);
            align-items: center;
        }

        .hero-section .md\:w-1\/2,
        .hero-section .md\:w-2\/5 {
            width: auto !important;
            margin: 0 !important;
        }

        .hero-section .md\:w-1\/2 {
            max-width: 680px;
        }

        .hero-section h1 {
            max-width: 680px;
            margin-bottom: 1.35rem !important;
            font-size: clamp(2.65rem, 5.2vw, 5rem);
            line-height: 1;
        }

        .hero-section p {
            max-width: 610px;
            margin-bottom: 1.8rem !important;
            font-size: 1rem !important;
            line-height: 1.75;
        }

        .ai-badge {
            margin-left: .75rem;
            transform: translateY(-.35rem);
        }

        .hero-section .md\:w-2\/5 {
            justify-content: flex-end;
        }

        .hero-section .bg-white {
            width: 100% !important;
            max-width: 520px !important;
            margin: 0 !important;
            padding: 1.6rem !important;
            border-radius: 1.6rem !important;
            box-shadow: 0 24px 60px rgba(0,0,0,.2);
        }

        .hero-section .bg-white h3 {
            text-align: left;
            font-size: 1.35rem !important;
            margin-bottom: 1rem !important;
        }

        .hero-section .bg-white .space-y-4 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: .85rem !important;
        }

        .hero-section .bg-white .space-y-4 > div {
            min-height: 138px;
            padding: .95rem !important;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: .65rem;
        }

        .hero-section .bg-white .space-y-4 > div > div:last-child {
            min-width: 0;
        }

        .hero-section .text-\[\#708238\] {
            margin-right: 0 !important;
        }

        .hero-section .bg-white h4 {
            font-size: .92rem !important;
            margin: 0 0 .25rem;
        }

        .hero-section .bg-white p {
            max-width: none;
            margin: 0 !important;
            font-size: .8rem !important;
            line-height: 1.45;
        }

        .btn-primary,
        .learn-more-btn {
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        section.py-16 {
            padding-top: 4.75rem;
            padding-bottom: 4.75rem;
        }

        section .max-w-6xl {
            width: min(100% - 2rem, 1120px);
        }

        section .text-center.mb-12 {
            max-width: 720px;
            margin-left: auto;
            margin-right: auto;
            margin-bottom: 2.4rem;
        }

        section .text-center.mb-12 h2 {
            font-size: clamp(1.8rem, 3.2vw, 2.7rem);
            margin-bottom: .8rem;
        }

        section .text-center.mb-12 p {
            max-width: 640px;
            margin-left: auto;
            margin-right: auto;
        }

        .feature-card,
        .stat-card,
        .system-tech {
            height: 100%;
            padding: 1.65rem !important;
            border-radius: 1.35rem !important;
        }

        .feature-card {
            min-height: 245px !important;
            display: flex;
            flex-direction: column;
        }

        .feature-icon {
            width: 52px !important;
            height: 52px !important;
            border-radius: 16px !important;
            margin-bottom: 1.05rem !important;
        }

        .feature-card h3 {
            font-size: 1.05rem !important;
            min-height: 2.55rem;
            margin-bottom: .65rem !important;
        }

        .feature-card p {
            font-size: .9rem !important;
            line-height: 1.62 !important;
        }

        #features .grid {
            align-items: stretch;
        }

        #features .grid.md\:grid-cols-2 {
            max-width: 760px;
            margin-left: auto;
            margin-right: auto;
        }

        .stat-card {
            min-height: 210px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .stat-number {
            font-size: clamp(2.35rem, 4vw, 3.4rem) !important;
        }

        #about .max-w-3xl {
            max-width: 860px;
        }

        .how-it-works-step {
            min-height: 128px;
            padding: 1.25rem !important;
            margin-bottom: 1rem !important;
        }

        .step-number {
            width: 44px !important;
            height: 44px !important;
        }

        .system-tech {
            min-height: 220px;
        }

        .footer .max-w-6xl {
            width: min(100% - 2rem, 1120px);
        }

        @media (max-width: 900px) {
            .hero-section {
                min-height: auto;
                padding-top: 4rem;
            }

            .hero-section .md\:flex {
                grid-template-columns: 1fr;
            }

            .hero-section .md\:w-1\/2 {
                max-width: none;
            }

            .hero-section .md\:w-2\/5 {
                justify-content: center;
            }
        }

        @media (max-width: 640px) {
            .hero-section .bg-white .space-y-4 {
                grid-template-columns: 1fr;
            }

            .hero-section .bg-white .space-y-4 > div,
            .feature-card,
            .stat-card,
            .system-tech,
            .how-it-works-step {
                min-height: 0 !important;
            }

            .hero-section h1 {
                font-size: 2.35rem;
            }

            .ai-badge {
                margin: .65rem 0 0;
                transform: none;
            }
        }

        /* FINAL HERO CARD SIZING */
        .hero-section .max-w-6xl > .md\:flex {
            display: grid;
            grid-template-columns: minmax(0, 1.08fr) minmax(360px, .92fr);
            align-items: center;
        }

        .hero-section .md\:w-2\/5 {
            justify-content: center;
            width: auto !important;
        }

        .hero-section .key-features-card {
            width: min(100%, 460px) !important;
            max-width: 460px !important;
            padding: 1.3rem !important;
            border-radius: 1.25rem !important;
            box-shadow: 0 20px 48px rgba(0,0,0,.18);
        }

        .hero-section .key-features-card h3 {
            text-align: center;
            font-size: 1.15rem !important;
            margin-bottom: .85rem !important;
        }

        .hero-section .key-features-card .space-y-4 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: .65rem !important;
        }

        .hero-section .key-features-card .space-y-4 > div {
            min-height: 112px;
            padding: .78rem !important;
            border-radius: .85rem !important;
            gap: .48rem;
            box-shadow: none;
        }

        .hero-section .text-\[\#708238\] {
            width: 26px;
            height: 26px;
            font-size: .78rem;
        }

        .hero-section .key-features-card h4 {
            font-size: .84rem !important;
            line-height: 1.3;
        }

        .hero-section .key-features-card p {
            font-size: .74rem !important;
            line-height: 1.4;
        }

        .hero-section .learn-more-btn {
            width: auto !important;
            max-width: none !important;
            height: 34px !important;
            min-height: 34px !important;
            padding: .4rem .85rem !important;
            font-size: .76rem !important;
            margin: 0 !important;
            border-radius: 999px !important;
            background: #fff !important;
            box-shadow: 0 8px 18px rgba(255,255,255,.18);
        }

        @media (max-width: 900px) {
            .hero-section .max-w-6xl > .md\:flex {
                grid-template-columns: 1fr;
            }

            .hero-section .md\:w-2\/5 {
                width: 100% !important;
            }
        }

        @media (max-width: 640px) {
            .hero-section .key-features-card .space-y-4 {
                grid-template-columns: 1fr;
            }

            .hero-section .key-features-card .space-y-4 > div {
                min-height: 0;
            }
        }
    </style>
</head>

<body class="antialiased">

<!-- HEADER NAVIGATION -->
<header class="header-nav flex justify-between items-center">
    <div class="flex items-center">
        <div style="font-size: 1.5rem; font-weight: 700; margin-right: 2rem;">
            Smart Grocery Planner
        </div>
        
        <nav class="nav-links hidden md:flex">
            <a href="#home" class="text-white">Home</a>
            

            <a href="#about" class="text-white">About</a>
            
        </nav>
    </div>
    
    {{-- LOGIN / REGISTER (ASAL) --}}
    @if (Route::has('login'))
        <div>
            @auth
                <a href="{{ url('/dashboard') }}" class="text-white font-semibold">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="text-white font-semibold">
                    Log in
                </a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="text-white font-semibold" style="margin-left:15px;">
                        Register
                    </a>
                @endif
            @endauth
        </div>
    @endif
</header>

<!-- HERO SECTION -->
<section id="home" class="hero-section">
    <div class="max-w-6xl mx-auto">
        <div class="md:flex items-center justify-between">
            <div class="md:w-1/2 mb-10 md:mb-0">
                <h1 class="text-4xl md:text-5xl font-bold mb-6">
                    Smart Grocery Planner & Waste Reduction
                    <span class="ai-badge">AI-Powered</span>
                </h1>
                
                <p class="text-xl mb-8 opacity-90">
                    An intelligent web application that helps households manage groceries efficiently, 
                    reduce food waste, and receive personalized recipe recommendations using AI technology.
                </p>
                
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('register') }}" class="btn-primary">
                        Get Started Free
                    </a>
                    <a href="#features" class="learn-more-btn bg-white text-gray-900 px-6 py-3 rounded-full font-semibold">
                        Learn More
                    </a>
                </div>
            </div>
            
            <div class="md:w-2/5">
                <div class="key-features-card bg-white rounded-2xl shadow-2xl p-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6 text-center">
                        Key System Features
                    </h3>
                    
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="text-[#708238] mr-3 mt-1">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">AI Ingredient Recognition</h4>
                                <p class="text-sm text-gray-600">Scan ingredients with image recognition</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="text-[#708238] mr-3 mt-1">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Real-time Inventory Tracking</h4>
                                <p class="text-sm text-gray-600">Monitor stock levels and expiry dates</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="text-[#708238] mr-3 mt-1">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Smart Recipe Suggestions</h4>
                                <p class="text-sm text-gray-600">Personalized meals based on available ingredients</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="text-[#708238] mr-3 mt-1">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Expiry Date Alerts</h4>
                                <p class="text-sm text-gray-600">Get notified before food goes bad</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FEATURES SECTION -->
<section id="features" class="py-16 bg-gray-50">
    <div class="max-w-6xl mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">
                Core Features & Capabilities
            </h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                Based on the thesis "Smart Grocery Planner and Waste Reduction Through an AI-Powered Web Application" 
                by Puteri Noor Tassnim Binti Abdul Mu'iz
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h3 class="font-bold text-xl text-gray-900 mb-3">
                    Grocery Planning
                </h3>
                <p class="text-gray-600">
                    Plan and organize grocery shopping effectively with intelligent lists 
                    that consider your inventory and consumption patterns.
                </p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-box-open"></i>
                </div>
                <h3 class="font-bold text-xl text-gray-900 mb-3">
                    Ingredient Management
                </h3>
                <p class="text-gray-600">
                    Track ingredients in real-time, reduce food waste, and monitor 
                    expiry dates with automated alerts.
                </p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-robot"></i>
                </div>
                <h3 class="font-bold text-xl text-gray-900 mb-3">
                    AI Recipe Recommendations
                </h3>
                <p class="text-gray-600">
                    Receive personalized recipe suggestions based on available 
                    ingredients, dietary preferences, and nutritional needs.
                </p>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-camera"></i>
                </div>
                <h3 class="font-bold text-xl text-gray-900 mb-3">
                    Ingredient Image Scanning
                </h3>
                <p class="text-gray-600">
                    Upload images of ingredients for AI-powered identification and 
                    automatic inventory updates.
                </p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-bell"></i>
                </div>
                <h3 class="font-bold text-xl text-gray-900 mb-3">
                    Intelligent Expiry Monitoring
                </h3>
                <p class="text-gray-600">
                    Get proactive alerts for items nearing expiration to prevent 
                    food waste and save money.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- STATISTICS SECTION -->
<section class="py-16" style="background: linear-gradient(135deg,#243238,#F5788B,#FFAE56);">
    <div class="max-w-6xl mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-white mb-4">
                Addressing the Food Waste Crisis
            </h2>
            <p class="text-white opacity-90 max-w-2xl mx-auto">
                Our system directly tackles key issues identified in household food waste research
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="stat-card">
                <div class="stat-number">1.05B</div>
                <h3 class="font-semibold text-gray-900 mb-2">Tonnes of Food Wasted Yearly</h3>
                <p class="text-gray-600 text-sm">
                    Globally, according to UNEP 
                </p>
            </div>
            
            <div class="stat-card">
                <div class="stat-number">38%</div>
                <h3 class="font-semibold text-gray-900 mb-2">From Households in Malaysia</h3>
                <p class="text-gray-600 text-sm">
                    Domestic sector contribution to food waste
                </p>
            </div>
            
            <div class="stat-card">
                <div class="stat-number">60%</div>
                <h3 class="font-semibold text-gray-900 mb-2">Reduction Potential</h3>
                <p class="text-gray-600 text-sm">
                    With proper planning and tracking systems
                </p>
            </div>
        </div>
    </div>
</section>

<!-- HOW IT WORKS -->
<section id="about" class="py-16 bg-white">
    <div class="max-w-6xl mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">
                How It Works
            </h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                Simple steps to smarter grocery management and reduced food waste
            </p>
        </div>
        
        <div class="max-w-3xl mx-auto">
            <div class="how-it-works-step">
                <div class="step-number">1</div>
                <div>
                    <h3 class="font-bold text-lg text-gray-900 mb-2">Add Your Ingredients</h3>
                    <p class="text-gray-600">
                        Manually enter items or use our AI image recognition to scan 
                        ingredients and automatically populate your inventory.
                    </p>
                </div>
            </div>
            
            <div class="how-it-works-step">
                <div class="step-number">2</div>
                <div>
                    <h3 class="font-bold text-lg text-gray-900 mb-2">Track & Monitor</h3>
                    <p class="text-gray-600">
                        The system tracks expiry dates, quantities, and consumption patterns. 
                        Receive alerts before items expire.
                    </p>
                </div>
            </div>
            
            <div class="how-it-works-step">
                <div class="step-number">3</div>
                <div>
                    <h3 class="font-bold text-lg text-gray-900 mb-2">Get Smart Recommendations</h3>
                    <p class="text-gray-600">
                        Receive personalized recipe suggestions based on what you have, 
                        reducing the need for additional purchases.
                    </p>
                </div>
            </div>
            
            <div class="how-it-works-step">
                <div class="step-number">4</div>
                <div>
                    <h3 class="font-bold text-lg text-gray-900 mb-2">Plan & Shop Smarter</h3>
                    <p class="text-gray-600">
                        Generate optimized shopping lists that consider your inventory, 
                        planned meals, and consumption history.
                    </p>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-12">
            <a href="{{ route('register') }}" class="btn-primary px-8 py-3 text-lg">
                Start Reducing Food Waste Today
            </a>
        </div>
    </div>
</section>

<!-- TECHNOLOGY STACK -->
<section class="py-16 bg-gray-50">
    <div class="max-w-6xl mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">
                Technology Stack
            </h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                Built with modern technologies as outlined in the thesis methodology
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="system-tech">
                <h3 class="font-bold text-lg text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-server mr-2 text-[#708238]"></i>
                    Backend & Database
                </h3>
                <ul class="space-y-2">
                    <li class="flex items-center">
                        <i class="fas fa-check text-[#708238] mr-2"></i>
                        <span>Laravel PHP Framework</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-[#708238] mr-2"></i>
                        <span>MySQL Database</span>
                    </li>
                    
                </ul>
            </div>
            
            <div class="system-tech">
                <h3 class="font-bold text-lg text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-brain mr-2 text-[#708238]"></i>
                    AI & Machine Learning
                </h3>
                <ul class="space-y-2">
                    <li class="flex items-center">
                        <i class="fas fa-check text-[#708238] mr-2"></i>
                        <span>Computer Vision for Image Recognition</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-[#708238] mr-2"></i>
                        <span>Recommendation Algorithms</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-[#708238] mr-2"></i>
                        <span>Predictive Analytics for Expiry Tracking</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="max-w-6xl mx-auto">
        <div class="md:flex justify-between items-start">
            <div class="mb-8 md:mb-0">
                <div class="text-2xl font-bold mb-4">Smart Grocery Planner</div>
                <p class="text-gray-300 max-w-md">
                    An AI-powered web application for efficient grocery management 
                    and food waste reduction, developed as part of a Netcentric Computing thesis.
                </p>
            </div>
            
            <div class="grid grid-cols-2 gap-8">
                <div>
                    <h4 class="font-bold text-white mb-4">Thesis Info</h4>
                    <ul class="space-y-2">
                        <li><span class="text-gray-300">Author: Puteri Noor Tassnim</span></li>
                        <li><span class="text-gray-300">University: UiTM</span></li>
                        
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-bold text-white mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-300 hover:text-white">Features</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">Methodology</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">Research</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">Contact</a></li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
            <p>
                Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }}) | 
                Smart Grocery Planner and Waste Reduction Through an AI-Powered Web Application
            </p>
            <p class="mt-2">&copy; 2026 Puteri Noor Tassnim Binti Abdul Mu'iz. All rights reserved.</p>
        </div>
    </div>
</footer>
</body>
</html>


