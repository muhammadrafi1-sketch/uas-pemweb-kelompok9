<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::transaction(function (): void {
            $superadmin = $this->createUser('Super Admin', 'superadmin', 'superadmin@digicell.test', User::ROLE_SUPERADMIN);
            $admin = $this->createUser('Admin DigiCell', 'admin', 'admin@digicell.test', User::ROLE_ADMIN);
            $adminTwo = $this->createUser('Admin Gudang', 'admin2', 'admin2@digicell.test', User::ROLE_ADMIN);
            $buyer = $this->createUser('Budi Santoso', 'buyer', 'buyer@digicell.test', User::ROLE_BUYER);

            $admins = collect([$superadmin, $admin, $adminTwo]);
            $buyers = collect([$buyer])
                ->concat(User::factory()->count(14)->buyer()->create());
            $categories = $this->createCategories();
            $products = $this->createProducts($categories, $admins);
            $this->createOrdersAndPayments($products, $buyers, $admin);

            $superadmin->forceFill(['email_verified_at' => now()])->save();
        });
    }

    private function createUser(string $name, string $username, string $email, string $role): User
    {
        return User::create([
            'name' => $name,
            'username' => $username,
            'email' => $email,
            'password' => 'password',
            'role' => $role,
            'phone' => fake()->numerify('08##########'),
            'address' => fake()->address(),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
    }

    /**
     * @return Collection<int, Category>
     */
    private function createCategories(): Collection
    {
        $names = [
            'iPhone 11 Series',
            'iPhone 12 Series',
            'iPhone 13 Series',
            'iPhone 14 Series',
            'iPhone 15 Series',
            'iPhone 16 Series',
            'iPhone SE Series',
            'iPhone XR Series',
        ];

        return collect($names)->map(fn (string $name): Category => Category::create([
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => 'Pilihan iPhone bekas berkualitas untuk seri '.$name.'.',
            'icon' => 'iphone',
            'is_active' => true,
        ]));
    }

    /**
     * @param  Collection<int, Category>  $categories
     * @param  Collection<int, User>  $admins
     * @return Collection<int, Product>
     */
    private function createProducts(Collection $categories, Collection $admins): Collection
    {
        $catalog = [
            ['model' => 'iPhone SE (2020)', 'category' => 'iPhone SE Series', 'image' => 'iphone-se-2020.jpg', 'color' => 'Red', 'units' => 2, 'storages' => ['64GB' => 2400000, '128GB' => 2900000]],
            ['model' => 'iPhone 11', 'category' => 'iPhone 11 Series', 'image' => 'iphone-11.jpg', 'color' => 'Purple', 'units' => 4, 'storages' => ['64GB' => 3200000, '128GB' => 3800000, '256GB' => 4400000]],
            ['model' => 'iPhone XR', 'category' => 'iPhone XR Series', 'image' => 'iphone-xr.jpg', 'color' => 'Blue', 'units' => 2, 'storages' => ['64GB' => 3100000, '128GB' => 3600000]],
            ['model' => 'iPhone SE (2022)', 'category' => 'iPhone SE Series', 'image' => 'iphone-se-2022.jpg', 'color' => 'Starlight', 'units' => 1, 'storages' => ['128GB' => 3900000]],
            ['model' => 'iPhone 12', 'category' => 'iPhone 12 Series', 'image' => 'iphone-12.jpg', 'color' => 'Black', 'units' => 4, 'storages' => ['64GB' => 4300000, '128GB' => 5000000, '256GB' => 5700000]],
            ['model' => 'iPhone 12 mini', 'category' => 'iPhone 12 Series', 'image' => 'iphone-12-mini.jpg', 'color' => 'Blue', 'units' => 2, 'storages' => ['64GB' => 3900000, '128GB' => 4500000]],
            ['model' => 'iPhone 12 Pro', 'category' => 'iPhone 12 Series', 'image' => 'iphone-12-pro.jpg', 'color' => 'Graphite', 'units' => 2, 'storages' => ['128GB' => 5900000, '256GB' => 6600000]],
            ['model' => 'iPhone 13', 'category' => 'iPhone 13 Series', 'image' => 'iphone-13.jpg', 'color' => 'Blue', 'units' => 4, 'storages' => ['128GB' => 6400000, '256GB' => 7100000, '512GB' => 8000000]],
            ['model' => 'iPhone 13 mini', 'category' => 'iPhone 13 Series', 'image' => 'iphone-13-mini.jpg', 'color' => 'Blue', 'units' => 2, 'storages' => ['128GB' => 5700000, '256GB' => 6400000]],
            ['model' => 'iPhone 13 Pro', 'category' => 'iPhone 13 Series', 'image' => 'iphone-13-pro.jpg', 'color' => 'Sierra Blue', 'units' => 2, 'storages' => ['128GB' => 8200000, '256GB' => 9000000]],
            ['model' => 'iPhone 14', 'category' => 'iPhone 14 Series', 'image' => 'iphone-14.jpg', 'color' => 'Midnight', 'units' => 4, 'storages' => ['128GB' => 8300000, '256GB' => 9200000, '512GB' => 10400000]],
            ['model' => 'iPhone 14 Plus', 'category' => 'iPhone 14 Series', 'image' => 'iphone-14-plus.jpg', 'color' => 'Starlight', 'units' => 2, 'storages' => ['128GB' => 8700000, '256GB' => 9600000]],
            ['model' => 'iPhone 14 Pro', 'category' => 'iPhone 14 Series', 'image' => 'iphone-14-pro.jpg', 'color' => 'Silver', 'units' => 2, 'storages' => ['128GB' => 10800000, '256GB' => 11800000]],
            ['model' => 'iPhone 15', 'category' => 'iPhone 15 Series', 'image' => 'iphone-15.jpg', 'color' => 'Pink', 'units' => 3, 'storages' => ['128GB' => 10200000, '256GB' => 11300000, '512GB' => 12800000]],
            ['model' => 'iPhone 15 Plus', 'category' => 'iPhone 15 Series', 'image' => 'iphone-15-plus.jpg', 'color' => 'Green', 'units' => 2, 'storages' => ['128GB' => 10600000, '256GB' => 11700000]],
            ['model' => 'iPhone 15 Pro', 'category' => 'iPhone 15 Series', 'image' => 'iphone-15-pro.jpg', 'color' => 'Blue Titanium', 'units' => 2, 'storages' => ['256GB' => 14500000, '512GB' => 16000000]],
            ['model' => 'iPhone 16', 'category' => 'iPhone 16 Series', 'image' => 'iphone-16.jpg', 'color' => 'Ultramarine', 'units' => 3, 'storages' => ['128GB' => 12800000, '256GB' => 13900000, '512GB' => 15500000]],
            ['model' => 'iPhone 16 Plus', 'category' => 'iPhone 16 Series', 'image' => 'iphone-16-plus.jpg', 'color' => 'Pink', 'units' => 2, 'storages' => ['128GB' => 13200000, '256GB' => 14300000]],
            ['model' => 'iPhone 16 Pro', 'category' => 'iPhone 16 Series', 'image' => 'iphone-16-pro.jpg', 'color' => 'White Titanium', 'units' => 2, 'storages' => ['256GB' => 17600000, '512GB' => 19500000]],
        ];

        $conditions = array_keys(Product::CONDITIONS);
        $products = collect();
        $index = 0;

        foreach ($catalog as $entry) {
            $category = $categories->firstWhere('name', $entry['category']);
            $storages = array_keys($entry['storages']);

            for ($unit = 0; $unit < $entry['units']; $unit++, $index++) {
                $storage = $storages[$unit % count($storages)];
                $condition = $conditions[$unit % count($conditions)];
                $price = (int) round($entry['storages'][$storage] * match ($condition) {
                    'like_new' => 1.06,
                    'fair' => 0.92,
                    default => 1.0,
                } / 50000) * 50000;
                $battery = match ($condition) {
                    'like_new' => 99 - $unit % 3,
                    'good' => 92 - $unit % 4,
                    default => 85 - $unit % 3,
                };
                $name = $entry['model'].' '.$storage;

                $products->push(Product::create([
                    'category_id' => $category->id,
                    'seller_id' => $admins[$index % $admins->count()]->id,
                    'name' => $name,
                    'slug' => Str::slug($entry['model']).'-'.strtolower($storage).'-'.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                    'description' => 'Unit '.$name.' warna '.$entry['color'].' kondisi '.Product::CONDITIONS[$condition]
                        .'. Baterai '.$battery.'%, semua fungsi normal dan sudah dicek sebelum dijual. Kelengkapan: unit dan dus.',
                    'price' => $price,
                    'condition_grade' => $condition,
                    'storage' => $storage,
                    'color' => $entry['color'],
                    'battery_health' => $battery,
                    'image_path' => 'demo-products/'.$entry['image'],
                    'status' => Product::STATUS_AVAILABLE,
                ]));
            }
        }

        return $products;
    }

    /**
     * @param  Collection<int, Product>  $products
     * @param  Collection<int, User>  $buyers
     */
    private function createOrdersAndPayments(Collection $products, Collection $buyers, User $admin): void
    {
        // Sisakan minimal satu unit per model agar semua model tetap tampil di katalog.
        $keepIds = $products
            ->groupBy(fn (Product $product) => preg_replace('/\s+\d+GB$/', '', $product->name))
            ->map(fn (Collection $group) => $group->sortByDesc('price')->first()->id)
            ->values();
        $products = $products->whereNotIn('id', $keepIds)->shuffle()->values();

        $statuses = array_merge(
            array_fill(0, 15, Order::STATUS_COMPLETED),
            [
                Order::STATUS_SHIPPED,
                Order::STATUS_PROCESSING,
                Order::STATUS_WAITING_VERIFICATION,
                Order::STATUS_PENDING_PAYMENT,
                Order::STATUS_CANCELLED,
            ],
        );

        foreach ($statuses as $index => $status) {
            $product = $products[$index];            $buyer = $buyers[$index % $buyers->count()];
            $orderedAt = now()->subDays(75 - $index * 3);
            $shippingCost = $index % 3 === 0 ? 0 : 20000;
            $totalPrice = (float) $product->price + $shippingCost;

            $order = Order::create([
                'order_number' => 'ORD-'.now()->format('Ym').'-'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
                'buyer_id' => $buyer->id,
                'seller_id' => $product->seller_id,
                'product_id' => $product->id,
                'shipping_address' => $buyer->address,
                'shipping_cost' => $shippingCost,
                'total_price' => $totalPrice,
                'status' => $status,
                'notes' => 'Mohon dikemas dengan bubble wrap tambahan.',
                'ordered_at' => $orderedAt,
            ]);

            $product->update(['status' => match ($status) {
                Order::STATUS_PENDING_PAYMENT, Order::STATUS_WAITING_VERIFICATION => Product::STATUS_RESERVED,
                Order::STATUS_CANCELLED => Product::STATUS_AVAILABLE,
                default => Product::STATUS_SOLD,
            }]);

            $this->createStatusHistory($order, Order::STATUS_PENDING_PAYMENT, $buyer, 'Pesanan dibuat.');
            $payment = null;

            if ($status !== Order::STATUS_PENDING_PAYMENT) {
                $paymentStatus = match ($status) {
                    Order::STATUS_WAITING_VERIFICATION => Payment::STATUS_PENDING,
                    Order::STATUS_CANCELLED => Payment::STATUS_REJECTED,
                    default => Payment::STATUS_VERIFIED,
                };

                $payment = Payment::create([
                    'order_id' => $order->id,
                    'payment_method' => $index % 2 === 0 ? 'bank_transfer' : 'ewallet',
                    'amount' => $totalPrice,
                    'proof_path' => null,
                    'status' => $paymentStatus,
                    'paid_at' => $orderedAt->copy()->addHours(2),
                    'verified_by' => $paymentStatus === Payment::STATUS_VERIFIED ? $admin->id : null,
                    'verified_at' => $paymentStatus === Payment::STATUS_VERIFIED ? $orderedAt->copy()->addHours(5) : null,
                    'rejection_reason' => $paymentStatus === Payment::STATUS_REJECTED ? 'Bukti transfer tidak sesuai dengan nominal tagihan.' : null,
                ]);

                $this->createStatusHistory($order, Order::STATUS_WAITING_VERIFICATION, $buyer, 'Pembayaran dikirim dan menunggu verifikasi admin.');

                if ($payment->status === Payment::STATUS_VERIFIED) {
                    $this->createStatusHistory($order, Order::STATUS_PAID, $admin, 'Pembayaran berhasil diverifikasi.');
                }
            }

            if ($status === Order::STATUS_CANCELLED) {
                $this->createStatusHistory($order, Order::STATUS_CANCELLED, $admin, 'Pesanan dibatalkan karena pembayaran ditolak.');

                continue;
            }

            $progressOrder = [Order::STATUS_PROCESSING, Order::STATUS_SHIPPED, Order::STATUS_COMPLETED];
            $progressIndex = array_search($status, $progressOrder, true);

            if ($progressIndex !== false) {
                foreach (array_slice($progressOrder, 0, $progressIndex + 1) as $progressStatus) {
                    $this->createStatusHistory($order, $progressStatus, $admin, 'Status pesanan diperbarui.');
                }
            }

            if ($status === Order::STATUS_COMPLETED) {
                Review::create([
                    'order_id' => $order->id,
                    'reviewer_id' => $buyer->id,
                    'seller_id' => $order->seller_id,
                    'product_id' => $order->product_id,
                    'rating' => fake()->numberBetween(4, 5),
                    'comment' => fake()->randomElement([
                        'Barang sesuai deskripsi, pengiriman cepat.',
                        'Kondisi iPhone masih sangat bagus dan baterai sehat.',
                        'Admin responsif, packing aman.',
                        'Transaksi lancar, puas dengan unit yang diterima.',
                    ]),
                    'is_visible' => true,
                ]);
            }
        }
    }

    private function createStatusHistory(Order $order, string $status, User $changedBy, string $notes): void
    {
        OrderStatusHistory::create([
            'order_id' => $order->id,
            'changed_by' => $changedBy->id,
            'status' => $status,
            'notes' => $notes,
        ]);
    }
}
