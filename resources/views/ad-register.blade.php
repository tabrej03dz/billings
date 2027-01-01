
@extends('frontend.layout')

@section('content')

@php
    $startingPlan = $plans->sortBy('price')->first();
@endphp

<style>

    .ad-page {
        --ad-blue: #2624cc;
        --ad-purple: #8a1cc0;
        --ad-dark: #121333;
        --ad-yellow: #ffe14d;
        --ad-pink: #ffcfe2;
        --ad-light: #ececff;
        --ad-border: #d9daf0;
        --ad-muted: #4b4d72;
        --ad-green: #0b7a3e;

        color: var(--ad-dark);
        background: #ffffff;
        font-family: Mukta, sans-serif;
        font-size: 17px;
        line-height: 1.55;
    }

    .ad-page *,
    .ad-page *::before,
    .ad-page *::after {
        box-sizing: border-box;
    }

    .ad-page h1,
    .ad-page h2,
    .ad-page h3 {
        font-family: "Baloo 2", Mukta, sans-serif;
        font-weight: 800;
        line-height: 1.12;
        margin: 0;
    }

    .ad-page h1 {
        font-size: clamp(38px, 5vw, 62px);
    }

    .ad-page h2 {
        font-size: clamp(30px, 3.8vw, 46px);
    }

    .ad-page h3 {
        font-size: 24px;
    }

    .ad-page p {
        margin: 0;
    }

    .ad-page button,
    .ad-page a {
        -webkit-tap-highlight-color: transparent;
    }

    .ad-container {
        width: min(1200px, 100%);
        margin: 0 auto;
    }

    .ad-band {
        padding: clamp(45px, 7vw, 90px) max(5vw, 16px);
    }

    .ad-section-heading {
        max-width: 760px;
        margin-bottom: 32px;
    }

    .ad-section-heading p {
        color: var(--ad-muted);
        font-size: 19px;
        margin-top: 12px;
    }

    .ad-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
        margin-top: 26px;
    }

    .ad-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 52px;
        padding: 10px 24px;
        border: 0;
        border-radius: 12px;
        background: var(--ad-yellow);
        color: var(--ad-dark);
        text-decoration: none;
        font-size: 18px;
        font-weight: 700;
        text-align: center;
        cursor: pointer;
        transition: background .2s ease;
    }

    .ad-btn:hover {
        background: #ffd61f;
    }

    .ad-btn-blue {
        background: var(--ad-blue);
        color: #ffffff;
    }

    .ad-btn-blue:hover {
        background: #1a1899;
    }

    .ad-btn-green {
        background: var(--ad-green);
        color: #ffffff;
    }

    .ad-btn-green:hover {
        background: #075f2f;
    }

    .ad-btn-outline {
        border: 2px solid currentColor;
        background: transparent;
        color: inherit;
    }

    .ad-btn-outline:hover {
        background: rgba(255,255,255,.12);
    }

    /* HERO SECTION */

    .ad-hero {
        background: var(--ad-blue);
        color: #ffffff;
        position: relative;
        overflow: hidden;
    }

    .ad-hero::before {
        content: "";
        position: absolute;
        right: -12vw;
        top: -10%;
        width: 52vw;
        height: 130%;
        background: var(--ad-purple);
        transform: skewX(-22deg);
        pointer-events: none;
    }

    .ad-hero-grid {
        position: relative;
        display: grid;
        grid-template-columns:
            minmax(0, 1.12fr)
            minmax(0, .88fr);
        align-items: center;
        gap: clamp(35px, 6vw, 85px);
    }

    .ad-hero-label {
        display: inline-block;
        color: var(--ad-yellow);
        font-weight: 700;
        font-size: 16px;
        margin-bottom: 15px;
    }

    .ad-hero h1 span {
        color: var(--ad-yellow);
    }

    .ad-hero-description {
        margin-top: 18px !important;
        max-width: 650px;
        font-size: 20px;
        color: #e6e6ff;
    }

    .ad-starting-price {
        margin-top: 20px;
        font-size: 20px;
        font-weight: 600;
    }

    .ad-starting-price strong {
        color: var(--ad-yellow);
        font-family: "Baloo 2", sans-serif;
        font-size: 36px;
        font-weight: 800;
    }

    .ad-device-line {
        color: #e6e6ff;
        margin-top: 18px !important;
        font-size: 15px;
    }

    /* INVOICE PREVIEW */

    .ad-invoice-wrap {
        max-width: 420px;
        width: 100%;
        margin: auto;
        position: relative;
    }

    .ad-invoice-wrap::before,
    .ad-invoice-wrap::after {
        content: "";
        position: absolute;
        inset: 12px 0 0;
        border-radius: 5px;
    }

    .ad-invoice-wrap::before {
        background: var(--ad-yellow);
        transform: rotate(5deg);
    }

    .ad-invoice-wrap::after {
        background: var(--ad-pink);
        transform: rotate(2.5deg);
    }

    .ad-invoice {
        position: relative;
        z-index: 1;
        border-radius: 5px;
        background: #ffffff;
        color: var(--ad-dark);
        padding: 26px 24px;
        box-shadow: 0 15px 40px rgba(18,19,51,.15);
    }

    .ad-invoice h3 {
        text-align: center;
        font-size: 29px;
    }

    .ad-invoice-subtitle {
        text-align: center;
        color: var(--ad-muted);
        font-size: 14px;
        margin-top: 5px !important;
    }

    .ad-invoice-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        border-bottom: 1px dashed #a9abc9;
        padding: 16px 0 10px;
        margin-bottom: 8px;
        color: var(--ad-muted);
        font-size: 14px;
    }

    .ad-invoice-row {
        display: grid;
        grid-template-columns:
            minmax(0, 1fr)
            auto
            78px;
        align-items: center;
        gap: 10px;
        padding: 11px 0;
        border-bottom: 1px solid #ececff;
    }

    .ad-invoice-row > span:last-child {
        text-align: right;
        font-weight: 700;
    }

    .ad-invoice-row small {
        display: block;
        color: var(--ad-muted);
        font-size: 13px;
    }

    .ad-invoice-summary {
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px dashed #a9abc9;
    }

    .ad-invoice-summary > div {
        display: flex;
        justify-content: space-between;
        gap: 8px;
        padding: 3px 0;
    }

    .ad-invoice-total {
        font-family: "Baloo 2", sans-serif;
        font-size: 30px;
        font-weight: 800;
        margin-top: 8px;
        border-top: 1px dashed #a9abc9;
        padding-top: 10px !important;
    }

    .ad-invoice .ad-btn {
        width: 100%;
        margin-top: 16px;
    }

    .ad-invoice-note {
        color: var(--ad-muted);
        font-size: 13px;
        line-height: 1.5;
        margin-top: 12px !important;
    }

    /* FEATURES */

    .ad-feature-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
    }

    .ad-feature-card {
        border: 1px solid var(--ad-border);
        border-radius: 18px;
        background: #ffffff;
        padding: 24px;
        transition: border-color .2s, transform .2s;
    }

    .ad-feature-card:hover {
        border-color: var(--ad-blue);
        transform: translateY(-3px);
    }

    .ad-feature-icon {
        display: grid;
        place-items: center;
        width: 58px;
        height: 58px;
        margin-bottom: 20px;
        border-radius: 12px;
        background: var(--ad-light);
        font-size: 29px;
    }

    .ad-feature-card:nth-child(3n + 2)
    .ad-feature-icon {
        background: var(--ad-yellow);
    }

    .ad-feature-card:nth-child(3n + 3)
    .ad-feature-icon {
        background: var(--ad-pink);
    }

    .ad-feature-card p {
        color: var(--ad-muted);
        margin-top: 9px;
    }

    /* BENEFITS */

    .ad-benefits {
        background: var(--ad-light);
    }

    .ad-benefit-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0,1fr));
        gap: 25px;
        margin-top: 32px;
    }

    .ad-manual-card,
    .ad-smart-card {
        padding: 30px;
        border-radius: 18px;
    }

    .ad-manual-card {
        background: #fff6b8;
        border: 1px solid #ded385;
        color: var(--ad-dark);
    }

    .ad-smart-card {
        background: var(--ad-dark);
        color: #ffffff;
    }

    .ad-benefit-list {
        list-style: none;
        padding: 0;
        margin: 24px 0 0;
    }

    .ad-benefit-list li {
        padding: 13px 16px;
        border-radius: 10px;
        margin-bottom: 10px;
        font-weight: 600;
    }

    .ad-manual-card .ad-benefit-list li {
        background: rgba(255,255,255,.6);
    }

    .ad-smart-card .ad-benefit-list li {
        background: #ffffff;
        color: var(--ad-dark);
    }

    .ad-smart-card .ad-benefit-list li:last-child {
        background: var(--ad-yellow);
    }

    /* BUSINESS TYPES */

    .ad-business-section {
        background: var(--ad-pink);
    }

    .ad-business-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0,1fr));
        gap: 12px;
    }

    .ad-business-item {
        background: #ffffff;
        border: 1px solid rgba(18,19,51,.12);
        border-radius: 10px;
        padding: 14px 18px;
        font-weight: 700;
    }

    /* HOW IT WORKS */

    .ad-step-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0,1fr));
        gap: 22px;
    }

    .ad-step-card {
        padding: 26px;
        background: var(--ad-light);
        border-radius: 18px;
    }

    .ad-step-number {
        display: grid;
        place-items: center;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: var(--ad-blue);
        color: #ffffff;
        font: 800 27px "Baloo 2", sans-serif;
        margin-bottom: 18px;
    }

    .ad-step-card p {
        margin-top: 10px;
        color: var(--ad-muted);
    }

    /* PRICING */

    .ad-pricing-section {
        background: #f8f8ff;
    }

    .ad-plan-grid {
        display: grid;
        grid-template-columns:
            repeat(auto-fit, minmax(min(100%, 255px), 1fr));
        gap: 22px;
        align-items: stretch;
    }

    .ad-plan-card {
        display: flex;
        flex-direction: column;
        position: relative;
        background: #ffffff;
        border: 2px solid var(--ad-border);
        border-radius: 18px;
        padding: 26px;
        min-width: 0;
    }

    .ad-plan-card.recommended {
        background: var(--ad-yellow);
        border-color: var(--ad-dark);
        box-shadow: 5px 5px 0 var(--ad-dark);
    }

    .ad-recommended-label {
        display: block;
        width: fit-content;
        background: var(--ad-dark);
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        border-radius: 7px;
        padding: 5px 12px;
        margin-bottom: 16px;
    }

    .ad-plan-description {
        color: var(--ad-muted);
        margin-top: 10px !important;
    }

    .ad-plan-price {
        font-size: 44px;
        font-family: "Baloo 2", sans-serif;
        font-weight: 800;
        line-height: 1.15;
        margin-top: 20px;
    }

    .ad-plan-duration {
        font-size: 16px;
        font-family: Mukta, sans-serif;
        font-weight: 600;
    }

    .ad-plan-features {
        list-style: none;
        padding: 0;
        margin: 24px 0;
        flex: 1;
    }

    .ad-plan-features li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 12px;
    }

    .ad-plan-features li::before {
        content: "✓";
        color: var(--ad-blue);
        font-weight: 800;
    }

    .ad-plan-card .ad-btn {
        width: 100%;
        margin-top: auto;
    }

    .ad-plan-card.recommended .ad-btn {
        background: var(--ad-dark);
        color: #ffffff;
    }

    .ad-no-plans {
        padding: 25px;
        border-radius: 12px;
        background: #ffffff;
        border: 1px solid var(--ad-border);
    }

    /* CONTACT SECTION */

    .ad-contact {
        background: var(--ad-purple);
        color: #ffffff;
    }

    .ad-contact-grid {
        display: grid;
        grid-template-columns:
            minmax(0, 1fr)
            minmax(0, 420px);
        align-items: center;
        gap: 35px;
    }

    .ad-contact-description {
        color: #fbe9ff;
        margin-top: 14px !important;
        font-size: 19px;
    }

    .ad-contact-card {
        background: #ffffff;
        border-radius: 18px;
        padding: 28px;
        color: var(--ad-dark);
    }

    .ad-contact-card p {
        color: var(--ad-muted);
        margin-top: 10px;
    }

    .ad-contact-card .ad-btn {
        width: 100%;
        margin-top: 18px;
    }

    /* REGISTRATION POPUP THEME */

    body .registration-modal .registration-modal-dialog {
        border-radius: 18px;
        border: 1px solid #d9daf0;
        background: #ffffff;
        box-shadow: 8px 8px 0 #ffcfe2;
        font-family: Mukta, sans-serif;
        color: #121333;
    }

    body .registration-modal .registration-modal-backdrop {
        background: rgba(18, 19, 51, .78);
        backdrop-filter: blur(3px);
    }

    body .registration-modal .registration-modal-header {
        background: #2624cc;
        color: #ffffff;
    }

    body .registration-modal #registrationModalTitle {
        font-family: "Baloo 2", sans-serif;
        font-size: 29px;
        font-weight: 800;
        color: #ffffff;
    }

    body .registration-modal .registration-field {
        min-height: 50px;
        padding: 12px 14px;
        background: #ffffff;
        border: 1px solid #8587ad;
        border-radius: 10px;
        color: #121333;
        font-size: 16px;
        font-family: Mukta, sans-serif;
    }

    body .registration-modal .registration-field:focus {
        border-color: #2624cc;
        box-shadow: 0 0 0 3px rgba(38,36,204,.12);
    }

    body .registration-modal .registration-field[readonly],
    body .registration-modal .registration-field:disabled {
        background: #f1f1ff;
    }

    body .registration-modal .registration-step-pill {
        border-radius: 10px;
        border-color: #d9daf0;
    }

    body .registration-modal .registration-step-pill.active {
        background: #2624cc;
        color: #ffffff;
        border-color: #2624cc;
    }

    body .registration-modal .registration-step-pill.done {
        background: #ffe14d;
        color: #121333;
        border-color: #ffe14d;
    }

    body .registration-modal #popupProgressBar {
        background: #2624cc;
    }

    body .registration-modal .registration-primary-button {
        background: #2624cc;
        color: #ffffff;
        border-radius: 12px;
        font-family: Mukta, sans-serif;
        font-size: 16px;
        font-weight: 700;
        box-shadow: none;
    }

    body .registration-modal .registration-primary-button:hover {
        background: #1a1899;
    }

    body .registration-modal #popupSubmitBtn {
        background: #ffe14d;
        color: #121333;
    }

    body .registration-modal #popupSubmitBtn:hover {
        background: #ffd61f;
    }

    body .registration-modal .registration-secondary-button {
        border-radius: 12px;
        color: #121333;
    }

    body .registration-modal .registration-skip-button {
        background: #ececff;
        color: #2624cc;
        border-radius: 10px;
        border-color: #d9daf0;
    }

    body .registration-modal .hidden {
        display: none !important;
    }

    /* MOBILE BOTTOM BAR */

    .ad-mobile-bar {
        display: none;
    }

    @media (max-width: 1000px) {

        .ad-feature-grid,
        .ad-business-grid {
            grid-template-columns: repeat(2, minmax(0,1fr));
        }
    }

    @media (max-width: 850px) {

        .ad-hero-grid,
        .ad-contact-grid {
            grid-template-columns: minmax(0,1fr);
        }

        .ad-hero::before {
            width: 90vw;
            opacity: .5;
        }

        .ad-invoice-wrap {
            margin: 20px auto 10px;
        }
    }

    @media (max-width: 700px) {

        .ad-benefit-grid,
        .ad-step-grid {
            grid-template-columns: minmax(0,1fr);
        }

        .ad-mobile-bar {
            position: fixed;
            display: grid;
            grid-template-columns: auto minmax(0, 1fr);
            gap: 10px;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 15;
            background: #ffffff;
            border-top: 1px solid #d9daf0;
            padding: 10px 16px
                calc(10px + env(safe-area-inset-bottom, 0px));
        }

        .ad-mobile-bar .ad-btn {
            font-size: 16px;
            min-height: 46px;
            padding: 8px 15px;
        }

        .ad-mobile-bar .ad-btn-green {
            background: #0b7a3e;
            color: #ffffff;
        }

        body:has(.ad-page) .mv-footer {
            padding-bottom: 120px;
        }

        body .registration-modal .registration-modal-dialog {
            border-radius: 20px 20px 0 0;
            box-shadow: none;
        }
    }

    @media (max-width: 480px) {

        .ad-page h1 {
            font-size: 38px;
        }

        .ad-hero-description {
            font-size: 18px;
        }

        .ad-feature-grid {
            grid-template-columns: minmax(0,1fr);
        }

        .ad-feature-card {
            padding: 20px;
        }

        .ad-business-grid {
            gap: 8px;
        }

        .ad-business-item {
            padding: 12px;
            font-size: 15px;
        }

        .ad-invoice {
            padding: 22px 17px;
        }

        .ad-actions > .ad-btn {
            width: 100%;
        }

        .ad-plan-card {
            padding: 22px;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .ad-page * {
            transition: none !important;
        }
    }

</style>

<main class="ad-page" id="top">

    {{-- HERO SECTION --}}

    <section class="ad-band ad-hero">

        <div class="ad-container ad-hero-grid">

            <div>

                <div class="ad-hero-label">
                    MyVictory Billing Software
                </div>

                <h1>
                    Item dabaiye,
                    <span>bill taiyaar.</span>
                    Business ka hisaab ab aasaan.
                </h1>

                <p class="ad-hero-description">
                    GST aur Non-GST billing, stock, udhaar,
                    sale aur purchase ka poora hisaab.
                    Apni dukaan ko digital banaiye aur
                    smart billing shuru kariye.
                </p>

                @if($startingPlan)

                    <div class="ad-starting-price">

                        Sirf

                        <strong>
                            ₹{{ number_format($startingPlan->price, 0) }}
                        </strong>

                        @if($startingPlan->duration_days >= 365)
                            / Year se
                        @else
                            / {{ $startingPlan->duration_days }} Days se
                        @endif

                    </div>

                @endif

                <div class="ad-actions">

                    <button type="button"
                            class="ad-btn open-registration-modal">

                        Free account banaiye

                    </button>

                    <a href="https://wa.me/917753800444"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="ad-btn ad-btn-outline">

                        WhatsApp par poochein

                    </a>

                </div>

                <p class="ad-device-line">
                    Android · iPhone · Laptop · Web
                </p>

            </div>

            {{-- SAMPLE BILL --}}

            <div class="ad-invoice-wrap">

                <div class="ad-invoice">

                    <h3>Aapki Dukaan</h3>

                    <p class="ad-invoice-subtitle">
                        Tax Invoice Preview
                    </p>

                    <div class="ad-invoice-meta">

                        <span>INV-001</span>

                        <span>Sample Bill</span>

                    </div>

                    <div class="ad-invoice-row">

                        <div>
                            <strong>Atta 10 KG</strong>
                            <small>₹430 / Qty</small>
                        </div>

                        <span>1</span>
                        <span>₹430</span>

                    </div>

                    <div class="ad-invoice-row">

                        <div>
                            <strong>Sarson Tel 1 L</strong>
                            <small>₹165 / Qty</small>
                        </div>

                        <span>2</span>
                        <span>₹330</span>

                    </div>

                    <div class="ad-invoice-row">

                        <div>
                            <strong>Chai 500 G</strong>
                            <small>₹240 / Qty</small>
                        </div>

                        <span>1</span>
                        <span>₹240</span>

                    </div>

                    <div class="ad-invoice-summary">

                        <div>
                            <span>Subtotal</span>
                            <strong>₹1,000.00</strong>
                        </div>

                        <div>
                            <span>CGST (2.5%)</span>
                            <span>₹25.00</span>
                        </div>

                        <div>
                            <span>SGST (2.5%)</span>
                            <span>₹25.00</span>
                        </div>

                        <div class="ad-invoice-total">
                            <span>Total</span>
                            <span>₹1,050</span>
                        </div>

                    </div>

                    <a href="{{ url('/') }}#bill"
                       class="ad-btn ad-btn-green">

                        Live billing demo dekhiye

                    </a>

                    <p class="ad-invoice-note">
                        Sample item, daam aur GST rate.
                        Yeh sirf demo bill hai, asli tax invoice nahi.
                    </p>

                </div>

            </div>

        </div>

    </section>

    {{-- SOFTWARE FEATURES --}}

    <section class="ad-band" id="features">

        <div class="ad-container">

            <div class="ad-section-heading">

                <h2>
                    Dukaan ka poora hisaab, ek hi software mein
                </h2>

                <p>
                    Billing se lekar stock aur customer
                    management tak sab kuch aasaan banaiye.
                </p>

            </div>

            <div class="ad-feature-grid">

                @foreach([
                    [
                        '🧾',
                        'GST Billing',
                        'GST invoice, tax, discount aur PDF bill banaiye.'
                    ],
                    [
                        '🛒',
                        'Sale & Purchase',
                        'Daily sale aur purchase ka hisaab rakhiye.'
                    ],
                    [
                        '📦',
                        'Stock Management',
                        'Product quantity aur available stock track karein.'
                    ],
                    [
                        '👥',
                        'Customer Management',
                        'Customer details aur billing history ek jagah.'
                    ],
                    [
                        '📸',
                        'Photo Smart Entry',
                        'Photo-based smart entry ki facility.'
                    ],
                    [
                        '⚡',
                        'Fast Billing',
                        'Typing kam karein aur billing mein samay bachayein.'
                    ],
                    [
                        '📲',
                        'WhatsApp Sharing',
                        'Invoice PDF customer ko WhatsApp par bhejein.'
                    ],
                    [
                        '☁️',
                        'Cloud Management',
                        'Mobile, laptop aur web se business manage karein.'
                    ]
                ] as $feature)

                    <article class="ad-feature-card">

                        <div class="ad-feature-icon">
                            {{ $feature[0] }}
                        </div>

                        <h3>{{ $feature[1] }}</h3>

                        <p>{{ $feature[2] }}</p>

                    </article>

                @endforeach

            </div>

        </div>

    </section>

    {{-- MANUAL VS SMART BILLING --}}

    <section class="ad-band ad-benefits" id="benefits">

        <div class="ad-container">

            <div class="ad-section-heading">

                <h2>
                    Manual billing se smart billing par aaiye
                </h2>

                <p>
                    Register, calculator aur baar-baar entry
                    karne ki pareshaani kam karein.
                </p>

            </div>

            <div class="ad-benefit-grid">

                <div class="ad-manual-card">

                    <h3>Purana tareeka</h3>

                    <ul class="ad-benefit-list">

                        <li>Haath se bill banana</li>
                        <li>Alag calculator par hisaab</li>
                        <li>Register mein stock entry</li>
                        <li>Customer ka udhaar khojna</li>
                        <li>Purane bills dhoondhne ki pareshaani</li>

                    </ul>

                </div>

                <div class="ad-smart-card">

                    <h3>MyVictory Billing</h3>

                    <ul class="ad-benefit-list">

                        <li>Fast digital billing</li>
                        <li>Automatic GST calculation</li>
                        <li>Stock ka online hisaab</li>
                        <li>Customer records ek jagah</li>
                        <li>WhatsApp par invoice share karein</li>

                    </ul>

                </div>

            </div>

            <div class="ad-actions">

                <button type="button"
                        class="ad-btn ad-btn-blue open-registration-modal">

                    Smart billing shuru kariye

                </button>

            </div>

        </div>

    </section>

    {{-- BUSINESS CATEGORIES --}}

    <section class="ad-band ad-business-section" id="business">

        <div class="ad-container">

            <div class="ad-section-heading">

                <h2>Har dukaan ke liye billing software</h2>

                <p>
                    Retail, wholesale aur service businesses
                    ke liye simple billing solution.
                </p>

            </div>

            <div class="ad-business-grid">

                @foreach([
                    'Garment Shops',
                    'Footwear Shops',
                    'Cosmetic Stores',
                    'Gift Shops',
                    'Artificial Jewellery Shops',
                    'Mobile Accessories Shops',
                    'Stationery Shops',
                    'General Stores',
                    'Bakery Shops',
                    'Sweet Shops',
                    'Small Cafes',
                    'Mobile Repair Shops',
                    'Computer Repair Shops',
                    'Salons',
                    'Gyms',
                    'Coaching Institutes',
                    'Boutiques',
                    'Small Supermarkets',
                    'Mini Mart Stores',
                    'Book Stores',
                    'Watch Shops',
                    'Sports Item Shops',
                    'Pet Shops',
                    'Home Decor Shops'
                ] as $business)

                    <div class="ad-business-item">
                        {{ $business }}
                    </div>

                @endforeach

            </div>

        </div>

    </section>

    {{-- HOW IT WORKS --}}

    <section class="ad-band" id="how-it-works">

        <div class="ad-container">

            <div class="ad-section-heading">

                <h2>3 aasaan steps mein billing shuru karein</h2>

            </div>

            <div class="ad-step-grid">

                @foreach([
                    [
                        '1',
                        'Account banaiye',
                        'Naam aur mobile number OTP se verify karein.'
                    ],
                    [
                        '2',
                        'Business setup kariye',
                        'Apni dukaan aur billing ki details add karein.'
                    ],
                    [
                        '3',
                        'Billing shuru kariye',
                        'Invoice banaiye aur customer ko share karein.'
                    ]
                ] as $step)

                    <article class="ad-step-card">

                        <div class="ad-step-number">
                            {{ $step[0] }}
                        </div>

                        <h3>{{ $step[1] }}</h3>

                        <p>{{ $step[2] }}</p>

                    </article>

                @endforeach

            </div>

        </div>

    </section>

    {{-- DYNAMIC PRICING --}}

    <section class="ad-band ad-pricing-section" id="pricing">

        <div class="ad-container">

            <div class="ad-section-heading">

                <h2>Apne business ka sahi plan chuniye</h2>

                <p>
                    Free registration se shuru kariye
                    aur apni zarurat ke hisaab se plan select karein.
                </p>

            </div>

            @if($plans->count())

                <div class="ad-plan-grid">

                    @foreach($plans as $plan)

                        @php
                            $isPopular = (bool) $plan->is_recommended;
                        @endphp

                        <article class="ad-plan-card
                            {{ $isPopular ? 'recommended' : '' }}">

                            @if($isPopular)

                                <div class="ad-recommended-label">
                                    Most Recommended
                                </div>

                            @endif

                            <h3>{{ $plan->name }}</h3>

                            <p class="ad-plan-description">

                                {{ $plan->subtitle
                                    ?: ($plan->description
                                    ?: 'Business ke liye smart billing plan') }}

                            </p>

                            <div class="ad-plan-price">

                                ₹{{ number_format($plan->price, 0) }}

                                <span class="ad-plan-duration">

                                    /

                                    {{ $plan->duration_days >= 365
                                        ? 'Year'
                                        : $plan->duration_days . ' Days' }}

                                </span>

                            </div>

                            <ul class="ad-plan-features">

                                @forelse($plan->planFeatures as $feature)

                                    <li>{{ $feature->title }}</li>

                                @empty

                                    <li>GST Billing</li>
                                    <li>Stock Management</li>
                                    <li>Invoice Print and Share</li>

                                @endforelse

                            </ul>

                            <button type="button"
                                    data-plan-id="{{ $plan->id }}"
                                    data-trial="1"
                                    class="ad-btn ad-btn-blue
                                           open-registration-modal">

                                Free registration kariye

                            </button>

                        </article>

                    @endforeach

                </div>

            @else

                <div class="ad-no-plans">

                    <h3>Plans will be available soon.</h3>

                    <p>
                        Plan details ke liye support team se baat karein.
                    </p>

                </div>

            @endif

        </div>

    </section>

    {{-- CONTACT AND CTA --}}

    <section class="ad-band ad-contact" id="contact">

        <div class="ad-container ad-contact-grid">

            <div>

                <h2>
                    Aaj hi apni dukaan ki smart billing shuru kariye.
                </h2>

                <p class="ad-contact-description">
                    Registration, business setup aur software
                    se judi jaankari ke liye hamari team se sampark karein.
                </p>

                <div class="ad-actions">

                    <button type="button"
                            class="ad-btn open-registration-modal">

                        Free account banaiye

                    </button>

                </div>

            </div>

            <div class="ad-contact-card">

                <h3>Hamari team se baat karein</h3>

                <p>
                    Phone aur WhatsApp
                </p>

                <h3>+91 77538 00444</h3>

                <p>support@myvictory.in</p>

                <a href="https://wa.me/917753800444"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="ad-btn ad-btn-green">

                    WhatsApp Now

                </a>

            </div>

        </div>

    </section>

    {{-- MOBILE STICKY BAR --}}

    <div class="ad-mobile-bar">

        <a href="https://wa.me/917753800444"
           target="_blank"
           rel="noopener noreferrer"
           class="ad-btn ad-btn-green">

            WhatsApp

        </a>

        <button type="button"
                class="ad-btn ad-btn-blue open-registration-modal">

            Free account banaiye

        </button>

    </div>

</main>

{{-- EXISTING REGISTRATION FORM AND OTP LOGIC --}}

@include('frontend.partials.ad-registration-popup')

@endsection
