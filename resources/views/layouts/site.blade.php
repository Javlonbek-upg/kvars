{{-- @var array $cfg  @var array $t  @var string $lang  @var string $alt  @var bool $is404 --}}
@php
    $title = $pageTitle ?? $t['meta']['title'];
    $desc = $pageDesc ?? $t['meta']['desc'];
    $altPath = $alt === '/' ? '/' : $alt;
    $canonical = $cfg['base_url']."/$lang".$altPath;
    $home = "/$lang/";
    $navIds = ['products' => 'products', 'apps' => 'applications', 'quality' => 'quality', 'about' => 'about', 'contacts' => 'contacts'];
    $section = explode('/', trim($alt, '/'))[0];   // current top-level page, for aria-current
    $quote = $is404 ? "/$lang/contacts#quote" : '#quote';
@endphp
<!doctype html>
<html lang="{{ $lang }}" class="no-js">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
{{-- inline: the opt-in must be known before the new page is revealed --}}
<style>@@view-transition { navigation: auto; }</style>
<title>{{ $title }}</title>
<meta name="description" content="{{ $desc }}">
@if ($is404)<meta name="robots" content="noindex">@endif
<link rel="canonical" href="{{ $canonical }}">
@foreach ($cfg['langs'] as $l)
<link rel="alternate" hreflang="{{ $l }}" href="{{ $cfg['base_url']."/$l".$altPath }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ $cfg['base_url'].'/'.$cfg['default_lang'].$altPath }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="MERIT KVARS">
<meta property="og:locale" content="{{ $t['locale'] }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $desc }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $cfg['base_url'] }}/assets/img/og.jpg">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#ffffff">
<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="apple-touch-icon" href="/assets/img/apple-touch-icon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap&subset=cyrillic,latin-ext" rel="stylesheet">
<link rel="stylesheet" href="{{ site_asset('css/site.css') }}">
{!! $schema !!}
</head>
<body class="{{ $bodyClass }}">
<a class="skip" href="#main">{{ $t['skip'] }}</a>

<header class="hdr" data-hdr>
  <a class="hdr__logo" href="{{ $home }}" aria-label="Merit Kvars">
    <img class="hdr__mark" src="{{ site_asset('img/logo-mark.png') }}" alt="" width="46" height="46">
    <img class="hdr__word" src="{{ site_asset('img/logo-word.png') }}" alt="Merit Kvars" width="44" height="27">
  </a>
  <nav class="hdr__nav" id="nav" aria-label="{{ $t['menu'] }}">
    @foreach ($t['nav'] as $k => $label)
      <a href="/{{ $lang }}/{{ $navIds[$k] }}"@if ($section === $navIds[$k]) aria-current="page"@endif>{{ $label }}</a>
    @endforeach
    <div class="langs" role="group" aria-label="Language">
      @foreach ($cfg['langs'] as $l)
        <a href="/{{ $l }}{{ $altPath }}" hreflang="{{ $l }}"@if ($l === $lang) aria-current="true"@endif>{{ strtoupper($l) }}</a>
      @endforeach
    </div>
  </nav>
  <a class="pill pill--accent hdr__cta" href="{{ $quote }}">{{ $t['cta'] }}</a>
  <button class="hdr__burger" type="button" aria-controls="nav" aria-expanded="false" data-burger>
    <span class="sr">{{ $t['menu'] }}</span><i></i><i></i>
  </button>
</header>

<main id="main">@yield('content')</main>

<footer class="ftr">
  <div class="wrap ftr__grid">
    <a class="ftr__big" href="tel:{{ $cfg['phone'] }}">{{ $cfg['phone_human'] }}</a>
    <div>
      <a href="mailto:{{ $cfg['email'] }}">{{ $cfg['email'] }}</a><br>
      {{ $t['contacts']['address'] }}
    </div>
    <nav aria-label="Footer">
      @foreach ($t['nav'] as $k => $label)<a href="/{{ $lang }}/{{ $navIds[$k] }}"@if ($section === $navIds[$k]) aria-current="page"@endif>{{ $label }}</a>@endforeach
    </nav>
  </div>
  <div class="wrap ftr__bottom">
    <span>© {{ date('Y') }} MERIT KVARS · {{ $t['footer']['group'] }}. {{ $t['footer']['rights'] }}</span>
  </div>
</footer>

<nav class="mbar" aria-label="{{ $t['cta'] }}">
  <a href="tel:{{ $cfg['phone'] }}">{{ $t['mobile_bar']['call'] }}</a>
  <a href="{{ $cfg['telegram'] }}" target="_blank" rel="noopener">{{ $t['mobile_bar']['tg'] }}</a>
  <a class="mbar__accent" href="{{ $quote }}">{{ $t['mobile_bar']['price'] }}</a>
</nav>

<dialog class="vid" data-vid aria-label="{{ $t['hero']['video'] }}">
  <button type="button" class="vid__close" data-vid-close>{{ $t['close'] }} ✕</button>
  <video src="/assets/video/kvars.mp4" controls playsinline preload="none"></video>
</dialog>

<script src="{{ site_asset('js/site.js') }}" defer></script>
</body>
</html>
