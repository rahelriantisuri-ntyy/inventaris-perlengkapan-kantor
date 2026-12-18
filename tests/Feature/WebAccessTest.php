<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ItemRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class WebAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/items')->assertRedirect('/login');
    }

    public function test_petugas_cannot_open_create_item_page(): void
    {
        $petugas = User::where('email', 'petugas@inventaris.test')->firstOrFail();

        $this->actingAs($petugas)
            ->get('/items/create')
            ->assertForbidden();
    }

    public function test_admin_can_open_create_item_page(): void
    {
        $admin = User::where('email', 'admin@inventaris.test')->firstOrFail();

        $this->actingAs($admin)
            ->get('/items/create')
            ->assertOk();
    }

    public function test_admin_can_create_category_and_invalid_input_is_rejected(): void
    {
        $admin = User::where('email', 'admin@inventaris.test')->firstOrFail();

        $this->actingAs($admin)
            ->post('/categories', [
                'code' => 'WEB-KAT',
                'name' => 'Kategori Web',
            ])
            ->assertRedirect('/categories');

        $this->assertDatabaseHas('categories', ['code' => 'WEB-KAT']);

        $this->actingAs($admin)
            ->from('/categories/create')
            ->post('/categories', ['code' => '', 'name' => ''])
            ->assertRedirect('/categories/create')
            ->assertSessionHasErrors(['code', 'name']);

        $this->assertSame(5, Category::count());
    }

    public function test_admin_can_approve_pending_request_from_web(): void
    {
        $admin = User::where('email', 'admin@inventaris.test')->firstOrFail();
        $itemRequest = ItemRequest::where('status', 'pending')->firstOrFail();
        $details = $itemRequest->details()->get();
        $stockBefore = $details->mapWithKeys(fn ($detail) => [$detail->item_id => $detail->item->stock]);

        $this->actingAs($admin)
            ->from('/item-requests/'.$itemRequest->id)
            ->post('/item-requests/'.$itemRequest->id.'/approve')
            ->assertRedirect('/item-requests/'.$itemRequest->id);

        $this->assertSame('approved', $itemRequest->fresh()->status);

        foreach ($details as $detail) {
            $this->assertSame(
                $stockBefore[$detail->item_id] - $detail->quantity,
                $detail->item->fresh()->stock
            );
        }
    }

    public function test_dashboard_uses_single_item_statistics_aggregate(): void
    {
        $admin = User::where('email', 'admin@inventaris.test')->firstOrFail();

        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->actingAs($admin)->get('/')->assertOk();

        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        $aggregates = collect($queries)->filter(
            fn ($query) => str_contains($query['query'], 'SUM(CASE WHEN stock <= min_stock')
        );

        $this->assertCount(1, $aggregates);
    }
}
