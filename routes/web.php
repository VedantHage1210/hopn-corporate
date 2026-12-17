<?php
use App\Http\Controllers\Public\CatalogController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\BlogController;
use App\Http\Controllers\Public\CareerController;
use App\Http\Controllers\Public\StartupController;
use App\Http\Controllers\Public\InvestorController;

use App\Http\Controllers\Public\EventController;
use App\Http\Controllers\Public\IndustryController;
use App\Http\Controllers\Public\CaseStudyController;
use App\Http\Controllers\Public\InnovationDomainController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\LeadController;
use App\Http\Controllers\Public\LegalController;
use App\Http\Controllers\Public\PageController;
use App\Http\Controllers\Public\PartnerController;
use App\Http\Controllers\Public\ProductController;
use App\Http\Controllers\Public\ProgramController;
use App\Http\Controllers\Public\ServiceController;
use App\Http\Controllers\Public\SitemapController;
use App\Http\Controllers\Public\WorkshopController;
use App\Http\Controllers\Public\NewsletterController;
use App\Http\Controllers\Public\ConsultingController;
use App\Http\Controllers\Public\SolutionPageController;
use App\Http\Controllers\Public\AppsController;
use App\Http\Controllers\Public\LabsController;
use Illuminate\Support\Facades\Route;

// Fallback for uploaded files when the `public/storage` symlink is missing (e.g. fresh Railway deploy).
// If the symlink exists, the web server serves the file directly and this route is never hit.
// CVs (career-cv/) are private and are only served through the admin area.
Route::get('/storage/{path}', function (string $path) {
    $path = ltrim($path, '/');
    if (str_contains($path, '..') || str_starts_with($path, 'career-cv/')) {
        abort(404);
    }
    $disk = \Illuminate\Support\Facades\Storage::disk('public');
    abort_unless($disk->exists($path), 404);
    return response()->file($disk->path($path), ['Cache-Control' => 'public, max-age=604800']);
})->where('path', '.*')->name('storage.fallback');


// The home page of the English site is served at "/" by App\Http\Middleware\EnglishWithoutPrefix (it is handled as /en internally).


