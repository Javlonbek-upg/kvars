<section class="sec sec--sand" aria-labelledby="faq-title" id="faq">
  <div class="wrap faq">
    <h2 class="h-xl" id="faq-title" data-in>{{ $t['faq']['title'] }}</h2>
    <div>
      @foreach ($t['faq']['items'] as [$q, $a])
        <details class="qa" data-in><summary>{{ $q }}</summary><p>{{ $a }}</p></details>
      @endforeach
    </div>
  </div>
</section>
