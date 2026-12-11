{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
@foreach ($paths as $p)
@foreach ($langs as $l)
  <url>
    <loc>{{ "$base/$l$p" }}</loc>
@foreach ($langs as $l2)
    <xhtml:link rel="alternate" hreflang="{{ $l2 }}" href="{{ "$base/$l2$p" }}"/>
@endforeach
    <xhtml:link rel="alternate" hreflang="x-default" href="{{ "$base/$defaultLang$p" }}"/>
    <changefreq>monthly</changefreq>
    <priority>{{ $p === '/' ? '1.0' : '0.8' }}</priority>
  </url>
@endforeach
@endforeach
</urlset>
