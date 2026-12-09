<?php

namespace Tests\Feature;

use App\Enums\ProgressStage;
use App\Livewire\Admin\Progress\Edit;
use App\Livewire\Admin\Progress\Index;
use App\Models\ProgressPage;
use App\Models\User;
use Livewire\Livewire;
use Tests\TestCase;

class ProgressPageTest extends TestCase
{
    public function test_skim_page_is_imported_with_its_modules_and_roadmap(): void
    {
        $res = $this->get('/progress/skim')->assertOk();

        $res->assertSeeInOrder(['Contractor', 'Labour', 'Local Transfer', 'VDR', 'G1G3', 'Renewal', 'Finance', 'Report', 'Configuration'])
            ->assertSee('SKIM')
            ->assertDontSee('SKIM 2.0')
            ->assertSee('The nine modules of SKIM.')
            ->assertSee('Roadmap')
            ->assertSee('Project charter')
            ->assertSee('Module progress')
            ->assertSee('Questions or feedback on this update?')
            ->assertSee('Updated 8 Dec 2026')
            ->assertSee('data-flux-progress', false);
    }

    public function test_old_skim_link_redirects(): void
    {
        $this->get('/skim-progress')->assertStatus(301)->assertRedirect('/progress/skim');
    }

    public function test_progress_pages_are_kept_out_of_search_results(): void
    {
        $this->get('/progress/skim')
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('<link rel="canonical" href="https://'.config('site.domain').'/progress/skim">', false);
    }

    public function test_drafts_are_hidden_from_the_public_but_not_from_admins(): void
    {
        ProgressPage::where('slug', 'skim')->update(['is_published' => false]);

        $this->get('/progress/skim')->assertNotFound();
        $this->actingAs(User::factory()->create())->get('/progress/skim')->assertOk()->assertSee('Draft preview');
    }

    public function test_landing_page_does_not_link_to_progress_pages(): void
    {
        $res = $this->get('/')->assertOk()->assertDontSee('/progress/', false);

        $this->assertFalse($res->headers->has('X-Robots-Tag'));
    }

    public function test_admin_creates_a_page_as_a_draft_with_a_roadmap(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(Index::class)
            ->set('name', 'Acme Portal')
            ->assertSet('slug', 'acme-portal')
            ->call('create')
            ->assertHasNoErrors();

        $page = ProgressPage::where('slug', 'acme-portal')->firstOrFail();
        $this->assertFalse($page->is_published);
        $this->assertCount(6, $page->phases);
    }

    public function test_admin_edits_modules_and_roadmap(): void
    {
        $this->actingAs(User::factory()->create());
        $page = ProgressPage::where('slug', 'skim')->firstOrFail();

        $component = Livewire::test(Edit::class, ['page' => $page])
            ->set('modules.0.percent', 40)
            ->set('modules.0.status', 'review')
            ->call('move', 'modules', 1, -1) // Labour above Contractor
            ->call('remove', 'modules', 8)   // Configuration
            ->call('addModule')
            ->set('modules.8.name', 'Mobile app')
            ->set('modules.8.icon', 'device-phone-mobile')
            ->set('modules.8.percent', 5)
            ->set('phases.1.summary', 'Screens agreed for Contractor and Labour')
            ->call('save')
            ->assertHasNoErrors();

        $modules = $page->fresh()->modules;
        $this->assertSame(['Labour', 'Contractor'], $modules->take(2)->pluck('name')->all());
        $this->assertSame(40, $modules[1]->percent);
        $this->assertSame('Mobile app', $modules->last()->name);
        $this->assertNotContains('Configuration', $modules->pluck('name'));

        $this->get('/progress/skim')
            ->assertSee('Ready for review')
            ->assertSee('Mobile app')
            ->assertSee('Screens agreed for Contractor and Labour')
            ->assertSee('Updated '.now()->format('j M Y'));
    }

