@php($partners = ['Tashkent City Gold', 'Buyuk Turon', 'MS Vostok', 'Srong Rise', 'Master Lion', 'Gladius Star', 'Cerra Stroy', 'Inter Metal', 'Bekzodbek Ravshanbek'])
<section class="sec partners" aria-labelledby="partners-title">
  <div class="wrap"><h2 class="h-xl" id="partners-title" data-in>{{ $t['partners_title'] }}</h2></div>
  <ul class="sr">@foreach ($partners as $p)<li>{{ $p }}</li>@endforeach</ul>
  <div class="marquee" aria-hidden="true">
    <div class="marquee__track">
      @for ($k = 0; $k < 2; $k++)@foreach ($partners as $p)<span>{{ $p }}</span>@endforeach @endfor
    </div>
  </div>
</section>
