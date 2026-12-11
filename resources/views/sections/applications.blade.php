<section class="sec sec--sand" id="applications">
  <div class="wrap">
    @unless ($inner)<h2 class="h-xl" data-in>{{ $t['apps_section']['title'] }}</h2>@endunless
    <ol class="lines">
      @foreach ($t['apps_section']['items'] as $n => [$name, $text])
        <li class="line" data-in>
          <span class="line__n">{{ sprintf('%02d', $n + 1) }}</span>
          <span class="line__name">{{ $name }}.</span>
          <span class="line__text">{{ $text }}</span>
        </li>
      @endforeach
    </ol>
    @unless ($inner)<a class="pill pill--ghost sec__more" href="/{{ $lang }}/applications" data-in>{{ $t['all'] }} →</a>@endunless
  </div>
</section>
