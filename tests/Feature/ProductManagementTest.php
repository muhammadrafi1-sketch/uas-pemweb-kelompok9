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

    public function test_seller_can_create_a_product_with_an_image(): void
    {
        Storage::fake('public');
        $seller = User::factory()->seller()->create();

        $response = $this->actingAs($seller)->post(route('products.store'), $this->validPayload([
            'image' => UploadedFile::fake()->image('iphone.jpg'),
        ]));

        $response->assertRedirect(route('products.manage'));
        $response->assertSessionHas('success');

        $product = Product::query()->where('name', 'iPhone 13 128GB')->firstOrFail();

        $this->assertSame($seller->id, $product->seller_id);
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
        $seller = User::factory()->seller()->create();

        $this->actingAs($seller)
            ->from(route('products.create'))
            ->post(route('products.store'), [])
            ->assertRedirect(route('products.create'))
            ->assertSessionHasErrors(['name', 'category_id', 'description', 'price', 'condition_grade', 'storage', 'color', 'battery_health', 'status']);
    }

    public function test_product_name_longer_than_191_characters_is_rejected(): void
    {
        $seller = User::factory()->seller()->create();

        $this->actingAs($seller)
            ->from(route('products.create'))
            ->post(route('products.store'), $this->validPayload(['name' => str_repeat('a', 192)]))
            ->assertRedirect(route('products.create'))
            ->assertSessionHasErrors(['name' => 'Nama produk maksimal 191 karakter.']);

        $this->assertDatabaseCount('products', 0);
    }

    public function test_product_name_at_the_limit_is_saved_with_a_slug_that_fits(): void
    {
        $seller = User::factory()->seller()->create();
        $name = str_repeat('a', 191);

        $this->actingAs($seller)
            ->post(route('products.store'), $this->validPayload(['name' => $name]))
            ->assertRedirect(route('products.manage'))
            ->assertSessionHas('success');

        $product = Product::query()->where('name', $name)->firstOrFail();
        $this->assertLessThanOrEqual(191, strlen($product->slug));
    }

    public function test_seller_can_update_their_own_product(): void
    {
        $product = Product::factory()->create(['price' => 5000000]);
        $seller = $product->seller;

        $response = $this->actingAs($seller)->put(route('products.update', $product), $this->validPayload([
            'category_id' => $product->category_id,
            'name' => $product->name,
            'price' => 5500000,
        ]));

        $response->assertRedirect(route('products.manage'));
        $this->assertSame('5500000.00', $product->fresh()->price);
    }

    public function test_seller_can_not_update_another_sellers_product(): void
    {
        $product = Product::factory()->create();
        $otherSeller = User::factory()->seller()->create();

        $this->actingAs($otherSeller)
            ->put(route('products.update', $product), $this->validPayload([
                'category_id' => $product->category_id,
            ]))
            ->assertForbidden();
    }

    public function test_admin_can_manage_any_product(): void
    {
        $product = Product::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('products.edit', $product))->assertOk();
    }

    public function test_only_products_owned_by_the_seller_are_listed_in_manage_page(): void
    {
        $seller = User::factory()->seller()->create();
        $ownProduct = Product::factory()->create(['seller_id' => $seller->id]);
        $otherProduct = Product::factory()->create();

        $this->actingAs($seller)
            ->get(route('products.manage'))
            ->assertOk()
            ->assertSee($ownProduct->name)
            ->assertDontSee($otherProduct->name);
    }
}
