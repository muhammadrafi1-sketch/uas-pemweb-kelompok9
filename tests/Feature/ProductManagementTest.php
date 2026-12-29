<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'iPhone 13 128GB',
            'category_id' => Category::factory()->create()->id,
            'description' => 'Unit mulus lengkap dengan box dan charger.',
            'price' => 7500000,
            'condition_grade' => 'good',
            'storage' => '128GB',
            'color' => 'Midnight',
            'battery_health' => 92,
            'status' => Product::STATUS_AVAILABLE,
        ], $overrides);
    }

    public function test_admin_can_create_a_product_with_an_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('products.store'), $this->validPayload([
            'image' => UploadedFile::fake()->image('iphone.jpg'),
        ]));

        $response->assertRedirect(route('products.manage'));
        $response->assertSessionHas('success');

        $product = Product::query()->where('name', 'iPhone 13 128GB')->firstOrFail();

        $this->assertSame($admin->id, $product->seller_id);
        $this->assertNotNull($product->image_path);
        Storage::disk('public')->assertExists($product->image_path);
    }

    public function test_buyer_can_not_create_a_product(): void
    {
        $buyer = User::factory()->buyer()->create();

        $this->actingAs($buyer)
            ->post(route('products.store'), $this->validPayload())
            ->assertForbidden();

        $this->assertDatabaseCount('products', 0);
    }

    public function test_product_requires_valid_data(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('products.create'))
            ->post(route('products.store'), [])
            ->assertRedirect(route('products.create'))
            ->assertSessionHasErrors(['name', 'category_id', 'description', 'price', 'condition_grade', 'storage', 'color', 'battery_health', 'status']);
    }

    public function test_product_name_longer_than_191_characters_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('products.create'))
            ->post(route('products.store'), $this->validPayload(['name' => str_repeat('a', 192)]))
            ->assertRedirect(route('products.create'))
            ->assertSessionHasErrors(['name' => 'Nama produk maksimal 191 karakter.']);

        $this->assertDatabaseCount('products', 0);
    }

    public function test_product_name_at_the_limit_is_saved_with_a_slug_that_fits(): void
    {
        $admin = User::factory()->admin()->create();
        $name = str_repeat('a', 191);

        $this->actingAs($admin)
            ->post(route('products.store'), $this->validPayload(['name' => $name]))
            ->assertRedirect(route('products.manage'))
            ->assertSessionHas('success');

        $product = Product::query()->where('name', $name)->firstOrFail();
        $this->assertLessThanOrEqual(191, strlen($product->slug));
    }

    public function test_admin_can_update_a_product(): void
    {
        $product = Product::factory()->create(['price' => 5000000]);
        $admin = $product->seller;

        $response = $this->actingAs($admin)->put(route('products.update', $product), $this->validPayload([
            'category_id' => $product->category_id,
            'name' => $product->name,
            'price' => 5500000,
        ]));

        $response->assertRedirect(route('products.manage'));
        $this->assertSame('5500000.00', $product->fresh()->price);
    }

    public function test_admin_can_update_a_product_managed_by_another_admin(): void
    {
        $product = Product::factory()->create(['price' => 5000000]);
        $otherAdmin = User::factory()->admin()->create();

        $response = $this->actingAs($otherAdmin)->put(route('products.update', $product), $this->validPayload([
            'category_id' => $product->category_id,
            'name' => $product->name,
            'price' => 5250000,
        ]));

        $response->assertRedirect(route('products.manage'));
        $this->assertSame('5250000.00', $product->fresh()->price);
    }

    public function test_admin_can_manage_any_product(): void
    {
        $product = Product::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('products.edit', $product))->assertOk();
    }

    public function test_manage_page_lists_all_products_for_admin(): void
    {
        $admin = User::factory()->admin()->create();
        $ownProduct = Product::factory()->create(['seller_id' => $admin->id]);
        $otherProduct = Product::factory()->create();

        $this->actingAs($admin)
            ->get(route('products.manage'))
            ->assertOk()
            ->assertSee($ownProduct->name)
            ->assertSee($otherProduct->name);
    }
}