    public function test_module_progress_is_set_with_a_slider_and_a_number_on_the_same_value(): void
    {
        $this->actingAs(User::factory()->create());

        $html = Livewire::test(Edit::class, ['page' => ProgressPage::where('slug', 'skim')->first()])->html();

        $this->assertSame(18, substr_count($html, '<ui-slider')); // screen design + development for nine modules
        $this->assertSame(2, substr_count($html, 'wire:model="modules.0.design_percent"')); // slider + number box
        $this->assertSame(2, substr_count($html, 'wire:model="modules.0.percent"'));
        $this->assertStringContainsString('big-step="10"', $html);
    }

    public function test_editor_rejects_bad_values(): void
    {
        $this->actingAs(User::factory()->create());
        ProgressPage::create(['slug' => 'taken', 'name' => 'Taken']);

        Livewire::test(Edit::class, ['page' => ProgressPage::where('slug', 'skim')->first()])
            ->set('slug', 'taken')
            ->set('stage', 'testing')
            ->set('modules.0.percent', 150)
            ->set('modules.0.design_percent', -1)
            ->set('modules.0.icon', 'not-an-icon')
            ->set('phases.0.status', 'finished')
            ->call('save')
            ->assertHasErrors(['slug', 'stage', 'modules.0.percent', 'modules.0.design_percent', 'modules.0.icon', 'phases.0.status'])
            ->assertSee('The module 1 development field must not be greater than 100.')
            ->assertSee('The module 1 screen design field must be at least 0.')
            ->assertSee('The link has already been taken.');
    }

    public function test_existing_pages_keep_showing_development_and_new_pages_start_on_screen_design(): void
    {
        $skim = ProgressPage::where('slug', 'skim')->firstOrFail();
        $this->assertSame(ProgressStage::Build, $skim->stage);
        $this->assertSame(0, $skim->modules->sum('design_percent'));

        $this->get('/progress/skim')
            ->assertSee('Development active')
            ->assertSeeHtml("x-data=\"{ stage: 'build' }\"");

        $this->assertSame(ProgressStage::Design, ProgressPage::create(['slug' => 'acme', 'name' => 'Acme'])->stage);
    }

    public function test_admin_sets_screen_design_progress_and_what_clients_see_first(): void
    {
        $this->actingAs(User::factory()->create());
        $page = ProgressPage::where('slug', 'skim')->firstOrFail();

        $component = Livewire::test(Edit::class, ['page' => $page])
            ->assertSee('Clients see first')
            ->set('stage', 'design');
        foreach (range(0, 8) as $i) {
            $component->set("modules.$i.design_percent", $i === 0 ? 90 : 45);
        }
        $component->call('save')->assertHasNoErrors();

        $page = $page->fresh();
        $this->assertSame(ProgressStage::Design, $page->stage);
        $this->assertSame(90, $page->modules[0]->design_percent);
        $this->assertSame(10, $page->modules[0]->percent); // development figure untouched
        $this->assertSame(50, $page->overall());           // (90 + 8 × 45) / 9
        $this->assertSame(2, $page->overall(ProgressStage::Build));
        $this->assertSame(90, $page->modules[0]->percentFor(ProgressStage::Design));

        // One card, a switch for both stages, opening on screen design; each figure is on the page.
        $this->get('/progress/skim')
            ->assertSee('Screen design active')
            ->assertSeeHtml("x-data=\"{ stage: 'design' }\"")
            ->assertSeeInOrder(['Module progress', 'Screen design', 'Development', 'Contractor', '90%', 'Contractor', '10%']);

        $this->get('/admin/progress')->assertSee('Screen design')->assertSee('50%');
    }

    public function test_the_editor_tells_the_browser_when_changes_are_saved(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(Edit::class, ['page' => ProgressPage::where('slug', 'skim')->first()])
            ->assertSeeHtml('x-data="unsavedChanges(')
            ->assertSee('Leave without saving?')
            ->assertSet('savedVersion', 0)
            ->set('name', '')
            ->call('save')
            ->assertHasErrors('name')
            ->assertSet('savedVersion', 0) // nothing was stored, so the changes are still unsaved
            ->set('name', 'SKIM')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('savedVersion', 1)
            ->assertSet('savedFields', []);
    }
}
