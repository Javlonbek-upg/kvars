<section class="sec sec--accent process">
  <div class="process__bg" aria-hidden="true">{!! pic('product-screened', '') !!}</div>
  <div class="wrap">
    <h2 class="h-xl" data-in>{{ $t['process']['title'] }}</h2>
    <ol class="steps">
      @foreach ($t['process']['steps'] as $n => [$name, $text])
        <li class="step" data-in><span class="step__n">{{ $n + 1 }}</span><h3>{{ $name }}</h3><p>{{ $text }}</p></li>
      @endforeach
    </ol>
  </div>
</section>