Route::prefix('{lang}')
    ->whereIn('lang', ['en', 'de', 'ar'])
    ->middleware(['setLocale'])
    ->group(function () {
         
        Route::get('/', [HomeController::class, 'index'])->name('home');
        Route::get('/about', [PageController::class, 'about'])->name('about');

        // Addresses of the old website (still in bookmarks and search results).
        Route::get('/start', fn (string $lang) => redirect()->route('project-brief.show', ['lang' => $lang], 301));
        Route::get('/solutions', fn (string $lang) => redirect()->route('services.index', ['lang' => $lang], 301));
        Route::get('/team', [PageController::class, 'team'])->name('team.index');
        Route::get('/research', [\App\Http\Controllers\Public\ResearchController::class, 'index'])->name('research.index');
        Route::get('/research/publication/{id}', [\App\Http\Controllers\Public\ResearchController::class, 'show'])->name('research.publications.show');
        Route::get('/research/publications/{id}', [\App\Http\Controllers\Public\ResearchController::class, 'show'])->name('research.publications.show.legacy');

        Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
        Route::get('/apply-as-a-company', [ServiceController::class, 'apply'])->name('services.apply');
        Route::get('/collaborate', [PageController::class, 'collaborate'])->name('collaborate.show');
        Route::get('/project-brief', [PageController::class, 'projectBrief'])->name('project-brief.show');
        Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');

        Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
        
        Route::get('/programs', [ProgramController::class, 'index'])->name('programs.index');
        Route::get('/programs/{slug}', [ProgramController::class, 'show'])->name('programs.show');

        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
        
        Route::get('/case-studies', [CaseStudyController::class, 'index'])->name('case-studies.index');
        Route::get('/case-studies/{slug}', [CaseStudyController::class, 'show'])->name('case-studies.show');

        Route::get('/insights', [BlogController::class, 'index'])->name('insights.index');
        Route::get('/insights/category/{slug}', [BlogController::class, 'category'])->name('insights.category');
        Route::get('/insights/{slug}', [BlogController::class, 'show'])->name('insights.show');

        Route::get('/newsroom', [BlogController::class, 'newsroom'])->name('newsroom.index');
        
        Route::get('/partners', [PartnerController::class, 'index'])->name('partners.index');
        Route::get('/partner-inquiry', function () {
            return view('public.partners.inquiry');
        })->name('partner-inquiry.index');

      Route::get('/careers', [CareerController::class, 'index'])->name('careers.index');
Route::get('/careers/track/{token}', [CareerController::class, 'track'])->name('careers.track');
Route::get('/careers/apply', [CareerController::class, 'applyForm'])->name('careers.apply.general');
Route::post('/careers/apply', [CareerController::class, 'applyGeneral'])
    ->middleware(['throttle:5,1', 'turnstile'])
    ->name('careers.apply.general.submit');
Route::get('/careers/{slug}', [CareerController::class, 'show'])->name('careers.show');
Route::post('/careers/{slug}/apply', [CareerController::class, 'apply'])
    ->middleware(['throttle:5,1', 'turnstile'])
    ->name('careers.apply');

        Route::get('/startups', [StartupController::class, 'index'])->name('startups.index');
        Route::get('/investors', [InvestorController::class, 'index'])->name('investors.index');

        Route::get('/events', [EventController::class, 'index'])->name('events.index');
        Route::get('/events/{event}', [EventController::class, 'show'])->where('event', '[A-Za-z0-9_\-]+')->name('events.show');
        Route::post('/event-registration', [LeadController::class, 'eventRegistration'])->middleware(['throttle:5,1', 'turnstile'])->name('leads.event-registration');
        Route::post('/startup-application', [LeadController::class, 'startupApplication'])->middleware(['throttle:5,1', 'turnstile'])->name('leads.startup-application');

        Route::get('/industries', [IndustryController::class, 'index'])->name('industries.index');
        Route::get('/industries/{slug}', [IndustryController::class, 'show'])->name('industries.show');
        
        Route::get('/innovation', [InnovationDomainController::class, 'index'])->name('innovation.index');
        Route::get('/innovation/{slug}', [InnovationDomainController::class, 'show'])->name('innovation.show');
        
        Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
        Route::post('/contact', [ContactController::class, 'submit'])
            ->middleware(['throttle:5,1', 'turnstile'])
            ->name('contact.submit');

        // These addresses only accept form submissions (POST). If a button or an old link opens one of them in the browser (GET),
        // send the visitor to the page that contains the form instead of showing an error.
        Route::get('/request-proposal', fn (string $lang) => redirect(route('contact.index', ['lang' => $lang]) . '#proposal'));
        Route::get('/service-application', fn (string $lang) => redirect(route('services.apply', ['lang' => $lang])));
        Route::get('/book-call', fn (string $lang) => redirect(route('contact.index', ['lang' => $lang])));
        Route::get('/event-registration', fn (string $lang) => redirect(route('events.index', ['lang' => $lang])));
        Route::get('/startup-application', fn (string $lang) => redirect(route('startups.index', ['lang' => $lang])));
        Route::get('/research-collaboration', fn (string $lang) => redirect(route('collaborate.show', ['lang' => $lang])));
        Route::get('/investors/request-deck', fn (string $lang) => redirect(route('investors.index', ['lang' => $lang])));
        Route::get('/training-application', fn (string $lang) => redirect(route('programs.index', ['lang' => $lang])));

        Route::post('/request-proposal', [LeadController::class, 'proposal'])
            ->middleware(['throttle:5,1', 'turnstile'])
            ->name('leads.proposal');
        Route::post('/partner-inquiry', [LeadController::class, 'partnerInquiry'])
            ->middleware(['throttle:5,1', 'turnstile'])
            ->name('leads.partner');

        Route::post('/service-application', [LeadController::class, 'serviceApplication'])
            ->middleware(['throttle:5,1', 'turnstile'])
            ->name('leads.service-application');
        Route::post('/project-brief', [LeadController::class, 'projectBrief'])
            ->middleware(['throttle:5,1', 'turnstile'])
            ->name('leads.project-brief');
        Route::post('/research-collaboration', [LeadController::class, 'researchCollaboration'])
            ->middleware(['throttle:5,1', 'turnstile'])
            ->name('leads.research-collaboration');

        Route::post('/book-call', [LeadController::class, 'bookCall'])->middleware(['throttle:5,1', 'turnstile'])->name('leads.book-call');
        Route::post('/investors/request-deck', [LeadController::class, 'requestDeck'])->middleware(['throttle:5,1', 'turnstile'])->name('investors.request-deck');
        
        Route::get('/training', function () {
            return view('public.training.index');
        })->name('training.index');

        Route::get('/workshops', [WorkshopController::class, 'index'])->name('workshops.index');
        Route::get('/workshops/{slug}/book', [WorkshopController::class, 'book'])->name('workshops.book');
        Route::post('/workshops/{slug}/book', [WorkshopController::class, 'storeBooking'])->middleware(['throttle:5,1', 'turnstile'])->name('workshops.book.store');
        Route::get('/workshops/{slug}', [WorkshopController::class, 'show'])->name('workshops.show');

        Route::get('/apps', [AppsController::class, 'index'])->name('apps.index');
        Route::get('/apps/{slug}', [AppsController::class, 'show'])->name('apps.show');

        Route::get('/labs', [LabsController::class, 'index'])->name('labs.index');

        Route::get('/consulting', [ConsultingController::class, 'index'])->name('consulting.index');
        Route::get('/consulting/experts/{id}/book', [ConsultingController::class, 'book'])->name('consulting.book');
        Route::post('/consulting/experts/{id}/book', [ConsultingController::class, 'storeBooking'])->middleware(['throttle:5,1', 'turnstile'])->name('consulting.book.store');
        Route::get('/consulting/experts/{id}', [ConsultingController::class, 'showExpert'])->name('consulting.expert');

        Route::get('/engineering', function (string $lang) {
            return app(SolutionPageController::class)->show($lang, 'engineering-as-a-service');
        })->name('engineering.index');

        Route::get('/digital-twins', function (string $lang) {
            return app(SolutionPageController::class)->show($lang, 'digital-twins-oems');
        })->name('digital-twins.index');

        Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->middleware(['throttle:5,1', 'turnstile'])->name('newsletter.subscribe');
        Route::get('/newsletter/confirm/{token}', [NewsletterController::class, 'confirm'])->name('newsletter.confirm');

        Route::post('/training-application', [LeadController::class, 'trainingApplication'])
            ->middleware(['throttle:5,1', 'turnstile'])
            ->name('leads.training');


        
        Route::get('/legal/impressum', [LegalController::class, 'impressum'])->name('legal.impressum');
        Route::get('/legal/privacy-policy', [LegalController::class, 'privacy'])->name('legal.privacy');
        Route::get('/legal/cookie-policy', [LegalController::class, 'cookie'])->name('legal.cookie');
        Route::get('/security', [LegalController::class, 'security'])->name('legal.security');
        
        // Public Page Show Route (Localized)
        Route::get('/page/{slug}', [PageController::class, 'show'])->name('pages.show');
        Route::get('/page/{slug}/preview', [PageController::class, 'preview'])->name('pages.preview')->middleware('signed');
    });

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::get('/robots.txt', function (\App\Services\SettingsService $settings) {
    $default = "User-agent: *\nAllow: /\nSitemap: " . url('/sitemap.xml');
    return response($settings->get('robots_txt', $default) ?: $default, 200)
        ->header('Content-Type', 'text/plain');
})->name('robots');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware(['verified'])->name('dashboard');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Hero videos. Served through Laravel (instead of directly from /videos) because phones ask for videos in pieces ("Range" requests):
// simple servers such as `php artisan serve` do not answer those, and then the video never starts on a phone.
Route::get('/media/video/{file}', function (string $file) {
    $path = public_path('videos/' . $file);
    abort_unless(is_file($path), 404);
    return response()->file($path, [
        'Content-Type'  => 'video/mp4',
        'Cache-Control' => 'public, max-age=2592000',
    ]);
})->where('file', '[A-Za-z0-9_\-]+\.mp4')
  // a video needs no session, cookies or CSRF: without them the answer can be cached by browsers and CDNs
  ->withoutMiddleware([
      \App\Http\Middleware\EncryptCookies::class,
      \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
      \Illuminate\Session\Middleware\StartSession::class,
      \App\Http\Middleware\CaptureUtmParameters::class,
      \Illuminate\View\Middleware\ShareErrorsFromSession::class,
      \App\Http\Middleware\VerifyCsrfToken::class,
      \App\Http\Middleware\HandleRedirects::class,
  ])
  ->name('media.video');
