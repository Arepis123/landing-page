<?php

use App\Models\User;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Builds the business card's QR code once, as a file that is committed with the site.
// Run it locally (bacon/bacon-qr-code is a dev dependency) whenever SITE_DOMAIN changes.
Artisan::command('card:qr', function () {
    $url = 'https://'.config('site.domain').'/card';
    $svg = (new Writer(new ImageRenderer(new RendererStyle(220, 0), new SvgImageBackEnd)))->writeString($url);
    // Drop the XML prolog so the SVG can be inlined straight into the page
    $svg = trim(preg_replace('/^<\?xml[^>]*\?>/', '', $svg));
    file_put_contents(public_path('images/card/qr.svg'), $svg."\n");
    $this->info("Wrote public/images/card/qr.svg for {$url}");
})->purpose('Generate the /card QR code SVG');

// The first admin account. Everyone else is invited from the Team page in admin.
Artisan::command('admin:create {--name=} {--email=}', function () {
    $name = $this->option('name') ?: text('Name', required: true);
    $email = Str::lower(trim($this->option('email') ?: text('E-mail', required: true,
        validate: fn (string $v) => filter_var($v, FILTER_VALIDATE_EMAIL) ? null : 'Enter a valid e-mail address.')));

    if (User::where('email', $email)->exists()) {
        $this->error("There is already an account for {$email}. Use \"Forgot password\" on the sign-in page to get back in.");

        return 1;
    }

    $secret = password('Password', required: true, hint: 'At least 10 characters.',
        validate: fn (string $v) => mb_strlen($v) >= 10 ? null : 'Use at least 10 characters.');

    User::forceCreate(['name' => $name, 'email' => $email, 'password' => $secret, 'email_verified_at' => now()]);

    $this->info("Account created for {$email}. Sign in at ".route('admin.login'));
})->purpose('Create an admin account');
