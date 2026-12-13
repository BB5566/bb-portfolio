<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

final class ProjectBatchSortTest extends TestCase
{
    use RefreshDatabase;

    public function test_batch_sort_updates_sort_order(): void
    {
        Artisan::call('db:seed', ['--class' => 'DatabaseSeeder']);

        $projects = Project::orderBy('id')->take(2)->get();
        $this->assertCount(2, $projects);

        $first = $projects[0];
        $second = $projects[1];

        $response = $this->actingAs(User::factory()->create())
            ->postJson('/api/v1/admin/projects/batch-sort', [
                'items' => [
                    ['id' => $first->id, 'sort_order' => 99],
                    ['id' => $second->id, 'sort_order' => 5],
                ],
            ]);

        $response->assertOk();
        $this->assertSame(99, $first->fresh()->sort_order);
        $this->assertSame(5, $second->fresh()->sort_order);
    }
}
