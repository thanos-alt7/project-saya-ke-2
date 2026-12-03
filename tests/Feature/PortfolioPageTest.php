<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_portfolio_page_can_be_rendered(): void
    {
        Project::factory()->create();

        $response = $this->get('/projects');

        $response->assertStatus(200);
    }

    public function test_project_detail_page_can_be_rendered(): void
    {
        $project = Project::factory()->create();

        $response = $this->get('/projects/' . $project->slug);

        $response->assertStatus(200);
    }

    public function test_unknown_project_slug_returns_404(): void
    {
        $response = $this->get('/projects/slug-tidak-ditemukan');

        $response->assertNotFound();
    }
}
