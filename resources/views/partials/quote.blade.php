{{-- Quote form + contacts. Uses $slug (product page) to preselect the product and $page (inner page). --}}
@php
    $f = $t['form'];
    $c = $t['contacts'];
    $selected = $slug ?? '';
@endphp
<section class="sec sec--peach quote" id="quote">
  <div class="wrap quote__grid">
    <div id="contacts">
      <h2 class="h-xl" data-in>{{ $f['title'] }}</h2>
      {{-- the contacts page already shows the lead in its page header --}}
      @if (($page ?? '') !== 'contacts')<p class="sec__lead" data-in>{{ $f['lead'] }}</p>@endif
      <ul class="contacts" data-in>
        <li><span>{{ $c['phone'] }}</span><a class="contacts__big" href="tel:{{ $cfg['phone'] }}">{{ $cfg['phone_human'] }}</a><small>{{ $c['hours'] }}</small></li>
        <li><span>{{ $c['email'] }}</span><a href="mailto:{{ $cfg['email'] }}">{{ $cfg['email'] }}</a></li>
        <li><span>Telegram · WhatsApp</span><span class="contacts__msg"><a href="{{ $cfg['telegram'] }}" target="_blank" rel="noopener">Telegram</a> <a href="{{ $cfg['whatsapp'] }}" target="_blank" rel="noopener">WhatsApp</a></span></li>
        <li><span>{{ $c['office'] }}</span><a href="https://www.google.com/maps/search/?api=1&amp;query={{ rawurlencode('Tashkent, Furqat street 6') }}" target="_blank" rel="noopener">{{ $c['address'] }} ↗</a></li>
        <li><span>{{ $c['quarry'] }}</span><span>{{ $c['quarry_addr'] }}</span></li>
      </ul>
    </div>

    <form class="form" action="/lead" method="post" data-form novalidate
          data-ok="{{ $f['ok'] }}" data-err="{{ $f['err'] }}" data-phone-err="{{ $f['phone_err'] }}" data-sending="{{ $f['sending'] }}">
      @csrf
      <input type="hidden" name="lang" value="{{ $lang }}">
      <input type="hidden" name="page" value="">
      <div class="hp" aria-hidden="true"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></div>

      <label class="fld fld--full"><span>{{ $f['product'] }}</span>
        <select name="product">
          @foreach ($t['products'] as $s => $p)<option value="{{ $p['name'] }}" @selected($s === $selected)>{{ $p['name'] }}</option>@endforeach
          <option value="{{ $f['product_any'] }}" @selected(! $selected)>{{ $f['product_any'] }}</option>
        </select>
      </label>
      <label class="fld"><span>{{ $f['volume'] }}</span><input name="volume" inputmode="numeric" maxlength="20"></label>
      <label class="fld"><span>{{ $f['city'] }}</span><input name="city" maxlength="120" autocomplete="address-level2"></label>
      <label class="fld"><span>{{ $f['name'] }} *</span><input name="name" required maxlength="80" autocomplete="name"></label>
      <label class="fld"><span>{{ $f['company'] }}</span><input name="company" maxlength="120" autocomplete="organization"></label>
      <label class="fld fld--full"><span>{{ $f['phone'] }} *</span><input name="phone" type="tel" required maxlength="20" placeholder="+998 __ ___ __ __" autocomplete="tel" aria-describedby="phone-msg"></label>
      <label class="fld fld--full"><span>{{ $f['comment'] }}</span><textarea name="comment" rows="3" maxlength="1000"></textarea></label>
      <label class="chk fld--full"><input type="checkbox" name="regular" value="1"> <span>{{ $f['regular'] }}</span></label>
      <p class="form__msg fld--full" id="phone-msg" role="status" aria-live="polite" data-msg></p>
      <button class="pill pill--accent pill--lg fld--full" type="submit">{{ $f['submit'] }} →</button>
      <p class="form__consent fld--full">{{ $f['consent'] }}</p>
    </form>
  </div>
</section>
