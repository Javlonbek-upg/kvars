<?php

use App\Http\Controllers\LeadAdminController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

$langs = 'ru|uz|en';
$default = config('site.default_lang');

// Home URLs keep the trailing slash (/ru/ is canonical); redirect() would strip it, so use away().
Route::get('/', fn () => redirect()->away("/$default/", 301));

Route::get('/sitemap.xml', [SiteController::class, 'sitemap']);
Route::post('/lead', [LeadController::class, 'store']);
Route::get('/admin/leads', [LeadAdminController::class, 'index'])->middleware('admin.basic');

// Old Yii URLs → new ones (keeps any links and bookmarks working).
Route::get('/{lang}/site/product-details/{old}', function (string $lang, string $old) {
    $new = ['quruq-qum' => 'dry-quartz-sand', 'elangan-hl-qum' => 'screened-wet-sand', 'karerni-zidan-hl-qum' => 'quarry-wet-sand'][$old];

    return redirect("/$lang/products/$new", 301);
})->where(['lang' => $langs, 'old' => 'quruq-qum|elangan-hl-qum|karerni-zidan-hl-qum']);
Route::get('/{lang}/site/{p}', fn (string $lang, string $p) => redirect("/$lang/".($p === 'about' ? 'about' : 'contacts'), 301))
    ->where(['lang' => $langs, 'p' => 'about|contact']);
Route::get('/{lang}/catalog/{index?}', fn (string $lang) => redirect("/$lang/products", 301))
    ->where(['lang' => $langs, 'index' => 'index']);
Route::get('/{lang}/site/{index?}', fn (string $lang) => redirect()->away("/$lang/", 301))
    ->where(['lang' => $langs, 'index' => 'index']);
Route::get('/site/{index?}', fn () => redirect()->away("/$default/", 301))->where('index', 'index');

// Site pages. Anything else gets the 404 page (see App\Exceptions\Handler).
Route::get('/{lang}', [SiteController::class, 'home'])->where('lang', $langs);
Route::get('/{lang}/{page}', [SiteController::class, 'page'])
    ->where(['lang' => $langs, 'page' => implode('|', array_keys(SiteController::PAGES))]);
Route::get('/{lang}/products/{slug}', [SiteController::class, 'product'])
    ->where(['lang' => $langs, 'slug' => '[a-z0-9-]+']);
