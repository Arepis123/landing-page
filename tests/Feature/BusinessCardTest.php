<?php

namespace Tests\Feature;

use App\Support\CardPhoto;
use Tests\TestCase;

class BusinessCardTest extends TestCase
{
    public function test_card_page_renders_contact_details_and_qr(): void
    {
        $site = config('site');

        $this->get('/card')
            ->assertOk()
            ->assertSee($site['card']['name'])
            ->assertSee($site['email'])
            ->assertSee('https://wa.me/'.$site['whatsapp'], false)
            ->assertSee(route('card.vcard'), false)
            ->assertSee('<svg', false)
            ->assertSee('<link rel="canonical" href="https://'.$site['domain'].'/card">', false);
    }

    public function test_vcard_downloads(): void
    {
        $site = config('site');

        $res = $this->get('/card/contact.vcf')->assertOk();

        $this->assertStringStartsWith('text/vcard', $res->headers->get('Content-Type'));
        $this->assertStringContainsString('attachment;', $res->headers->get('Content-Disposition'));
        $body = $res->getContent();
        $this->assertStringContainsString('BEGIN:VCARD', $body);
        $this->assertStringContainsString('FN:'.$site['card']['name'], $body);
        $this->assertStringContainsString('EMAIL;TYPE=WORK:'.$site['email'], $body);
        $this->assertStringContainsString('END:VCARD', $body);

        // Photo is embedded, and every line is folded to the 75-octet vCard limit
        $this->assertStringContainsString('PHOTO;ENCODING=b;TYPE=JPEG:', $body);
        foreach (explode("\r\n", $body) as $line) {
            $this->assertLessThanOrEqual(76, strlen($line));
        }
        $unfolded = str_replace("\r\n ", '', $body);
        preg_match('/PHOTO;ENCODING=b;TYPE=JPEG:(\S+)/', $unfolded, $m);
        $this->assertSame(file_get_contents(CardPhoto::path()), base64_decode($m[1], true));
    }

    public function test_qr_is_prebuilt_for_the_live_domain(): void
    {
        // Production has no QR library, so the page must use the committed SVG (php artisan card:qr)
        $svg = file_get_contents(public_path('images/card/qr.svg'));
        $this->assertStringStartsWith('<svg', $svg);
        $this->assertStringNotContainsString('BaconQrCode', file_get_contents(resource_path('views/card.blade.php')));
        $this->get('/card')->assertSee('viewBox="0 0 220 220"', false);
    }

    public function test_card_shows_photo(): void
    {
        $this->get('/card')->assertSee('/card/photo.jpg?v=', false);
        $this->get('/card/photo.jpg')->assertOk()->assertHeader('Content-Type', 'image/jpeg');
    }

    public function test_phone_profile_has_hero_and_actions(): void
    {
        $site = config('site');

        $this->get('/card')
            ->assertSee('/card/photo-hero.jpg?v=', false)
            ->assertSee('tel:+60132621525', false)
            ->assertSee('Save to contacts');

        // The hero photo must carry no EXIF/GPS metadata
        $this->assertSame('', @exif_read_data(public_path('images/card/photo-hero.jpg'))['SectionsFound'] ?? '');
    }

    public function test_landing_page_canonical_unchanged(): void
    {
        $this->get('/')->assertSee('<link rel="canonical" href="https://'.config('site.domain').'">', false);
    }
}
