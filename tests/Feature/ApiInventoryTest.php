<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\ItemRequest;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiInventoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_api_requires_basic_auth(): void
    {
        $this->getJson('/api/items')
            ->assertStatus(401)
            ->assertJsonPath('message', 'Autentikasi API gagal. Gunakan kredensial Basic Auth yang valid.');
    }

    public function test_authenticated_user_can_read_profile(): void
    {
        $this->withBasicAuth('admin@inventaris.test', 'password')
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('data.email', 'admin@inventaris.test')
            ->assertJsonPath('data.role', 'admin');
    }

    public function test_petugas_can_read_items_with_relations(): void
    {
        $this->withBasicAuth('petugas@inventaris.test', 'password')
            ->getJson('/api/items')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'code',
                        'name',
                        'stock',
                        'category' => ['id', 'code', 'name'],
                        'location' => ['id', 'code', 'name'],
                    ],
                ],
                'links',
                'meta',
            ]);
    }

    public function test_missing_item_returns_json_not_found(): void
    {
        $this->withBasicAuth('admin@inventaris.test', 'password')
            ->getJson('/api/items/999999')
            ->assertNotFound()
            ->assertJsonPath('message', 'Data tidak ditemukan.');
    }

    public function test_admin_can_create_category(): void
    {
        $this->withBasicAuth('admin@inventaris.test', 'password')
            ->postJson('/api/categories', [
                'code' => 'API-KAT',
                'name' => 'Kategori API',
                'description' => 'Dibuat oleh pengujian',
            ])
            ->assertCreated()
            ->assertJsonPath('data.code', 'API-KAT');

        $this->assertDatabaseHas('categories', ['code' => 'API-KAT']);
    }

    public function test_category_validation_failure_returns_json_errors(): void
    {
        $this->withBasicAuth('admin@inventaris.test', 'password')
            ->postJson('/api/categories', ['code' => '', 'name' => ''])
            ->assertUnprocessable()
            ->assertJsonStructure(['message', 'errors' => ['code', 'name']]);
    }

    public function test_petugas_cannot_create_category(): void
    {
        $this->withBasicAuth('petugas@inventaris.test', 'password')
            ->postJson('/api/categories', ['code' => 'TGK', 'name' => 'Ditolak'])
            ->assertForbidden()
            ->assertJsonPath('message', 'Anda tidak memiliki akses untuk tindakan ini.');

        $this->assertDatabaseMissing('categories', ['code' => 'TGK']);
    }

    public function test_category_in_use_cannot_be_deleted(): void
    {
        $category = Category::where('code', 'ATK')->firstOrFail();

        $this->withBasicAuth('admin@inventaris.test', 'password')
            ->deleteJson('/api/categories/'.$category->id)
            ->assertConflict()
            ->assertJsonPath('message', 'Kategori masih digunakan oleh barang.');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_admin_can_create_item_with_zero_stock(): void
    {
        $category = Category::where('code', 'ATK')->firstOrFail();

        $response = $this->withBasicAuth('admin@inventaris.test', 'password')
            ->postJson('/api/items', [
                'category_id' => $category->id,
                'location_id' => 1,
                'code' => 'API-001',
                'name' => 'Barang API',
                'unit' => 'Pcs',
                'min_stock' => 2,
                'price' => 15000,
                'is_active' => true,
            ]);

        $response->assertCreated()
            ->assertJsonPath('data.code', 'API-001')
            ->assertJsonPath('data.stock', 0);

        $this->assertDatabaseHas('items', ['code' => 'API-001', 'stock' => 0]);
    }

    public function test_admin_can_update_item(): void
    {
        $item = Item::where('code', 'ATK-001')->firstOrFail();

        $this->withBasicAuth('admin@inventaris.test', 'password')
            ->putJson('/api/items/'.$item->id, [
                'category_id' => $item->category_id,
                'location_id' => $item->location_id,
                'code' => $item->code,
                'name' => 'Kertas HVS A4 80gsm Diubah',
                'unit' => 'Rim',
                'min_stock' => 12,
                'price' => 60000,
                'is_active' => true,
            ])
            ->assertOk()
            ->assertJsonPath('data.name', 'Kertas HVS A4 80gsm Diubah')
            ->assertJsonPath('data.min_stock', 12);
    }

    public function test_unused_item_can_be_deleted(): void
    {
        $item = Item::create([
            'category_id' => Category::where('code', 'ATK')->value('id'),
            'location_id' => 1,
            'code' => 'API-HAPUS',
            'name' => 'Barang Uji Hapus',
            'unit' => 'Pcs',
            'stock' => 0,
            'min_stock' => 1,
            'price' => 1000,
            'is_active' => true,
        ]);

        $this->withBasicAuth('admin@inventaris.test', 'password')
            ->deleteJson('/api/items/'.$item->id)
            ->assertNoContent();

        $this->assertDatabaseMissing('items', ['id' => $item->id]);
    }

    public function test_stock_movement_updates_item_stock(): void
    {
        $item = Item::where('code', 'ATK-001')->firstOrFail();
        $stockBefore = $item->stock;

        $this->withBasicAuth('petugas@inventaris.test', 'password')
            ->postJson('/api/stock-movements', [
                'item_id' => $item->id,
                'type' => 'in',
                'quantity' => 5,
                'note' => 'Pengadaan API',
            ])
            ->assertCreated()
            ->assertJsonPath('data.stock_after', $stockBefore + 5)
            ->assertJsonPath('data.type', 'in');

        $this->assertSame($stockBefore + 5, $item->fresh()->stock);
    }

    public function test_outbound_stock_cannot_exceed_available_stock(): void
    {
        $item = Item::where('code', 'ATK-001')->firstOrFail();

        $this->withBasicAuth('admin@inventaris.test', 'password')
            ->postJson('/api/stock-movements', [
                'item_id' => $item->id,
                'type' => 'out',
                'quantity' => 999999,
            ])
            ->assertUnprocessable()
            ->assertJsonPath('errors.quantity.0', 'Stok tidak mencukupi. Stok tersedia '.$item->stock.' '.$item->unit.'.');

        $this->assertSame($item->stock, $item->fresh()->stock);
    }

    public function test_petugas_can_create_item_request(): void
    {
        $item = Item::where('code', 'ATK-002')->firstOrFail();

        $this->withBasicAuth('petugas@inventaris.test', 'password')
            ->postJson('/api/item-requests', [
                'location_id' => 1,
                'note' => 'Permintaan API',
                'items' => [
                    ['item_id' => $item->id, 'quantity' => 2],
                ],
            ])
            ->assertCreated()
            ->assertJsonPath('data.status', 'pending')
            ->assertJsonCount(1, 'data.details');

        $this->assertDatabaseHas('item_requests', ['note' => 'Permintaan API', 'status' => 'pending']);
    }

    public function test_admin_approval_deducts_stock_and_creates_movement(): void
    {
        $itemRequest = ItemRequest::where('status', 'pending')->firstOrFail();
        $details = $itemRequest->details()->get();
        $stockBefore = $details->mapWithKeys(fn ($detail) => [$detail->item_id => $detail->item->stock]);
        $movementCount = StockMovement::count();

        $this->withBasicAuth('admin@inventaris.test', 'password')
            ->postJson('/api/item-requests/'.$itemRequest->id.'/approve')
            ->assertOk()
            ->assertJsonPath('data.status', 'approved');

        foreach ($details as $detail) {
            $this->assertSame(
                $stockBefore[$detail->item_id] - $detail->quantity,
                $detail->item->fresh()->stock
            );
        }

        $this->assertSame($movementCount + $details->count(), StockMovement::count());
    }

    public function test_processed_request_cannot_be_approved_again(): void
    {
        $itemRequest = ItemRequest::where('status', 'pending')->firstOrFail();

        $this->withBasicAuth('admin@inventaris.test', 'password')
            ->postJson('/api/item-requests/'.$itemRequest->id.'/approve')
            ->assertOk();

        $this->withBasicAuth('admin@inventaris.test', 'password')
            ->postJson('/api/item-requests/'.$itemRequest->id.'/approve')
            ->assertUnprocessable()
            ->assertJsonPath('errors.status.0', 'Permintaan ini sudah diproses sebelumnya.');
    }

    public function test_rejection_requires_reason(): void
    {
        $itemRequest = ItemRequest::where('status', 'pending')->firstOrFail();

        $this->withBasicAuth('admin@inventaris.test', 'password')
            ->postJson('/api/item-requests/'.$itemRequest->id.'/reject', [])
            ->assertUnprocessable()
            ->assertJsonStructure(['errors' => ['rejection_reason']]);
    }

    public function test_admin_can_reject_item_request(): void
    {
        $itemRequest = ItemRequest::where('status', 'pending')->firstOrFail();

        $this->withBasicAuth('admin@inventaris.test', 'password')
            ->postJson('/api/item-requests/'.$itemRequest->id.'/reject', [
                'rejection_reason' => 'Tidak tersedia',
            ])
            ->assertOk()
            ->assertJsonPath('data.status', 'rejected')
            ->assertJsonPath('data.rejection_reason', 'Tidak tersedia');

        $this->assertDatabaseHas('item_requests', ['id' => $itemRequest->id, 'status' => 'rejected']);
    }

    public function test_petugas_cannot_approve_item_request(): void
    {
        $itemRequest = ItemRequest::where('status', 'pending')->firstOrFail();

        $this->withBasicAuth('petugas@inventaris.test', 'password')
            ->postJson('/api/item-requests/'.$itemRequest->id.'/approve')
            ->assertForbidden();

        $this->assertSame('pending', $itemRequest->fresh()->status);
    }

    public function test_supplier_with_movement_history_cannot_be_deleted(): void
    {
        $supplier = Supplier::where('name', 'PT Sinar ATK Nusantara')->firstOrFail();

        $this->withBasicAuth('admin@inventaris.test', 'password')
            ->deleteJson('/api/suppliers/'.$supplier->id)
            ->assertConflict()
            ->assertJsonPath('message', 'Pemasok masih memiliki riwayat mutasi stok.');

        $this->assertDatabaseHas('suppliers', ['id' => $supplier->id]);
    }
}
