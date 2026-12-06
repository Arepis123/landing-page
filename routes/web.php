<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Digital business card: a standalone page to share by link or QR code.
Route::view('/card', 'card')->name('card');

// SKIM 2.0 client progress dashboard: a standalone page shared by link, kept out of search results.
Route::get('/skim-progress', fn () => response()->view('skim-progress')->header('X-Robots-Tag', 'noindex, nofollow'))
    ->name('skim-progress');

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
        is_file($photo = public_path('images/card/photo.jpg'))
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
