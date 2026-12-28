<?php

namespace Tests\Feature;

use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_available_products_and_reviews(): void
    {
        $review = Review::factory()->create(['comment' => 'Unit mulus, penjual ramah.']);
        $product = $review->product;

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee($product->name);
        $response->assertSee('Unit mulus, penjual ramah.');
    }

    public function test_home_page_renders_without_any_data(): void
    {
        $this->get('/')->assertOk()->assertSee('Belum ada produk tersedia.');
    }

    public function test_product_catalog_shows_available_products(): void
    {
        $review = Review::factory()->create();
        $product = $review->product;

        $this->get('/products')
            ->assertOk()
            ->assertSee($product->name);
    }

    public function test_global_search_finds_products_by_keyword(): void
    {
        $review = Review::factory()->create();
        $product = $review->product;

        $this->get('/search?q='.urlencode($product->name))
            ->assertOk()
            ->assertSee($product->name);
    }

    public function test_product_detail_page_is_accessible_to_guests(): void
    {
        $review = Review::factory()->create();

        $this->get(route('products.show', $review->product))
            ->assertOk()
            ->assertSee($review->product->name);
    }
}
