@extends('frontend.master')

@section('mode', 'legacy')

@section('lang', 'en')

@section('head')

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0, maximum-scale=5.0">

    <title>MyVictory Billing - Smart Billing Software</title>

    <link rel="icon"
          href="{{ asset('asset/img/favicon.ico') }}">

    <script async
            src="https://www.googletagmanager.com/gtag/js?id=G-YR266T6QYC">
    </script>

    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }

        gtag('js', new Date());

        gtag('config', 'G-YR266T6QYC');
    </script>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        mvPurple: '#8A1CC0',
                        mvBlue: '#2624CC',
                        mvDark: '#121333',
                        mvNavy: '#1A1899',
                        mvSky: '#0062EB',
                        mvYellow: '#FFE14D',
                        mvPink: '#FFCFE2',
                        mvLight: '#ECECFF'
                    },

                    fontFamily: {
                        sans: ['Mukta', 'sans-serif'],
                        heading: ['Baloo 2', 'sans-serif']
                    }
                }
            }
        };
    </script>

    <style>

        body.mv-legacy {
            background: #ffffff;
            color: #121333;
            font-family: Mukta, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .mv-legacy h1,
        .mv-legacy h2,
        .mv-legacy h3,
        .mv-legacy h4 {
            font-family: "Baloo 2", Mukta, sans-serif;
            font-weight: 800;
            line-height: 1.15;
        }

        .mv-legacy .hero-bg {
            background: #ececff;
        }

        .mv-legacy .brand-gradient {
            background: #2624cc;
        }

        .mv-legacy .brand-text {
            color: #2624cc;
            background: none;
            -webkit-text-fill-color: #2624cc;
        }

        .mv-legacy .soft-card {
            border: 1px solid #d9daf0;
            box-shadow: 5px 5px 0 rgba(255, 207, 226, 0.65);
        }

        .mv-legacy .image-mask {
            border-radius: 18px;
        }

        .mv-legacy .registration-field {
            border-radius: 10px;
            border-color: #8587ad;
        }

        .mv-legacy .registration-field:focus {
            border-color: #2624cc;
            outline: none;
            box-shadow: 0 0 0 3px rgba(38, 36, 204, 0.10);
        }

        .mv-legacy .inline-registration-header,
        .mv-legacy .registration-modal-header {
            background: #2624cc;
        }

        .mv-legacy .inline-registration-card {
            border-radius: 18px;
            border-color: #d9daf0;
            box-shadow: 6px 6px 0 #ffcfe2;
        }

        .mv-legacy input,
        .mv-legacy button,
        .mv-legacy select,
        .mv-legacy textarea {
            font-family: Mukta, sans-serif;
        }

        .mv-legacy [id] {
            scroll-margin-top: 110px;
        }

        @media (max-width: 640px) {

            .mv-legacy .image-mask {
                border-radius: 14px;
            }

            .mv-legacy .soft-card {
                box-shadow: 3px 3px 0 rgba(255, 207, 226, 0.65);
            }
        }

    </style>

@endsection