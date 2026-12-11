@extends('layouts.site')

@section('content')
@php($h = $t['hero'])
<section class="hero" aria-labelledby="hero-title">
  <div class="hero__bg" aria-hidden="true">{!! pic('hero-quarry', '', 'hero__img', false) !!}</div>
  <canvas class="hero__grains" data-grains aria-hidden="true"></canvas>
  <div class="wrap hero__in">
    <p class="hero__eyebrow"><span class="dot" aria-hidden="true"></span>{{ $h['eyebrow'] }}</p>
    <h1 class="hero__title" id="hero-title">
      <span class="hero__pre">{{ $h['pre'] }}</span>
      <span class="hero__rot" data-rotate='{{ json_encode($h['words'], JSON_UNESCAPED_UNICODE) }}'><span>{{ $h['words'][0] }}</span></span>
      <span class="sr"> — MERIT KVARS</span>
    </h1>
    <div class="hero__foot">
      <p class="hero__lead">{{ $h['lead'] }}</p>
      <div class="hero__ctas">
        <a class="pill pill--accent pill--lg" href="#quote">{{ $t['cta'] }}</a>
        <a class="pill pill--ghost pill--lg" href="#products">{{ $h['cta2'] }}</a>
      </div>
    </div>
  </div>
  <dl class="hero__facts">
    @foreach ($t['stats'] as [$v, $l])
      <div><dt>{{ $l }}</dt><dd>{{ $v }}</dd></div>
    @endforeach
  </dl>
</section>

<button class="reel is-hidden" type="button" data-vid-open>
  <span class="reel__bg" aria-hidden="true">{!! pic('quarry', '') !!}</span>
  <span class="reel__label"><span class="reel__play" aria-hidden="true">▶</span>{{ $h['video'] }}</span>
</button>

<section class="manifesto wrap" aria-label="MERIT KVARS">
  <p class="reveal-words" data-words>{{ $t['manifesto'] }}</p>
</section>

@foreach (['products', 'applications', 'process', 'about', 'partners'] as $s)
  @include("sections.$s", ['inner' => false])
@endforeach
@include('partials.quote')
@endsection
