@php($hx = $inner ? 'h2' : 'h3')
<section class="sec sec--sky" id="about">
  <div class="wrap about">
    <div class="about__text">
      @unless ($inner)<h2 class="h-xl" data-in>{{ $t['about']['title'] }}</h2>@endunless
      @unless ($inner)<p class="about__lead" data-in>{{ $t['about']['lead'] }}</p>@endunless
      <p data-in>{{ $t['about']['text'] }}</p>
      <dl class="facts" data-in>
        @foreach ($t['about']['facts'] as [$k, $v])<div><dt>{{ $k }}</dt><dd>{{ $v }}</dd></div>@endforeach
      </dl>
      <{{ $hx }} class="about__h3" data-in>{{ $t['about']['clients_title'] }}</{{ $hx }}>
      <ul class="ticks" data-in>@foreach ($t['about']['clients'] as $c)<li>{{ $c }}</li>@endforeach</ul>
      @unless ($inner)<a class="pill pill--ghost sec__more" href="/{{ $lang }}/about" data-in>{{ $t['more'] }} →</a>@endunless
    </div>
    <div class="about__media" data-in>{!! pic('quarry', $t['contacts']['quarry'].' — '.$t['contacts']['quarry_addr']) !!}</div>
  </div>
</section>
