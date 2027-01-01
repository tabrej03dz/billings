@php
    $mvMode = trim($__env->yieldContent('mode', 'public'));
@endphp

<!DOCTYPE html>
<html lang="@yield('lang', 'en')">

<head>

    @yield('head')

    <meta name="theme-color" content="#2624cc">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;800&family=Mukta:wght@400;600;700&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --blue: #2624cc;
            --deep: #1a1899;
            --plum: #8a1cc0;
            --ink: #121333;
            --soft: #4b4d72;
            --pink: #ffcfe2;
            --yel: #ffe14d;
            --line: #d9daf0;
            --wa: #0b7a3e;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 110px;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: #ffffff;
            color: var(--ink);
            font-family: Mukta, "Noto Sans", sans-serif;
            font-size: 17px;
            line-height: 1.55;
            overflow-x: clip;
        }

        .mv-page-content {
            flex: 1;
            min-width: 0;
        }

        .mv-header *,
        .mv-footer * {
            box-sizing: border-box;
        }

        .mv-header {
            position: sticky;
            top: 0;
            z-index: 20;
            background: #ffffff;
            border-bottom: 1px solid var(--line);
            padding: 10px max(5vw, 16px);
            color: var(--ink);
        }

        .mv-header .mv-head-inner {
            max-width: 1200px;
            margin: auto;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .mv-header .mv-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--ink);
            font: 800 23px/1 "Baloo 2", sans-serif;
            text-decoration: none;
            white-space: nowrap;
            margin-right: auto;
        }

        .mv-header .mv-logo img {
            display: block;
            width: 50px;
            height: auto;
            flex-shrink: 0;
        }

        .mv-header .mv-nav {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .mv-header .mv-nav a {
            display: block;
            font-size: 16px;
            font-weight: 600;
            color: var(--ink);
            text-decoration: none;
            padding: 8px 0;
            white-space: nowrap;
        }

        .mv-header .mv-nav a:hover {
            color: var(--blue);
            text-decoration: underline;
            text-underline-offset: 5px;
        }

        .mv-header .mv-nav a[aria-current="page"] {
            color: var(--blue);
            text-decoration: underline;
            text-underline-offset: 5px;
        }

        .mv-header .mv-head-cta {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 46px;
            padding: 8px 18px;
            border: 0;
            border-radius: 12px;
            background: var(--blue);
            color: #ffffff;
            font-family: inherit;
            font-size: 16px;
            font-weight: 700;
            text-decoration: none;
            text-align: center;
            white-space: nowrap;
        }

        .mv-header .mv-head-cta:hover {
            background: var(--deep);
        }

        .mv-header .mv-language {
            display: flex;
            align-items: center;
            background: var(--yel);
            border-radius: 12px;
            padding: 0 8px;
        }

        .mv-header .mv-language select {
            background: transparent;
            border: 0;
            color: var(--ink);
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            min-height: 46px;
            cursor: pointer;
        }

        .mv-footer {
            background: var(--ink);
            color: #dcdcf5;
            padding: 44px max(5vw, 16px);
        }

        .mv-footer .mv-foot-inner {
            max-width: 1200px;
            margin: auto;
            display: grid;
            grid-template-columns: 1.3fr 1fr 1fr;
            gap: 28px;
        }

        .mv-footer strong {
            display: block;
            color: #ffffff;
            font: 800 22px/1.3 "Baloo 2", sans-serif;
        }

        .mv-footer p {
            color: #dcdcf5;
            font-size: 16px;
            margin: 10px 0 0;
            line-height: 1.65;
        }

        .mv-footer nav {
            display: grid;
            align-content: start;
        }

        .mv-footer nav a {
            color: #dcdcf5;
            text-decoration: none;
            font-size: 16px;
            padding: 6px 0;
        }

        .mv-footer nav a:hover {
            color: var(--yel);
            text-decoration: underline;
        }

        .mv-header a:focus-visible,
        .mv-header select:focus-visible,
        .mv-footer a:focus-visible {
            outline: 3px solid var(--plum);
            outline-offset: 3px;
        }

        @media (max-width: 1150px) {

            .mv-header .mv-head-inner {
                flex-wrap: wrap;
                gap: 10px 16px;
            }

            .mv-header .mv-nav {
                order: 3;
                width: 100%;
                overflow-x: auto;
                gap: 20px;
                scrollbar-width: thin;
            }
        }

        @media (max-width: 700px) {

            .mv-header {
                padding: 8px 16px;
            }

            .mv-header .mv-logo {
                font-size: 19px;
                gap: 6px;
            }

            .mv-header .mv-logo img {
                width: 38px;
            }

            .mv-header .mv-nav a {
                font-size: 15px;
                padding: 5px 0;
            }

            .mv-header .mv-head-cta {
                font-size: 14px;
                padding: 6px 12px;
                min-height: 42px;
            }

            .mv-home .mv-header .mv-head-cta {
                display: none;
            }

            .mv-footer .mv-foot-inner {
                grid-template-columns: minmax(0, 1fr);
                gap: 26px;
            }

            .mv-home .mv-footer {
                padding-bottom: 120px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }
        }

        @media print {

            .mv-header,
            .mv-footer {
                display: none !important;
            }

            body {
                display: block;
                min-height: auto;
            }
        }
    </style>

    @stack('styles')

</head>

<body class="mv-{{ $mvMode }}" @yield('body_attributes')>

    @yield('before_header')

    {{-- COMMON HEADER --}}

    <header class="mv-header" id="mainHeader">

        <div class="mv-head-inner">

            <a class="mv-logo"
               href="{{ url('/') }}"
               aria-label="MyVictory Billing Home">

                <img src="{{ asset('tools/logo.webp') }}"
                     alt=""
                     width="50"
                     height="35">

                MY VICTORY

            </a>

            <nav class="mv-nav" aria-label="Main navigation">

                <a href="{{ url('/') }}"
                   @if(request()->is('/')) aria-current="page" @endif>
                    Home
                </a>

                <a href="{{ url('/') }}#din">
                    Kaise kaam karta hai
                </a>

                <a href="{{ url('/pricing') }}"
                   @if(request()->is('pricing')) aria-current="page" @endif>
                    Daam
                </a>

                <a href="{{ url('/tools/index.html') }}">
                    Free tools
                </a>

                <a href="{{ url('/blog/index.html') }}">
                    Blog
                </a>

                @auth

                    <a href="{{ route('dashboard') }}">
                        Dashboard
                    </a>

                @else

                    <a href="{{ route('login') }}">
                        Login
                    </a>

                @endauth

            </nav>

            {{-- Homepage language selector --}}

            @if($mvMode === 'home')

                <label class="mv-language">

                    <select id="lang"
                            aria-label="Bhasha / भाषा / Language">

                        <option value="hx">Hinglish</option>
                        <option value="hi">हिन्दी</option>
                        <option value="en">English</option>
                        <option value="mr">मराठी</option>
                        <option value="gu">ગુજરાતી</option>

                    </select>

                </label>

            @endif

            <a class="mv-head-cta"
               data-start="header"
               data-lbl
               href="{{ url('/ad') }}?open_register=1">

                Free account banaiye

            </a>

        </div>

    </header>

    {{-- PAGE CONTENT --}}

    <div class="mv-page-content">

        @hasSection('page')

            @yield('page')

        @else

            @yield('content')

        @endif

    </div>

    {{-- COMMON FOOTER --}}

    <footer class="mv-footer" id="footer">

        <div class="mv-foot-inner">

            <div>

                <strong>MyVictory Billing</strong>

                <p>
                    Real Victory Groups ka product.
                </p>

                <p>
                    73 Basement, Ekta Enclave Society,
                    Lakhanpur, Khyora, Kanpur,
                    Uttar Pradesh 208024
                </p>

                <p>
                    Phone:
                    <a href="tel:+917753800444">
                        +91 77538 00444
                    </a>
                </p>

                <p>
                    Email:
                    <a href="mailto:support@myvictory.in">
                        support@myvictory.in
                    </a>
                </p>

                <p>
                    © {{ date('Y') }} MyVictory Billing
                </p>

            </div>

            <nav aria-label="Company">

                <strong>Company</strong>

                <a href="{{ url('/') }}">Home</a>

                <a href="{{ route('about-us') }}">
                    About us
                </a>

                <a href="{{ route('contact-us') }}">
                    Contact us
                </a>

                <a href="{{ route('pricing-page') }}">
                    Pricing
                </a>

                <a href="{{ url('/tools/index.html') }}">
                    Free tools
                </a>

                <a href="{{ url('/blog/index.html') }}">
                    Dukaan ka blog
                </a>

                <a href="{{ route('login') }}">
                    Login
                </a>

            </nav>

            <nav aria-label="Policies">

                <strong>Policies</strong>

                <a href="{{ route('privacy-policy') }}">
                    Privacy policy
                </a>

                <a href="{{ route('terms-conditions') }}">
                    Terms and conditions
                </a>

                <a href="{{ route('refund-policy') }}">
                    Refund policy
                </a>

                <a href="{{ route('shipping-delivery-policy') }}">
                    Shipping and delivery
                </a>

            </nav>

        </div>

    </footer>

    @yield('scripts')

    @stack('scripts')

</body>

</html>