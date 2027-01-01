<!DOCTYPE html>
<html lang="@yield('lang', 'en')">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title') | MyVictory Billing</title>
<meta name="description" content="@yield('description')">
<link rel="canonical" href="{{ url()->current() }}">
<meta property="og:title" content="@yield('title') | MyVictory Billing">
<meta property="og:description" content="@yield('description')">
<meta property="og:type" content="website">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ url('/tools/og.png') }}">
<meta name="theme-color" content="#2624cc">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;800&family=Mukta:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/tools/tools.css">
<style>
.pl{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:22px;margin-top:8px}.pl>div{border:2px solid var(--line);border-radius:18px;padding:24px;display:flex;flex-direction:column}.pl .y{border-color:var(--ink);background:var(--yel)}.pl .pr{font:800 44px/1 "Baloo 2",sans-serif;margin-top:12px}.pl ul{padding-left:20px;margin:16px 0 20px}.pl li{margin-top:5px}.pl .row{margin-top:auto}.pl .y .btn:not(.o){background:var(--ink);color:#fff}
.ct{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:clamp(28px,5vw,64px)}.ct dt{font-weight:700;margin-top:18px}.ct dd{margin:2px 0 0;overflow-wrap:anywhere}.ok,.bad{border-radius:10px;padding:12px 16px;font-weight:600;color:#fff;background:#0b7a3e}.bad{background:#b30d39}
.ct form{background:#ececff;border-radius:18px;padding:24px}.ct form .btn{margin-top:18px}footer{line-height:1.5}
@media(max-width:760px){.ct{grid-template-columns:minmax(0,1fr)}}
</style>
</head>
<body data-tool="page">
<header class="top"><div class="in"><a class="logo" href="/"><img src="/tools/logo.webp" alt="" width="150" height="104">MY VICTORY</a><a class="t" href="/pricing">Price</a><a class="t" href="/blog/index.html">Blog</a><a class="btn b" data-start href="/ad?open_register=1">Free account banaiye</a></div></header>
<main>
<section class="band hero"><div class="in"><h1>@yield('title')</h1><p>@yield('lead')</p></div></section>
<section class="band"><div class="in">@yield('content')</div></section>
</main>
<footer><div class="in"><a href="/">Home</a><a href="/pricing">Price</a><a href="/blog/index.html">Dukaan ka blog</a><a href="/tools/index.html">Free tools</a><a href="/about-us">About us</a><a href="/contact-us">Contact us</a><a href="/privacy-policy">Privacy policy</a><a href="/terms-conditions">Terms and conditions</a><a href="/refund-policy">Refund policy</a><a href="/shipping-delivery-policy">Shipping and delivery</a><p>Real Victory Groups, 73 Basement, Ekta Enclave Society, Lakhanpur, Khyora, Kanpur, Uttar Pradesh 208024</p></div></footer>
<script src="/tools/tools.js"></script>
</body>
</html>
