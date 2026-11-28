<?php

use Illuminate\Foundation\Inspiring;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Support\Facades\Artisan;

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
