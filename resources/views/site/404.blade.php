@extends('layouts.site')

@section('content')
<section class="phero phero--404">
  <div class="wrap">
    <h1 class="h-xxl">404.</h1>
    <p class="phero__lead">{{ $t['e404']['title'] }} {{ $t['e404']['text'] }}</p>
    <a class="pill pill--accent pill--lg" href="/{{ $lang }}/">{{ $t['e404']['home'] }} →</a>
  </div>
</section>
@endsection
