<?php

namespace Tests\Feature;

use Tests\TestCase;

class SkimProgressTest extends TestCase
{
    public function test_progress_page_lists_all_nine_modules(): void
    {
        $res = $this->get('/skim-progress')->assertOk();

        $res->assertSeeInOrder(['Contractor', 'Labour', 'Local Transfer', 'VDR', 'G1G3', 'Renewal', 'Finance', 'Report', 'Configuration']);

        $res->assertSee('SKIM')
            ->assertDontSee('SKIM 2.0')
            ->assertSee('Roadmap')
            ->assertSee('Module progress')
            ->assertSee('Questions or feedback on this update?')
            ->assertSee('data-flux-progress', false)
            ->assertDontSee('Recent updates')
            ->assertDontSee('Quality checks');
    }

    public function test_progress_page_is_kept_out_of_search_results(): void
    {
        $this->get('/skim-progress')
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('<link rel="canonical" href="https://'.config('site.domain').'/skim-progress">', false);
    }

    public function test_landing_page_is_unchanged(): void
    {
        $res = $this->get('/')->assertOk()->assertDontSee('/skim-progress', false);

        $this->assertFalse($res->headers->has('X-Robots-Tag'));
    }
}
