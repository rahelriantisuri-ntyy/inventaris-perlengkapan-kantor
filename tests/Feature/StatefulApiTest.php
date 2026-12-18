<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StatefulApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_web_session_can_access_api_with_stateful_request(): void
    {
        $user = User::where('email', 'petugas@inventaris.test')->firstOrFail();

        $this->actingAs($user)
            ->withHeader('Referer', config('app.url'))
            ->getJson('/api/items')
            ->assertOk()
            ->assertJsonStructure(['data', 'meta']);
    }
}
