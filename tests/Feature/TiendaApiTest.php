<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class TiendaApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
        $this->app->make(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function test_health_endpoint_is_public(): void
    {
        $this->getJson('/api/health')
            ->assertOk()
            ->assertJsonPath('status', 'ok');
    }

    public function test_seed_is_intentionally_small(): void
    {
        $this->assertSame(3, User::query()->count());
        $this->assertSame(3, Category::query()->count());
        $this->assertSame(10, Product::query()->count());
        $this->assertSame(5, Customer::query()->count());
        $this->assertSame(8, Sale::query()->count());
        $this->assertSame(0, Supplier::query()->count());
        $this->assertSame(0, StockMovement::query()->count());
        $this->assertTrue(Sale::query()->where('total', '>', 0)->count() === 8);
    }

    public function test_each_role_receives_its_permissions(): void
    {
        $admin = $this->postJson('/api/login', [
            'email' => 'admin@tiendaapp.test',
            'password' => 'password',
        ])->assertOk()->json('user.permissions');

        $vendedor = $this->postJson('/api/login', [
            'email' => 'vendedor@tiendaapp.test',
            'password' => 'password',
        ])->assertOk()->json('user.permissions');

        $almacenista = $this->postJson('/api/login', [
            'email' => 'almacenista@tiendaapp.test',
            'password' => 'password',
        ])->assertOk()->json('user.permissions');

        $this->assertEqualsCanonicalizing([
            'manage-users',
            'view-reports',
            'create-sale',
            'view-own-sales',
            'manage-products',
            'manage-stock',
            'manage-suppliers',
        ], $admin);

        $this->assertEqualsCanonicalizing(['create-sale', 'view-own-sales'], $vendedor);
        $this->assertEqualsCanonicalizing(['manage-products', 'manage-stock', 'manage-suppliers'], $almacenista);
    }

    public function test_sales_visibility_follows_the_role(): void
    {
        $vendedor = User::query()->where('email', 'vendedor@tiendaapp.test')->first();
        $own = Sale::query()->where('user_id', $vendedor->id)->count();

        $asSeller = $this->asUser('vendedor@tiendaapp.test')
            ->getJson('/api/sales')
            ->assertOk()
            ->json();

        $this->assertCount($own, $asSeller);
        $this->assertTrue(collect($asSeller)->every(fn (array $sale) => $sale['user_id'] === $vendedor->id));
        $this->assertSame(5, $own);

        $this->asUser('admin@tiendaapp.test')
            ->getJson('/api/sales')
            ->assertOk()
            ->assertJsonCount(8);

        $this->asUser('almacenista@tiendaapp.test')
            ->getJson('/api/sales')
            ->assertForbidden();
    }

    public function test_dashboard_summary_covers_twelve_months_with_only_the_current_one(): void
    {
        $response = $this->asUser('admin@tiendaapp.test')
            ->getJson('/api/dashboard/summary')
            ->assertOk()
            ->assertJsonPath('products_count', 10)
            ->assertJsonCount(12, 'sales_by_month');

        $withSales = collect($response->json('sales_by_month'))->filter(fn (array $month) => $month['total'] > 0);
        $this->assertCount(1, $withSales);
        $this->assertNotEmpty($response->json('low_stock_products'));
        $this->assertGreaterThan(0, $response->json('month_sales_total'));
    }

    public function test_product_crud_respects_manage_products(): void
    {
        $category = Category::query()->first();

        $this->asUser('vendedor@tiendaapp.test')
            ->postJson('/api/products', [
                'nombre' => 'Prueba',
                'sku' => 'PRB-001',
                'categoria_id' => $category->id,
                'precio' => 5,
                'costo' => 2,
                'stock' => 10,
                'stock_minimo' => 2,
            ])->assertForbidden();

        $created = $this->asUser('almacenista@tiendaapp.test')
            ->postJson('/api/products', [
                'nombre' => 'Prueba',
                'sku' => 'PRB-001',
                'categoria_id' => $category->id,
                'precio' => 5,
                'costo' => 2,
                'stock' => 10,
                'stock_minimo' => 2,
            ])->assertCreated();

        $this->asUser('almacenista@tiendaapp.test')
            ->deleteJson('/api/products/'.$created->json('id'))
            ->assertOk();
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $category = Category::query()->first();

        $this->asUser('admin@tiendaapp.test')
            ->deleteJson('/api/categories/'.$category->id)
            ->assertStatus(422);
    }

    public function test_sale_checks_stock_and_records_a_movement(): void
    {
        $product = Product::query()->first();
        $product->update(['stock' => 2]);
        $customerId = Customer::query()->value('id');
        $this->asUser('vendedor@tiendaapp.test')->postJson('/api/sales', [
            'customer_id' => $customerId,
            'items' => [['product_id' => $product->id, 'cantidad' => 5]],
        ])->assertStatus(422);

        $this->assertSame(2, $product->fresh()->stock);
        $this->assertSame(0, StockMovement::query()->count());

        $this->asUser('vendedor@tiendaapp.test')->postJson('/api/sales', [
            'customer_id' => $customerId,
            'items' => [['product_id' => $product->id, 'cantidad' => 2]],
        ])->assertCreated();

        $this->assertSame(0, $product->fresh()->stock);
        $this->assertSame(1, StockMovement::query()->count());
        $this->assertSame('salida', StockMovement::query()->value('tipo'));
    }

    private function asUser(string $email): static
    {
        Auth::forgetGuards();

        $token = $this->postJson('/api/login', [
            'email' => $email,
            'password' => 'password',
        ])->assertOk()->json('token');

        Auth::forgetGuards();

        return $this->withToken($token);
    }
}
