@php($hx = $inner ? 'h2' : 'h3')
<section class="sec{{ $inner ? ' sec--tight' : '' }}" id="quality">
  <div class="wrap">
    @unless ($inner)
    <header class="sec__head" data-in>
      <h2 class="h-xl">{{ $t['quality']['title'] }}</h2>
      <p class="sec__lead">{{ $t['quality']['lead'] }}</p>
    </header>
    @endunless
    <div class="docs">
      @foreach ($t['quality']['docs'] as $d)
        <article class="doc" data-in>
          <a class="doc__img" href="{{ site_asset('img/'.$d['img'].'.jpg') }}" target="_blank" rel="noopener" aria-label="{{ $t['quality']['open'].': '.$d['title'] }}">
            {!! pic($d['img'], $d['title']) !!}
          </a>
          <{{ $hx }} class="doc__title">{{ $d['title'] }}</{{ $hx }}>
          <p class="doc__num">{{ $d['num'] }}</p>
          <p>{{ $d['text'] }}</p>
          <p class="doc__date">{{ $d['date'] }}</p>
        </article>
      @endforeach
    </div>
  </div>
</section>
