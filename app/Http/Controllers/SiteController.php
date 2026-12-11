<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\App;

class SiteController extends Controller
{
    /** Inner pages: URL segment => sections shown under the page header (the quote form is always added). */
    public const PAGES = [
        'products' => ['products', 'process'],
        'applications' => ['applications', 'products'],
        'quality' => ['quality', 'process'],
        'about' => ['about', 'process', 'partners'],
        'contacts' => [],
    ];

    public function home(string $lang): Response
    {
        $t = $this->texts($lang);
        $base = config('site.base_url');

        return $this->render('site.home', $lang, '/', [
            'bodyClass' => 'is-home',
            'schema' => [[
                '@type' => ['Organization', 'LocalBusiness'],
                '@id' => "$base/#org",
                'name' => 'MERIT KVARS',
                'url' => "$base/$lang/",
                'logo' => "$base/assets/img/logo.png",
                'image' => "$base/assets/img/og.jpg",
                'telephone' => config('site.phone'),
                'email' => config('site.email'),
                'description' => $t['meta']['desc'],
                'parentOrganization' => ['@type' => 'Organization', 'name' => 'Merit Group'],
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => $t['contacts']['address'],
                    'addressLocality' => 'Tashkent',
                    'addressCountry' => 'UZ',
                ],
                'areaServed' => 'UZ',
                'sameAs' => [],
            ]],
        ]);
    }

    public function page(string $lang, string $page): Response
    {
        $t = $this->texts($lang);
        $base = config('site.base_url');
        $h1 = $t['nav'][$page === 'applications' ? 'apps' : $page];
        [$pageTitle, $pageDesc] = $t['pages'][$page];
        $lead = match ($page) {
            'products' => $t['products_lead'],
            'applications' => $t['pages']['applications'][2],
            'quality' => $t['quality']['lead'],
            'about' => $t['about']['lead'],
            'contacts' => $t['form']['lead'],
        };

        $schema = [[
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'MERIT KVARS', 'item' => "$base/$lang/"],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $h1],
            ],
        ]];
        if ($page === 'contacts') {
            $schema[] = [
                '@type' => 'FAQPage',
                'mainEntity' => array_map(fn ($q) => [
                    '@type' => 'Question',
                    'name' => $q[0],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q[1]],
                ], $t['faq']['items']),
            ];
        }

        return $this->render('site.page', $lang, "/$page", [
            'page' => $page,
            'h1' => $h1,
            'lead' => $lead,
            'sections' => self::PAGES[$page],
            'pageTitle' => $pageTitle,
            'pageDesc' => $pageDesc,
            'schema' => $schema,
        ]);
    }

    public function product(string $lang, string $slug): Response
    {
        $t = $this->texts($lang);
        abort_unless(isset($t['products'][$slug]), 404);

        $p = $t['products'][$slug];
        $base = config('site.base_url');

        return $this->render('site.product', $lang, "/products/$slug", [
            'slug' => $slug,
            'p' => $p,
            'pageTitle' => $p['name'].' — MERIT KVARS',
            'pageDesc' => $p['meta'],
            'schema' => [
                [
                    '@type' => 'Product',
                    'name' => $p['name'],
                    'description' => $p['meta'],
                    'image' => "$base/assets/img/".product_img($slug).'.jpg',
                    'brand' => ['@type' => 'Brand', 'name' => 'MERIT KVARS'],
                    'manufacturer' => ['@type' => 'Organization', 'name' => 'MERIT KVARS', 'url' => "$base/$lang/"],
                    'additionalProperty' => array_map(fn ($s) => ['@type' => 'PropertyValue', 'name' => $s[0], 'value' => $s[1]], $p['specs']),
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'MERIT KVARS', 'item' => "$base/$lang/"],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => $t['nav']['products'], 'item' => "$base/$lang/products"],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $p['name']],
                    ],
                ],
            ],
        ]);
    }

    public function sitemap(): Response
    {
        $paths = ['/', ...array_map(fn ($p) => "/$p", array_keys(self::PAGES))];
        foreach (array_keys($this->texts(config('site.default_lang'))['products']) as $slug) {
            $paths[] = "/products/$slug";
        }

        return response()
            ->view('sitemap', [
                'paths' => $paths,
                'langs' => config('site.langs'),
                'base' => config('site.base_url'),
                'defaultLang' => config('site.default_lang'),
            ])
            ->header('Content-Type', 'application/xml; charset=utf-8');
    }

    /** 404 page in the language of the requested URL (rendered by the exception handler). */
    public function notFound(Request $request): Response
    {
        $first = $request->segment(1);
        $lang = in_array($first, config('site.langs'), true) ? $first : config('site.default_lang');

        return $this->render('site.404', $lang, '/', [
            'is404' => true,
            'pageTitle' => $this->texts($lang)['e404']['title'].' — MERIT KVARS',
        ], 404);
    }

    /** All texts of one language: lang/{ru,uz,en}/site.php */
    private function texts(string $lang): array
    {
        return trans('site', [], $lang);
    }

    private function render(string $view, string $lang, string $alt, array $data = [], int $status = 200): Response
    {
        App::setLocale($lang);

        $data += ['pageTitle' => null, 'pageDesc' => null, 'bodyClass' => '', 'schema' => null, 'is404' => false];
        $data['schema'] = $data['schema'] ? json_ld(['@context' => 'https://schema.org', '@graph' => $data['schema']]) : '';

        return response()->view($view, [
            'cfg' => config('site'),
            't' => $this->texts($lang),
            'lang' => $lang,
            'alt' => $alt,           // path without the language prefix, for hreflang / language switcher
        ] + $data, $status);
    }
}
