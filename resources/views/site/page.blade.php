{{-- Inner page: products | applications | quality | about | contacts --}}
@extends('layouts.site')

@section('content')
<section class="phero">
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="/{{ $lang }}/">MERIT KVARS</a> / <span aria-current="page">{{ $h1 }}</span></nav>
    <h1 class="h-xxl">{{ $h1 }}.</h1>
    <p class="phero__lead">{{ $lead }}</p>
  </div>
</section>
{{-- only the first section repeats the page title, so it drops its own heading --}}
@foreach ($sections as $i => $s)
  @include("sections.$s", ['inner' => $i === 0])
@endforeach
@include('partials.quote')
@if ($page === 'contacts')
  @include('sections.faq')
@endif
@endsection
