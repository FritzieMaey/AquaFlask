<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>AquaFlask Store</title><link rel="stylesheet" href="{{ asset('css/store.css') }}"></head><body>
<header class="topbar"><a class="brand" href="{{ route('home') }}">◉ aqua<span>flask</span></a><nav><a href="{{ route('home') }}">Shop</a>@auth<a href="{{ route('dashboard') }}">My Dashboard</a><form method="post" action="{{ route('logout') }}">@csrf<button class="navbutton">Logout</button></form>@else<a href="{{ route('login') }}">Login</a><a class="nav-cta" href="{{ route('register') }}">Sign up</a>@endauth</nav></header>
@if(session('success'))<div class="notice">{{ session('success') }}</div>@endif
@if($errors->any())<div class="notice error">{{ $errors->first() }}</div>@endif
@yield('content')
<footer><div class="brand">aqua<span>flask</span></div><p>Choose original. Choose AquaFlask. · Student project demonstration</p><small>Independent classroom project; not the official AquaFlask store.</small></footer></body></html>
