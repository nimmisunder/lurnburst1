<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Practise developer interviews with experienced engineers and team leads.">
    <title>@yield('title', 'LurnBurst — Practise. Improve. Get Hired.')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<header class="nav"><a class="brand" href="{{ route('home') }}">Lurn<span>Burst</span></a><nav><a href="{{ route('home') }}#find">Find Interviews</a><a href="{{ route('home') }}#how">How it works</a><a href="{{ route('home') }}#join">Become an Interviewer</a></nav><a class="btn btn-small" href="{{ route('home') }}#find">Explore interviews</a></header>
@if(session('success'))<div class="notice">{{ session('success') }}</div>@endif
<main>@yield('content')</main>
<footer class="footer"><a class="brand" href="{{ route('home') }}">Lurn<span>Burst</span></a><p>Real developers. Real interviews. Real confidence.</p><small>© {{ date('Y') }} LurnBurst. Demo starter — replace sample profiles before launch.</small></footer>
<script src="{{ asset('js/app.js') }}" defer></script>
</body></html>
