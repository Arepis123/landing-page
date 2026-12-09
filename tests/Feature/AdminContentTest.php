<?php

namespace Tests\Feature;

use App\Livewire\Admin\Account;
use App\Livewire\Admin\Company;
use App\Livewire\Admin\Enquiries\Index as EnquiriesIndex;
use App\Livewire\Admin\Enquiries\Show as EnquiryShow;
use App\Livewire\Admin\Landing\Edit as LandingEdit;
use App\Livewire\ContactForm;
use App\Models\Enquiry;
use App\Models\User;
use App\Support\CardPhoto;
use App\Support\LandingContent;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AdminContentTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        RateLimiter::clear('contact:127.0.0.1');
        config(['services.turnstile.site_key' => null, 'services.turnstile.secret_key' => null]);
    }

    private function sendEnquiry(): void
    {
        $form = Livewire::test(ContactForm::class);
        $this->travel(ContactForm::MIN_SECONDS + 1)->seconds();

        $form->set('name', 'Aisyah Rahman')
            ->set('email', 'aisyah@example.com')
            ->set('phone', '013-262 1525')
            ->set('service', 'Custom business system')
            ->set('message', 'We need a portal to replace our spreadsheet-based claims process.')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('sent', true);
    }

    public function test_contact_form_enquiries_land_in_the_inbox(): void
    {
        Mail::fake();
        $this->sendEnquiry();

        $enquiry = Enquiry::sole();
        $this->assertSame('Aisyah Rahman', $enquiry->name);
        $this->assertNull($enquiry->company);
        $this->assertTrue($enquiry->isUnread());
        $this->assertSame('https://wa.me/60132621525', $enquiry->whatsappUrl());
    }

    public function test_enquiry_is_kept_even_when_the_email_fails(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('SMTP down'));
        $this->sendEnquiry();

        $this->assertSame(1, Enquiry::count());
    }

    public function test_inbox_lists_searches_and_marks_enquiries_read(): void
    {
        $this->actingAs(User::factory()->create());
        $a = Enquiry::create(['name' => 'Aisyah', 'email' => 'a@example.com', 'service' => 'Automation & bots', 'message' => 'Payslip splitting please']);
        Enquiry::create(['name' => 'Badrul', 'email' => 'b@example.com', 'service' => 'Maintenance & support', 'message' => 'Our old system needs care']);

        $this->get('/admin')->assertSee('Aisyah')->assertSee('Badrul');

        Livewire::test(EnquiriesIndex::class)
            ->assertSee('Aisyah')->assertSee('Badrul')
            ->set('search', 'payslip')
            ->assertSee('Aisyah')->assertDontSee('Badrul');

        Livewire::test(EnquiryShow::class, ['enquiry' => $a])->assertSee('Payslip splitting please');
        $this->assertFalse($a->fresh()->isUnread());

        Livewire::test(EnquiriesIndex::class)->set('filter', 'unread')
            ->assertDontSee('Aisyah')->assertSee('Badrul')
            ->call('markAllRead');
        $this->assertSame(0, Enquiry::unread()->count());

        Livewire::test(EnquiryShow::class, ['enquiry' => $a])->call('delete')->assertRedirect('/admin/enquiries');
        $this->assertModelMissing($a);
    }

    public function test_landing_page_shows_edited_content_and_can_go_back(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(LandingEdit::class, ['section' => 'faqs'])
            ->set('items.0.q', 'Do you build mobile apps?')
            ->set('items.0.a', 'Yes, as responsive web apps that work on any phone since {since}.')
            ->call('save')
            ->assertHasNoErrors();

        $this->get('/')->assertSee('Do you build mobile apps?')
            ->assertSee('work on any phone since '.config('site.since').'.')
            ->assertDontSee('What kind of systems do you build?');

        Livewire::test(LandingEdit::class, ['section' => 'faqs'])->call('resetToDefault');
        $this->get('/')->assertSee('What kind of systems do you build?');
    }

    public function test_new_projects_get_a_key_and_show_in_the_capability_table(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(LandingEdit::class, ['section' => 'projects'])
            ->call('add')
            ->set('items.5.name', 'e-Permit')
            ->set('items.5.icon', 'identification')
            ->set('items.5.purpose', 'Work permit tracking')
            ->set('items.5.summary', 'Tracks every work permit.')
            ->set('items.5.users', 'Staff')
            ->set('items.5.scale', '6 data models')
            ->set('items.5.features', "Expiry alerts\n\nBulk renewals\n")
            ->set('items.5.tech', 'Laravel')
            ->call('save')
            ->assertHasNoErrors();

        $project = collect(LandingContent::raw('projects'))->firstWhere('name', 'e-Permit');
        $this->assertSame('e-permit', $project['key']);
        $this->assertSame(['Expiry alerts', 'Bulk renewals'], $project['features']);
        $this->assertSame('esalary', LandingContent::raw('projects')[0]['key']); // existing keys kept

        Livewire::test(LandingEdit::class, ['section' => 'matrix'])
            ->set('items.0.projects', ['esalary', 'e-permit'])
            ->call('save')
            ->assertHasNoErrors();

        $this->get('/')->assertSee('Six systems,')->assertSee('Work permit tracking');
    }

    public function test_landing_editor_validates_fields(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(LandingEdit::class, ['section' => 'stats'])
            ->set('items.0.value', 'lots')
            ->set('items.1.label', '')
            ->call('save')
            ->assertHasErrors(['items.0.value', 'items.1.label'])
            ->assertSee('The number field format is invalid.')
            ->assertSee('The description field is required.');

        Livewire::test(LandingEdit::class, ['section' => 'projects'])
            ->set('items.0.icon', 'not-an-icon')
            ->call('save')
            ->assertHasErrors('items.0.icon');

        $this->assertFalse(LandingContent::isCustomised('stats'));
    }

    public function test_company_and_card_details_update_the_site(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(Company::class)
            ->set('company.phone', '+60 12-345 6789')
            ->set('company.email', 'hello@example.com')
            ->set('card.title', 'Managing Director')
            ->set('card.github', '')
            ->call('save')
            ->assertHasNoErrors();

        $this->get('/card')->assertSee('Managing Director')->assertSee('+60 12-345 6789');
        $this->get('/')->assertSee('hello@example.com');
        $this->get('/card/contact.vcf')->assertSee('TITLE:Managing Director', false);

        Livewire::test(Company::class)->set('company.whatsapp', '+60 12')->call('save')->assertHasErrors('company.whatsapp');
    }

    public function test_card_photo_upload_is_cropped_and_served(): void
    {
        Storage::fake('local');
        $this->actingAs(User::factory()->create());

        Livewire::test(Company::class)
            ->set('photo', UploadedFile::fake()->image('me.jpg', 800, 1200))
            ->assertHasNoErrors();

        $this->assertTrue(CardPhoto::isCustom());
        [$w, $h] = getimagesize(CardPhoto::path());
        $this->assertSame([400, 400], [$w, $h]);
        [$w, $h] = getimagesize(CardPhoto::path('photo-hero'));
        $this->assertSame([900, 945], [$w, $h]);

        $this->get('/card/photo.jpg')->assertOk();

        Livewire::test(Company::class)->call('resetPhoto');
        $this->assertSame(public_path('images/card/photo.jpg'), CardPhoto::path());

        Livewire::test(Company::class)
            ->set('photo', UploadedFile::fake()->image('tiny.jpg', 100, 100))
            ->assertHasErrors('photo');
    }

    public function test_forms_tell_the_browser_when_changes_are_saved(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(LandingEdit::class, ['section' => 'faqs'])
            ->assertSeeHtml('x-data="unsavedChanges(')
            ->call('save')->assertSet('savedVersion', 1)
            ->call('resetToDefault')->assertSet('savedVersion', 2);

        Livewire::test(Company::class)
            ->set('company.email', 'not an e-mail')->call('save')->assertSet('savedVersion', 0)
            ->set('company.email', 'hello@example.com')->call('save')->assertSet('savedVersion', 1);

        // The account page has two forms, and each save covers only its own fields.
        Livewire::test(Account::class)
            ->call('saveProfile')
            ->assertSet('savedFields', ['name', 'email'])
            ->set('current_password', 'password')
            ->set('password', 'a-new-password-1')
            ->set('password_confirmation', 'a-new-password-1')
            ->call('savePassword')
            ->assertHasNoErrors()
            ->assertSet('savedVersion', 2)
            ->assertSet('savedFields', ['current_password', 'password', 'password_confirmation']);
    }
}
