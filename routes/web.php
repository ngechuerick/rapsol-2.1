<?php

use App\Http\Controllers\CareersController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ServicesController;
use App\Support\Site;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('home'))->name('');
Route::get('/about', fn () => view('about'))->name('about');
// Route::get('/gallery', fn () => view('gallery'))->name('gallery');

Route::get('/services', [ServicesController::class, 'index'])->name('services');
Route::get('/services/{slug}', [ServicesController::class, 'show'])->name('services.show');

Route::get('/careers', [CareersController::class, 'index'])->name('careers');
Route::get('/careers/{slug}', [CareersController::class, 'show'])->name('careers.show');

Route::get('/contact', [ContactController::class, 'show'])->name('contact');

// Forms that send email. Limited to 5 submissions a minute per visitor so
// the inbox cannot be flooded.
Route::middleware('throttle:5,1')->group(function () {
    Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');
    Route::post('/newsletter', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');
    Route::post('/careers/{slug}/apply', [CareersController::class, 'apply'])->name('careers.apply');
});

// Legal pages
Route::get('/privacy', fn () => view('privacy'))->name('privacy');
Route::get('/terms', fn () => view('terms'))->name('terms');
Route::get('/cookie-policy', fn () => view('cookie-policy'))->name('cookie-policy');

// Sitemap for search engines, built from the pages above so it never goes
// stale. robots.txt points here.
Route::get('/sitemap.xml', function () {
    $paths = ['/', '/about', '/services', '/careers', '/contact', '/privacy', '/terms', '/cookie-policy'];

    // The gallery is listed only while its route above is switched on.
    if (Route::has('gallery')) {
        $paths[] = '/gallery';
    }

    foreach (ServicesController::allServices() as $service) {
        $paths[] = '/services/' . $service['slug'];
    }

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
        . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

    foreach ($paths as $path) {
        $xml .= '  <url><loc>' . e(Site::url($path)) . '</loc></url>' . "\n";
    }

    return response($xml . '</urlset>' . "\n", 200, ['Content-Type' => 'application/xml']);
})->name('sitemap');

Route::get('/robots.txt', fn () => response(
    "User-agent: *\nDisallow:\n\nSitemap: " . Site::url('sitemap.xml') . "\n",
    200,
    ['Content-Type' => 'text/plain'],
));

// The blog is switched off until it has Rapsoltech's own articles: the posts
// in BlogController are still sample content. To bring it back, restore
// these two routes and the Blog links in the navbar and footer.
//
// Route::get('/blog',        [\App\Http\Controllers\BlogController::class, 'index'])->name('blog');
// Route::get('/blog/{slug}', [\App\Http\Controllers\BlogController::class, 'show'])->name('blog.show');
