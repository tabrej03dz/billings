@extends('frontend.master')

@section('mode', 'auth')

@section('lang', str_replace('_', '-', app()->getLocale()))

@section('head')

    @include('partials.head')

    <style>

        .mv-auth-main {
            background: #ececff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 20px;
            min-height: 65vh;
        }

        .mv-auth-wrapper {
            width: 100%;
            max-width: 460px;
        }

        .mv-auth-card {
            background: #ffffff;
            color: #121333;
            border: 1px solid #d9daf0;
            border-radius: 18px;
            padding: clamp(22px, 4vw, 36px);
            box-shadow: 8px 8px 0 #ffcfe2;
        }

        .mv-auth-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 10px;
            color: #121333;
            font-family: "Baloo 2", sans-serif;
            font-size: 24px;
            font-weight: 800;
            text-decoration: none;
            margin-bottom: 25px;
        }

        .mv-auth-logo img {
            width: 75px;
            height: auto;
        }

        .mv-auth-card h1,
        .mv-auth-card h2 {
            font-family: "Baloo 2", sans-serif;
            color: #121333;
        }

        .mv-auth-card [data-flux-button][data-variant="primary"] {
            background: #2624cc;
            color: #ffffff;
            border-color: #2624cc;
        }

        @media (max-width: 600px) {

            .mv-auth-main {
                padding: 36px 16px;
            }

            .mv-auth-card {
                box-shadow: 5px 5px 0 #ffcfe2;
            }
        }

    </style>

@endsection

@section('content')

    <main class="mv-auth-main">

        <div class="mv-auth-wrapper">

            <div class="mv-auth-card">

                <a href="{{ url('/') }}"
                   class="mv-auth-logo">

                    <img src="{{ asset('tools/logo.webp') }}"
                         alt="MyVictory Billing">

                    MyVictory Billing

                </a>

                <div>

                    {{ $slot }}

                </div>

            </div>

        </div>

    </main>

@endsection

@section('scripts')

    @fluxScripts

@endsection