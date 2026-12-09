<?php

use App\Http\Controllers\ProgressPageController;
use App\Livewire\Admin;
use App\Support\CardPhoto;
use App\Support\LandingContent;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Digital business card: a standalone page to share by link or QR code.
Route::view('/card', 'card')->name('card');

// Card headshot: the photo uploaded in admin, or the one that ships with the site.
Route::get('/card/{variant}.jpg', fn (string $variant) => response()->file(CardPhoto::path($variant), [
    'Cache-Control' => 'public, max-age=31536000, immutable', // the URL carries ?v=, so a new photo gets a new URL
]))->whereIn('variant', array_keys(CardPhoto::VARIANTS))->name('card.photo');

// Client progress pages: shared by link, kept out of search results. Managed in admin.
Route::get('/progress/{page}', [ProgressPageController::class, 'show'])->middleware('noindex')->name('progress.show');
Route::permanentRedirect('/skim-progress', '/progress/skim');

Route::get('/card/contact.vcf', function () {
    $site = config('site');
    $card = $site['card'];
    $esc = fn (?string $v) => str_replace([',', ';', "\n"], ['\,', '\;', '\n'], (string) $v);

    $lines = array_filter([
        'BEGIN:VCARD',
        'VERSION:3.0',
        'FN:'.$esc($card['name']),
        'N:'.$esc($card['name']).';;;;',
        'ORG:'.$esc($site['name']),
        'TITLE:'.$esc($card['title']),
        'TEL;TYPE=CELL,VOICE:'.$site['phone'],
        'EMAIL;TYPE=WORK:'.$site['email'],
        'URL:https://'.$site['domain'],
        'ADR;TYPE=WORK:;;;Kajang;Selangor;;Malaysia',
        $card['linkedin'] ? 'X-SOCIALPROFILE;TYPE=linkedin:'.$card['linkedin'] : null,
        is_file($photo = CardPhoto::path())
            ? 'PHOTO;ENCODING=b;TYPE=JPEG:'.base64_encode(file_get_contents($photo))
            : null,
        'END:VCARD',
    ]);

    // vCard lines over 75 octets must be folded (CRLF + space) or some phones drop the field
    $lines = array_map(fn ($l) => rtrim(chunk_split($l, 75, "\r\n "), "\r\n "), $lines);

    return response(implode("\r\n", $lines)."\r\n", 200, [
        'Content-Type' => 'text/vcard; charset=utf-8',
        'Content-Disposition' => 'attachment; filename="'.str($card['name'])->slug().'.vcf"',
    ]);
})->name('card.vcard');

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
| Signed-in team members manage the site from /admin. There is no public
| sign-up: the first account comes from `php artisan admin:create`, and
| everyone else is invited from the Team page.
*/
Route::prefix('admin')->name('admin.')->middleware('noindex')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::livewire('/login', Admin\Auth\Login::class)->name('login');
        Route::livewire('/forgot-password', Admin\Auth\ForgotPassword::class)->name('password.request');
    });

    Route::middleware('auth')->group(function () {
        Route::livewire('/', Admin\Dashboard::class)->name('dashboard');

        Route::livewire('/enquiries', Admin\Enquiries\Index::class)->name('enquiries.index');
        Route::livewire('/enquiries/{enquiry}', Admin\Enquiries\Show::class)->name('enquiries.show');

        Route::livewire('/progress', Admin\Progress\Index::class)->name('progress.index');
        Route::livewire('/progress/{page:id}', Admin\Progress\Edit::class)->name('progress.edit');

        Route::livewire('/landing', Admin\Landing\Index::class)->name('landing.index');
        Route::livewire('/landing/{section}', Admin\Landing\Edit::class)
            ->whereIn('section', array_keys(LandingContent::sections()))->name('landing.edit');

        Route::livewire('/company', Admin\Company::class)->name('company');
        Route::livewire('/team', Admin\Team::class)->name('team');
        Route::livewire('/account', Admin\Account::class)->name('account');

        Route::post('/logout', function () {
            Auth::guard('web')->logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();

            return redirect()->route('admin.login');
        })->name('logout');
    });
});

// Named password.reset because Laravel's "forgot password" e-mail links to that name. Invitations use it too.
Route::livewire('/admin/reset-password/{token}', Admin\Auth\ResetPassword::class)
    ->middleware(['guest', 'noindex'])->name('password.reset');
