<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_projects_returns_published_projects(): void
    {
        $published = Project::factory()->create([
            'status' => 'published',
        ]);

        Project::factory()->create([
            'status' => 'draft',
        ]);

        $response = $this->getJson('/api/projects');

        $response->assertOk()
            ->assertJsonFragment([
                'slug' => $published->slug,
            ])
            ->assertJsonMissing([
                'slug' => Project::where('status', 'draft')->first()->slug,
            ]);
    }

    public function test_api_project_detail_can_be_retrieved_by_slug(): void
    {
        $project = Project::factory()->create([
            'status' => 'published',
        ]);

        $response = $this->getJson('/api/projects/' . $project->slug);

        $response->assertOk()
            ->assertJsonFragment([
                'name' => $project->name,
                'slug' => $project->slug,
            ]);
    }

    public function test_api_categories_returns_categories(): void
    {
        $category = Category::factory()->create([
            'name' => 'Web Development',
            'slug' => 'web-development',
        ]);

        $response = $this->getJson('/api/categories');

        $response->assertOk()
            ->assertJsonFragment([
                'name' => $category->name,
                'slug' => $category->slug,
            ]);
    }
}
