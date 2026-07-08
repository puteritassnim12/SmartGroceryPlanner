<style>
    @import url('https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap');

    :root {
        --sg-pink: #F5788B;
        --sg-orange: #FFAE56;
        --sg-yellow: #F7E49B;
        --sg-green: #A4CE8B;
        --sg-teal: #86BCBD;
        --sg-ink: #243238;
        --sg-muted: #66757b;
        --sg-paper: #fffaf0;
        --sg-line: rgba(36, 50, 56, .09);
    }

    body,
    body.bg-gray-100 {
        background:
            linear-gradient(180deg, rgba(255, 250, 240, .86), rgba(255, 250, 240, .95)),
            url('https://images.unsplash.com/photo-1542838132-92c53300491e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1400&q=80') center / cover fixed,
            var(--sg-paper) !important;
        color: var(--sg-ink);
        font-family: "Plus Jakarta Sans", Figtree, system-ui, sans-serif;
    }

    main {
        width: 100%;
        max-width: 1180px;
        margin: 0 auto;
        padding: 30px 24px 48px !important;
    }

    main h1 {
        font-size: clamp(2rem, 4vw, 3.2rem) !important;
        line-height: 1.05 !important;
        font-weight: 800 !important;
        color: var(--sg-ink) !important;
        letter-spacing: 0 !important;
    }

    main h1::after {
        content: "";
        display: block;
        width: 96px;
        height: 5px;
        margin-top: 14px;
        border-radius: 999px;
        background: linear-gradient(90deg, var(--sg-pink), var(--sg-orange), var(--sg-green), var(--sg-teal));
    }

    main h2 {
        color: var(--sg-ink) !important;
        font-weight: 800 !important;
    }

    main p {
        color: var(--sg-muted);
    }

    main .bg-white,
    main section.bg-white,
    main div.bg-white,
    main .rounded-2xl.bg-white,
    main .rounded-3xl.bg-white {
        background: linear-gradient(145deg, rgba(255,255,255,.96), rgba(255,248,236,.90)) !important;
        border: 1px solid rgba(255,255,255,.82) !important;
        border-radius: 28px !important;
        box-shadow: 0 22px 54px rgba(36, 50, 56, .09) !important;
        backdrop-filter: blur(12px);
        position: relative;
        overflow: hidden;
    }

    main .bg-white::before,
    main section.bg-white::before,
    main div.bg-white::before {
        content: "";
        position: absolute;
        inset: 0 auto 0 0;
        width: 8px;
        background: linear-gradient(180deg, var(--sg-pink), var(--sg-orange), var(--sg-green), var(--sg-teal));
        opacity: .86;
    }

    main .bg-white > *,
    main section.bg-white > *,
    main div.bg-white > * {
        position: relative;
        z-index: 1;
    }

    table {
        border-collapse: separate !important;
        border-spacing: 0 !important;
        width: 100%;
        overflow: hidden;
    }

    thead,
    .bg-gray-100 {
        background: rgba(255, 174, 86, .16) !important;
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

    tbody tr:hover {
        background: rgba(255, 174, 86, .10) !important;
    }

    input,
    select,
    textarea {
        border: 1px solid var(--sg-line) !important;
        border-radius: 14px !important;
        background: rgba(255, 255, 255, .92) !important;
        color: var(--sg-ink) !important;
        outline: none !important;
    }

    input:focus,
    select:focus,
    textarea:focus {
        border-color: var(--sg-orange) !important;
        box-shadow: 0 0 0 4px rgba(255, 174, 86, .22) !important;
    }

    button,
    a[class*="bg-"] {
        border-radius: 999px !important;
        font-weight: 800 !important;
        transition: all .22s ease;
    }

    button:hover,
    a[class*="bg-"]:hover {
        transform: translateY(-1px);
    }

    .bg-blue-500,
    .bg-blue-600 {
        background: linear-gradient(135deg, var(--sg-teal), #bde2d8) !important;
        color: var(--sg-ink) !important;
    }

    .bg-\[\#8a9a3a\],
    .bg-\[\#708238\] {
        background: linear-gradient(135deg, var(--sg-green), #d5ebb5) !important;
        color: var(--sg-ink) !important;
    }

    .bg-yellow-100,
    .bg-yellow-500,
    .bg-yellow-50 {
        background: rgba(255, 174, 86, .18) !important;
        color: #9a5f20 !important;
    }

    .bg-red-500,
    .bg-red-600,
    .bg-red-50 {
        background: linear-gradient(135deg, var(--sg-pink), #ff9aa8) !important;
        color: white !important;
    }

    .bg-black,
    .bg-gray-500,
    .bg-gray-600 {
        background: var(--sg-ink) !important;
        color: white !important;
    }

    .text-\[\#708238\],
    .text-\[\#556b2f\] {
        color: #477338 !important;
    }

    .text-red-500,
    .text-red-700 {
        color: var(--sg-pink) !important;
    }

    .text-yellow-700,
    .text-yellow-600 {
        color: #9a5f20 !important;
    }

    @media (max-width: 768px) {
        main {
            padding: 22px 14px 36px !important;
        }
    }
</style>
