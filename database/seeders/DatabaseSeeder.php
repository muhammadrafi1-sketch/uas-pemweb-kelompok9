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
            $superadmin = $this->createUser('Super Admin', 'superadmin', 'superadmin@isecond.test', User::ROLE_SUPERADMIN);
            $admin = $this->createUser('Admin iSecond', 'admin', 'admin@isecond.test', User::ROLE_ADMIN);
            $seller = $this->createUser('Toko Gadget Bandung', 'seller', 'seller@isecond.test', User::ROLE_SELLER);
            $sellerTwo = $this->createUser('iBox Pre-owned', 'seller2', 'seller2@isecond.test', User::ROLE_SELLER);
            $sellerThree = $this->createUser('Rafi Phone Store', 'seller3', 'seller3@isecond.test', User::ROLE_SELLER);
            $buyer = $this->createUser('Budi Santoso', 'buyer', 'buyer@isecond.test', User::ROLE_BUYER);

            $sellers = collect([$seller, $sellerTwo, $sellerThree]);
            $buyers = collect([$buyer])
                ->concat(User::factory()->count(14)->buyer()->create());
            $categories = $this->createCategories();
            $products = $this->createProducts($categories, $sellers);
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
     * @param  Collection<int, User>  $sellers
     * @return Collection<int, Product>
     */
    private function createProducts(Collection $categories, Collection $sellers): Collection
    {
        $models = [
            ['iPhone 11', '64GB'],
            ['iPhone 12', '128GB'],
            ['iPhone 13', '128GB'],
            ['iPhone 14', '256GB'],
            ['iPhone 15', '256GB'],
            ['iPhone 16', '256GB'],
            ['iPhone SE', '128GB'],
            ['iPhone XR', '64GB'],
        ];
        $colors = ['Midnight', 'Starlight', 'Blue', 'Purple', 'Red', 'Green'];
        $conditions = array_keys(Product::CONDITIONS);

        return collect(range(1, 35))->map(function (int $index) use ($categories, $sellers, $models, $colors, $conditions): Product {
            [$model, $storage] = $models[($index - 1) % count($models)];
            $name = $model.' '.$storage;
            $condition = $conditions[$index % count($conditions)];

            return Product::create([
                'category_id' => $categories[($index - 1) % $categories->count()]->id,
                'seller_id' => $sellers[($index - 1) % $sellers->count()]->id,
                'name' => $name,
                'slug' => Str::slug($name).'-'.fake()->unique()->numerify('####'),
                'description' => 'Unit '.$name.' kondisi '.Product::CONDITIONS[$condition].'. Sudah melalui pengecekan fungsi dan baterai. Kelengkapan sesuai foto dan deskripsi.',
                'price' => fake()->numberBetween(35, 150) * 100000,
                'condition_grade' => $condition,
                'storage' => $storage,
                'color' => $colors[$index % count($colors)],
                'battery_health' => fake()->numberBetween(82, 100),
                'image_path' => null,
                'status' => Product::STATUS_AVAILABLE,
            ]);
        });
    }

    /**
     * @param  Collection<int, Product>  $products
     * @param  Collection<int, User>  $buyers
     */
    private function createOrdersAndPayments(Collection $products, Collection $buyers, User $admin): void
    {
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
            $product = $products[$index];
            $buyer = $buyers[$index % $buyers->count()];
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
                        'Penjual responsif, packing aman.',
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
