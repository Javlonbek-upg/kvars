@extends('layouts.site')

@section('content')
<section class="phero">
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="/{{ $lang }}/">MERIT KVARS</a> / <a href="/{{ $lang }}/products">{{ $t['nav']['products'] }}</a></nav>
    <h1 class="h-xxl">{{ $p['name'] }}.</h1>
    <p class="phero__lead">{{ $p['short'] }}</p>
  </div>
</section>

<section class="wrap pbody">
  <div class="pbody__media">{!! pic(product_img($slug), $p['name'], '', false) !!}</div>
  <div class="pbody__info">
    <h2 class="h-s">{{ $t['specs_title'] }}</h2>
    <table class="specs">
      @foreach ($p['specs'] as [$k, $v])<tr><th scope="row">{{ $k }}</th><td>{{ $v }}</td></tr>@endforeach
    </table>
    <p class="pbody__note">{{ $t['price_note'] }}</p>
    <a class="pill pill--accent pill--lg" href="#quote">{{ $t['order'] }} →</a>
  </div>
</section>

<section class="wrap pcols">
  <div>
    <h2 class="h-s">{{ $t['desc_title'] }}</h2>
    @foreach ($p['desc'] as $para)<p class="pcols__desc">{{ $para }}</p>@endforeach
    <h2 class="h-s">{{ $t['adv_title'] }}</h2>
    <ul class="ticks ticks--dark">@foreach ($p['adv'] as $a)<li>{{ $a }}</li>@endforeach</ul>
  </div>
  <div>
    <h2 class="h-s">{{ $t['apps_title'] }}</h2>
    <ol class="lines lines--small">
      @foreach ($p['apps'] as $n => [$name, $text])
        <li class="line"><span class="line__n">{{ sprintf('%02d', $n + 1) }}</span><span class="line__name">{{ $name }}</span><span class="line__text">{{ $text }}</span></li>
      @endforeach
    </ol>
  </div>
</section>

<section class="wrap others">
  <h2 class="h-s">{{ $t['other'] }}</h2>
  <div class="others__list">
    @foreach ($t['products'] as $s => $o)
      @continue($s === $slug)
      <a href="/{{ $lang }}/products/{{ $s }}">{{ $o['name'] }} →</a>
    @endforeach
  </div>
</section>

@include('partials.quote')
@endsection
