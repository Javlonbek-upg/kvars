<?php

if (! function_exists('site_asset')) {
    /** Versioned asset URL so browsers pick up changes: /assets/css/site.css?v=1702300000 */
    function site_asset(string $path): string
    {
        $file = public_path('assets/'.$path);

        return '/assets/'.$path.(is_file($file) ? '?v='.filemtime($file) : '');
    }
}

if (! function_exists('pic')) {
    /** <picture> with WebP + JPEG fallback and intrinsic size (no layout shift). */
    function pic(string $name, string $alt, string $class = '', bool $lazy = true): string
    {
        $jpg = public_path("assets/img/$name.jpg");
        [$w, $h] = is_file($jpg) ? getimagesize($jpg) : [0, 0];
        $loading = $lazy ? 'loading="lazy" decoding="async"' : 'fetchpriority="high"';

        return '<picture><source type="image/webp" srcset="'.site_asset("img/$name.webp").'">'
            .'<img src="'.site_asset("img/$name.jpg").'" alt="'.e($alt)."\" width=\"$w\" height=\"$h\" $loading"
            .($class ? ' class="'.e($class).'"' : '').'></picture>';
    }
}

if (! function_exists('product_img')) {
    /** Product slug → photo used for it. */
    function product_img(string $slug): string
    {
        return [
            'dry-quartz-sand' => 'product-dry',
            'screened-wet-sand' => 'product-screened',
            'quarry-wet-sand' => 'product-quarry',
        ][$slug] ?? 'product-dry';
    }
}

if (! function_exists('json_ld')) {
    function json_ld(array $data): string
    {
        return '<script type="application/ld+json">'
            .json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG)
            .'</script>';
    }
}
