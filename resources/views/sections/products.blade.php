@php($hx = $inner ? 'h2' : 'h3')
<section class="sec{{ $inner ? ' sec--tight' : '' }}" id="products">
  <div class="wrap">
    @unless ($inner)
    <header class="sec__head" data-in>
      <h2 class="h-xl">{{ $t['products_title'] }}</h2>
      <p class="sec__lead">{{ $t['products_lead'] }}</p>
    </header>
    @endunless
    <div class="cards">
      @foreach ($t['products'] as $ps => $p)
        <article class="card" data-in>
          <a class="card__link" href="/{{ $lang }}/products/{{ $ps }}" aria-label="{{ $p['name'] }}"></a>
          <div class="card__img">{!! pic(product_img($ps), $p['name']) !!}</div>
          <div class="card__body">
            <span class="card__num">0{{ $loop->iteration }}</span>
            <{{ $hx }} class="card__title">{{ $p['name'] }}.</{{ $hx }}>
            <p>{{ $p['short'] }}</p>
            <dl class="card__specs">
              @foreach (array_slice($p['specs'], 0, 3) as [$k, $v])<div><dt>{{ $k }}</dt><dd>{{ $v }}</dd></div>@endforeach
            </dl>
            <span class="card__more">{{ $t['more'] }} →</span>
          </div>
        </article>
      @endforeach
    </div>
  </div>
</section>
