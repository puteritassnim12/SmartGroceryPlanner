<style>
    @import url('https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap');

    :root {
        --sg-rose: #BA5A5A;
        --sg-pink: #F5788B;
        --sg-orange: #FFAE56;
        --sg-yellow: #F7E49B;
        --sg-green: #A4CE8B;
        --sg-teal: #86BCBD;
        --sg-ink: #243238;
        --sg-muted: #66757b;
        --sg-paper: #fffaf0;
        --sg-line: rgba(36, 50, 56, .09);
        --sg-glass: rgba(255, 255, 255, .68);
        --sg-shadow: 0 20px 50px rgba(36, 50, 56, .075);
        --sg-shadow-hover: 0 28px 64px rgba(36, 50, 56, .12);
        --sg-font: "Plus Jakarta Sans", Figtree, system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
        --sg-veg-photo: url('https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&auto=format&fit=crop&w=1400&q=80');
        --sg-veg-pattern: url('https://images.unsplash.com/photo-1542838132-92c53300491e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80');
    }

    html {
        scroll-behavior: smooth;
    }

    body,
    body.bg-gray-100,
    body.bg-gray-50 {
        background:
            linear-gradient(180deg, rgba(255, 250, 240, .82), rgba(255, 250, 240, .94)),
            var(--sg-veg-pattern) center / cover fixed,
            radial-gradient(circle at 18% 12%, rgba(245, 120, 139, .18) 0 2px, transparent 2px 34px),
            radial-gradient(circle at 76% 18%, rgba(255, 174, 86, .18) 0 2px, transparent 2px 36px),
            radial-gradient(circle at 14% 18%, rgba(164, 206, 139, .24) 0 2px, transparent 2px 34px),
            radial-gradient(circle at 82% 24%, rgba(134, 188, 189, .20) 0 2px, transparent 2px 38px),
            linear-gradient(135deg, rgba(255,255,255,.20) 25%, transparent 25%) 0 0 / 38px 38px,
            linear-gradient(180deg, rgba(255, 174, 86, .15), rgba(255, 250, 240, .82) 34%, rgba(134, 188, 189, .18)),
            var(--sg-paper) !important;
        color: var(--sg-ink);
        font-family: var(--sg-font);
    }

    main {
        width: 100%;
        max-width: 1180px;
        margin: 0 auto;
        padding: 30px 24px 48px !important;
    }

    main > h1,
    main h1.text-3xl,
    main h1.text-2xl,
    main h2.text-2xl {
        color: var(--sg-ink) !important;
        font-weight: 800 !important;
        letter-spacing: 0 !important;
        font-family: var(--sg-font);
    }

    main > h1,
    main h1.text-3xl,
    main h1.text-2xl {
        font-size: clamp(2rem, 4vw, 3.35rem) !important;
        line-height: 1.02 !important;
        margin-bottom: 1rem !important;
    }

    main > h1::after,
    main h1.text-3xl::after,
    main h1.text-2xl::after {
        content: "";
        display: block;
        width: 96px;
        height: 5px;
        margin-top: 14px;
        border-radius: 999px;
        background: linear-gradient(90deg, var(--sg-pink), var(--sg-orange), var(--sg-green), var(--sg-teal));
    }

    main .bg-white,
    main .rounded-xl.shadow,
    main .rounded-2xl.shadow,
    main .rounded-3xl.shadow-md,
    .dashboard-card,
    main form.bg-white,
    main div.bg-white {
        background:
            linear-gradient(145deg, rgba(255, 255, 255, .96) 0%, rgba(255, 250, 240, .91) 68%, rgba(255, 245, 229, .86) 100%) !important;
        border: 1px solid rgba(255, 255, 255, .86) !important;
        box-shadow: 0 24px 58px rgba(36, 50, 56, .10) !important;
        backdrop-filter: blur(10px);
        position: relative;
        overflow: hidden;
    }

    main .bg-white::before,
    main .rounded-xl.shadow::before,
    main .rounded-2xl.shadow::before,
    main .rounded-3xl.shadow-md::before,
    main form.bg-white::before,
    main div.bg-white::before {
        content: "";
        position: absolute;
        inset: 0 auto 0 0;
        width: 9px;
        border-radius: inherit;
        background: linear-gradient(180deg, var(--sg-pink), var(--sg-orange), var(--sg-green), var(--sg-teal));
        opacity: .88;
    }

    main .bg-white::after,
    main .rounded-xl.shadow::after,
    main .rounded-2xl.shadow::after,
    main .rounded-3xl.shadow-md::after,
    main form.bg-white::after,
    main div.bg-white::after {
        content: none;
    }

    main .bg-white > *,
    main form.bg-white > *,
    main div.bg-white > *,
    main .rounded-xl.shadow > *,
    main .rounded-2xl.shadow > *,
    main .rounded-3xl.shadow-md > * {
        position: relative;
        z-index: 1;
    }

    main .bg-white:hover,
    main .rounded-xl.shadow:hover,
    main .rounded-2xl.shadow:hover {
        box-shadow: var(--sg-shadow-hover) !important;
        transform: translateY(-2px);
    }

    main .rounded-xl,
    main .rounded-2xl,
    main .rounded-3xl {
        border-radius: 28px !important;
    }

    table {
        border-collapse: separate !important;
        border-spacing: 0 !important;
        overflow: hidden;
        width: 100%;
        margin-left: auto;
        margin-right: auto;
        background: transparent !important;
    }

    thead,
    .bg-gray-100,
    .bg-gray-200,
    .bg-gray-50 {
        background: rgba(134, 188, 189, .14) !important;
    }

    th {
        color: var(--sg-ink) !important;
        font-size: 12px !important;
        font-weight: 900 !important;
        letter-spacing: .04em;
        text-transform: uppercase;
    }

    td {
        color: var(--sg-muted);
    }

    tbody tr {
        transition: background .2s ease, transform .2s ease;
    }

    tbody tr:hover {
        background: rgba(247, 228, 155, .22) !important;
    }

    main table thead th:first-child {
        border-top-left-radius: 18px;
    }

    main table thead th:last-child {
        border-top-right-radius: 18px;
    }

    main table tbody tr:last-child td:first-child {
        border-bottom-left-radius: 18px;
    }

    main table tbody tr:last-child td:last-child {
        border-bottom-right-radius: 18px;
    }

    input,
    select,
    textarea {
        border: 1px solid var(--sg-line) !important;
        border-radius: 14px !important;
        background: rgba(255, 255, 255, .92) !important;
        color: var(--sg-ink) !important;
        outline: none !important;
        transition: border-color .2s ease, box-shadow .2s ease;
        font-family: var(--sg-font);
    }

    input[type="file"] {
        border-radius: 10px !important;
        padding: 10px !important;
        background: rgba(255, 255, 255, .92) !important;
    }

    input[type="file"]::file-selector-button {
        border: 0;
        border-radius: 8px;
        background: linear-gradient(135deg, var(--sg-orange), var(--sg-yellow));
        color: var(--sg-ink);
        font-weight: 800;
        padding: 10px 14px;
        margin-right: 12px;
        cursor: pointer;
        box-shadow: 0 8px 18px rgba(36, 50, 56, .10);
    }

    input:focus,
    select:focus,
    textarea:focus {
        border-color: var(--sg-teal) !important;
        box-shadow: 0 0 0 4px rgba(134, 188, 189, .22) !important;
    }

    button,
    a[class*="bg-"],
    .btn-blue,
    .btn-green,
    .btn-yellow,
    .btn-red,
    .btn-gray {
        border-radius: 999px !important;
        font-weight: 800 !important;
        box-shadow: 0 12px 24px rgba(36, 50, 56, .12);
        transition: transform .22s ease, box-shadow .22s ease, background .22s ease;
    }

    button:hover,
    a[class*="bg-"]:hover,
    .btn-blue:hover,
    .btn-green:hover,
    .btn-yellow:hover,
    .btn-red:hover,
    .btn-gray:hover {
        transform: translateY(-1px);
        box-shadow: 0 16px 32px rgba(36, 50, 56, .16);
    }

    button:disabled,
    button[disabled] {
        opacity: .55 !important;
        cursor: not-allowed !important;
        transform: none !important;
    }

    .bg-blue-600,
    .bg-blue-500,
    .bg-purple-600,
    .btn-blue {
        background: linear-gradient(135deg, var(--sg-teal), #bde2d8) !important;
        color: var(--sg-ink) !important;
    }

    .bg-blue-700,
    .hover\:bg-blue-700:hover,
    .hover\:bg-blue-600:hover,
    .hover\:bg-purple-700:hover,
    .btn-blue:hover {
        background: #76aaab !important;
        color: var(--sg-ink) !important;
    }

    .bg-\[\#708238\],
    .btn-green,
    .bg-green-600 {
        background: linear-gradient(135deg, var(--sg-green), #d5ebb5) !important;
        color: var(--sg-ink) !important;
    }

    .hover\:bg-\[\#556b2f\]:hover,
    .btn-green:hover,
    .hover\:bg-green-700:hover {
        background: #91bd77 !important;
        color: var(--sg-ink) !important;
    }

    .bg-yellow-500,
    .bg-yellow-600,
    .btn-yellow {
        background: linear-gradient(135deg, var(--sg-orange), var(--sg-yellow)) !important;
        color: var(--sg-ink) !important;
    }

    .hover\:bg-yellow-600:hover,
    .hover\:bg-yellow-700:hover,
    .btn-yellow:hover {
        background: #f59b3a !important;
        color: var(--sg-ink) !important;
    }

    .bg-red-500,
    .bg-red-600,
    .btn-red {
        background: linear-gradient(135deg, var(--sg-pink), #ff9aa8) !important;
        color: white !important;
    }

    .hover\:bg-red-600:hover,
    .hover\:bg-red-700:hover,
    .btn-red:hover {
        background: #df6275 !important;
        color: white !important;
    }

    .bg-gray-600,
    .bg-gray-500,
    .bg-black,
    .btn-gray {
        background: var(--sg-ink) !important;
        color: white !important;
    }

    .hover\:bg-gray-700:hover,
    .hover\:bg-gray-600:hover,
    .hover\:bg-black:hover,
    .btn-gray:hover {
        background: #34464d !important;
        color: white !important;
    }

    .text-\[\#708238\],
    .text-\[\#556b2f\] {
        color: #477338 !important;
    }

    .text-red-600,
    .text-red-700,
    .text-red-500 {
        color: var(--sg-pink) !important;
    }

    .text-blue-600,
    .text-blue-700,
    .text-purple-600,
    .text-purple-700 {
        color: #3d7274 !important;
    }

    .text-yellow-600,
    .text-yellow-800 {
        color: #9a5f20 !important;
    }

    .bg-red-100,
    .bg-red-50 {
        background: rgba(245, 120, 139, .13) !important;
        border-color: rgba(245, 120, 139, .24) !important;
    }

    .bg-\[\#f7f8ed\],
    .bg-\[\#eef1d0\],
    .bg-yellow-50,
    .bg-blue-50,
    .bg-indigo-50 {
        background: rgba(247, 228, 155, .34) !important;
        border-color: rgba(247, 228, 155, .70) !important;
    }

    .border-indigo-200,
    .border-yellow-200,
    .border-blue-200 {
        border-color: rgba(134, 188, 189, .28) !important;
    }

    .text-indigo-900 {
        color: var(--sg-ink) !important;
    }

    .ingredient-btn,
    span.rounded-full,
    .card-badge {
        border-radius: 999px !important;
    }

    .ingredient-btn {
        background: rgba(134, 188, 189, .16) !important;
        color: var(--sg-ink) !important;
        border: 1px solid rgba(134, 188, 189, .30) !important;
        font-weight: 800 !important;
    }

    .ingredient-btn.bg-\[\#8a9a3a\],
    .ingredient-btn.text-white {
        background: var(--sg-green) !important;
        color: var(--sg-ink) !important;
    }

    .space-y-4 > *,
    .space-y-6 > * {
        border-color: var(--sg-line);
    }

    .page-hero {
        background: transparent !important;
        border: 0 !important;
        border-radius: 0;
        padding: 0;
        box-shadow: none !important;
        margin-bottom: 24px;
        position: relative;
        overflow: visible;
        text-align: center;
    }

    .page-hero h1::after,
    .page-hero h2::after,
    main > h1::after {
        margin-left: auto;
        margin-right: auto;
    }

    .table-shell {
        width: min(100%, 1080px);
        margin-left: auto;
        margin-right: auto;
        overflow-x: auto;
        padding: 24px !important;
        background:
            linear-gradient(145deg, rgba(255, 255, 255, .96) 0%, rgba(255, 250, 240, .91) 68%, rgba(255, 245, 229, .86) 100%) !important;
    }

    .inventory-table {
        border-spacing: 0 12px !important;
    }

    .inventory-table thead {
        background: transparent !important;
    }

    .inventory-table thead th {
        background: rgba(255, 174, 86, .15) !important;
        padding-top: 14px !important;
        padding-bottom: 14px !important;
    }

    .inventory-table tbody tr {
        background:
            linear-gradient(90deg, rgba(255, 255, 255, .90), rgba(255, 250, 240, .72)) !important;
        box-shadow: 0 12px 30px rgba(36, 50, 56, .055);
    }

    .inventory-table tbody tr:hover {
        transform: translateY(-2px);
        background: rgba(255, 255, 255, .96) !important;
        box-shadow: 0 16px 34px rgba(36, 50, 56, .10);
    }

    .inventory-table tbody td {
        border-top: 1px solid var(--sg-line);
        border-bottom: 1px solid var(--sg-line);
        padding-top: 18px !important;
        padding-bottom: 18px !important;
    }

    .inventory-table tbody td:first-child {
        border-left: 1px solid var(--sg-line);
        border-top-left-radius: 18px;
        border-bottom-left-radius: 18px;
    }

    .inventory-table tbody td:last-child {
        border-right: 1px solid var(--sg-line);
        border-top-right-radius: 18px;
        border-bottom-right-radius: 18px;
    }

    .inventory-table .bg-red-100 {
        background: rgba(245, 120, 139, .12) !important;
    }

    .page-hero::before {
        content: none;
    }

    @media (max-width: 768px) {
        main {
            padding: 22px 14px 36px !important;
        }

        main > h1,
        main h1.text-3xl {
            font-size: 2rem !important;
        }

        .flex.items-center.justify-between,
        .flex.justify-between,
        .flex.gap-4,
        .flex.gap-3 {
            flex-wrap: wrap;
        }

        table {
            font-size: 13px;
        }
    }
</style>
