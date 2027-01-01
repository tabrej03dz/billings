@extends('frontend.master')

@section('mode', 'public')

@section('body_attributes', 'data-tool="page"')

@section('head')

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>@yield('title') | MyVictory Billing</title>

    <meta name="description"
          content="@yield('description')">

    <link rel="canonical"
          href="{{ url()->current() }}">

    <meta property="og:title"
          content="@yield('title') | MyVictory Billing">

    <meta property="og:description"
          content="@yield('description')">

    <meta property="og:type"
          content="website">

    <meta property="og:url"
          content="{{ url()->current() }}">

    <meta property="og:image"
          content="{{ asset('tools/og.png') }}">

    <link rel="icon"
          href="{{ asset('asset/img/favicon.ico') }}">

    <link rel="stylesheet"
          href="{{ asset('tools/tools.css') }}">

    <style>

        .mv-public .mv-hero {
            padding: clamp(42px, 7vw, 85px) max(5vw, 16px);
            background: #2624cc;
            color: #ffffff;
            position: relative;
            overflow: hidden;
        }

        .mv-hero .mv-hero-inner {
            max-width: 1200px;
            margin: auto;
            position: relative;
            z-index: 1;
        }

        .mv-hero h1 {
            font-family: "Baloo 2", Mukta, sans-serif;
            font-size: clamp(36px, 5vw, 58px);
            line-height: 1.08;
            font-weight: 800;
            color: #ffffff;
            max-width: 850px;
            margin: 0;
        }

        .mv-hero p {
            color: #e6e6ff;
            font-size: 19px;
            line-height: 1.6;
            margin-top: 14px;
            max-width: 650px;
        }

        .mv-hero::after {
            content: "";
            position: absolute;
            width: 310px;
            height: 310px;
            right: -110px;
            bottom: -170px;
            border: 35px solid rgba(255, 255, 255, .09);
            border-radius: 50%;
            pointer-events: none;
        }

        .mv-information {
            background: #ffffff;
            padding: clamp(36px, 6vw, 80px) max(5vw, 16px);
        }

        .mv-information-inner {
            max-width: 1200px;
            margin: auto;
        }

        .mv-information h2,
        .mv-information h3 {
            color: #121333;
            font-family: "Baloo 2", Mukta, sans-serif;
            font-weight: 800;
        }

        .mv-information p {
            line-height: 1.7;
        }

        /* About and policies */

        .mv-information .art {
            max-width: 920px;
            margin: auto;
            background: #ffffff;
            padding: clamp(20px, 4vw, 40px);
            border: 1px solid #d9daf0;
            border-radius: 18px;
            box-shadow: 7px 7px 0 #ffcfe2;
        }

        .mv-information .art section {
            margin: 0;
            padding: 24px 0;
            border-bottom: 1px solid #d9daf0;
        }

        .mv-information .art section:first-child {
            padding-top: 0;
        }

        .mv-information .art section:last-child {
            border-bottom: 0;
            padding-bottom: 0;
        }

        .mv-information .art h2 {
            font-size: 28px;
            color: #121333;
        }

        .mv-information .art p {
            color: #4b4d72;
            max-width: none;
            margin: 10px 0 0;
        }

        .mv-information .art ul {
            margin-top: 12px;
            padding-left: 24px;
        }

        .mv-information .art li {
            color: #4b4d72;
            margin-top: 8px;
            max-width: none;
        }

        .mv-information .art li::marker {
            color: #2624cc;
        }

        .mv-information .art a:not(.btn) {
            color: #2624cc;
            font-weight: 700;
        }

        .mv-information .art .note {
            display: inline-block;
            background: #ececff;
            color: #2624cc;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
        }

        /* Pricing */

        .mv-information .pl {
            display: grid;
            grid-template-columns:
                repeat(auto-fit, minmax(min(100%, 250px), 1fr));
            gap: 22px;
            align-items: stretch;
        }

        .mv-information .pl > div {
            background: #ffffff;
            border: 2px solid #d9daf0;
            border-radius: 18px;
            padding: 26px;
            display: flex;
            flex-direction: column;
        }

        .mv-information .pl > div.y {
            background: #ffe14d;
            border-color: #121333;
            box-shadow: 6px 6px 0 #121333;
        }

        .mv-information .pl h2 {
            font-size: 30px;
            margin: 0;
        }

        .mv-information .pl .pr {
            color: #121333;
            font: 800 45px/1.1 "Baloo 2", sans-serif;
            margin-top: 18px;
        }

        .mv-information .pl ul {
            padding-left: 20px;
            margin: 20px 0 24px;
            flex: 1;
        }

        .mv-information .pl li {
            margin: 10px 0;
        }

        .mv-information .pl .row {
            display: grid;
            gap: 10px;
            margin-top: auto;
        }

        .mv-information .pl .btn {
            width: 100%;
            background: #2624cc;
            color: #ffffff;
        }

        .mv-information .pl .btn.o {
            background: transparent;
            color: #121333;
        }

        .mv-information .pl .y .btn:not(.o) {
            background: #121333;
            color: #ffffff;
        }

        /* Contact us */

        .mv-information .ct {
            display: grid;
            grid-template-columns:
                minmax(0, 1fr) minmax(0, 1fr);
            gap: clamp(28px, 5vw, 60px);
            align-items: start;
        }

        .mv-information .ct > div {
            padding: 26px;
            background: #ffffff;
            border: 1px solid #d9daf0;
            border-radius: 18px;
            box-shadow: 6px 6px 0 #ffcfe2;
        }

        .mv-information .ct h2 {
            font-size: 29px;
        }

        .mv-information .ct dt {
            color: #121333;
            font-weight: 700;
            margin-top: 20px;
        }

        .mv-information .ct dd {
            color: #4b4d72;
            margin: 4px 0 0;
            overflow-wrap: anywhere;
        }

        .mv-information .ct dd a {
            color: #2624cc;
            font-weight: 600;
        }

        .mv-information .ct form {
            background: #ececff;
            border-radius: 18px;
            padding: clamp(20px, 4vw, 30px);
        }

        .mv-information .ct .f {
            display: grid;
            gap: 6px;
            margin-top: 18px;
            font-weight: 700;
        }

        .mv-information .ct input,
        .mv-information .ct textarea {
            width: 100%;
            box-sizing: border-box;
            min-height: 50px;
            border: 1px solid #8587ad;
            border-radius: 10px;
            padding: 12px 14px;
            background: #ffffff;
            color: #121333;
            font: 400 17px Mukta, sans-serif;
        }

        .mv-information .ct textarea {
            resize: vertical;
            min-height: 110px;
        }

        .mv-information .ct input:focus,
        .mv-information .ct textarea:focus {
            border-color: #2624cc;
            outline: 3px solid rgba(38, 36, 204, .12);
        }

        .mv-information .ct button {
            width: 100%;
            margin-top: 20px;
            min-height: 52px;
        }

        .mv-information .ok,
        .mv-information .bad {
            border-radius: 10px;
            background: #0b7a3e;
            color: #ffffff;
            padding: 12px 16px;
            font-weight: 600;
            margin-top: 15px;
        }

        .mv-information .bad {
            background: #b30d39;
        }

        @media (max-width: 760px) {

            .mv-information .ct {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        @media (max-width: 480px) {

            .mv-information .art {
                box-shadow: 4px 4px 0 #ffcfe2;
            }

            .mv-information .pl > div {
                padding: 22px;
            }

            .mv-information .ct > div {
                padding: 20px;
            }

            .mv-hero h1 {
                font-size: 36px;
            }
        }

    </style>

@endsection

@section('page')

    <main>

        <section class="mv-hero">

            <div class="mv-hero-inner">

                <h1>@yield('title')</h1>

                <p>@yield('lead')</p>

            </div>

        </section>

        <section class="mv-information">

            <div class="mv-information-inner">

                @yield('content')

            </div>

        </section>

    </main>

@endsection

@section('scripts')

    <script src="{{ asset('tools/tools.js') }}"></script>

@endsection