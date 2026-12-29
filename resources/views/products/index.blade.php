<x-app-layout title="Katalog iPhone">
    <div class="container-page py-8 sm:py-10">
        <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
            <div>
                <h1 class="page-title">Katalog iPhone</h1>
                <p class="mt-2 max-w-lg text-[13.5px] leading-6 text-ink-soft">
                    Semua unit yang sedang tersedia, lengkap dengan kapasitas, warna, dan kesehatan baterainya.
                </p>
            </div>
            <p class="shrink-0 text-[12.5px] text-ink-faint">
                <span class="font-medium text-ink">{{ $products->total() }}</span> unit ditemukan
            </p>
        </div>

        <div class="mt-6 grid gap-10 lg:grid-cols-12 lg:gap-12">
            <div class="lg:col-span-9">
                <form method="GET" action="{{ route('products.index') }}" class="rounded-xl border border-line bg-surface p-3.5 sm:p-4">
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="q" class="field-label">Kata kunci</label>
                            <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="iPhone 13, Midnight, 128GB" class="input input-sm">
                        </div>
                        <div>
                            <label for="category" class="field-label">Seri</label>
                            <select id="category" name="category" class="input input-sm">
                                <option value="">Semua seri</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected((string) ($filters['category'] ?? '') === (string) $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="condition" class="field-label">Kondisi</label>
                            <select id="condition" name="condition" class="input input-sm">
                                <option value="">Semua kondisi</option>
                                @foreach (\App\Models\Product::CONDITIONS as $value => $label)
                                    <option value="{{ $value }}" @selected(($filters['condition'] ?? '') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex items-center gap-1.5 sm:col-span-2">
                            <button type="submit" class="btn-primary btn-sm">Terapkan filter</button>
                            <a href="{{ route('products.index') }}" class="btn-quiet btn-sm">Reset</a>
                        </div>
                    </div>
                </form>

                @if ($products->isEmpty())
                    <div class="empty-state mt-8">
                        <p class="text-[15px] font-medium text-ink">Tidak ada unit yang cocok.</p>
                        <p class="mx-auto mt-1.5 max-w-sm text-[13px] leading-6 text-ink-soft">
                            Coba kata kunci lain, atau lihat seluruh unit yang tersedia.
                        </p>
                        <a href="{{ route('products.index') }}" class="btn-primary btn-sm mt-5">Lihat semua unit</a>
                    </div>
                @else
                    <div class="mt-8 grid grid-cols-2 gap-x-4 gap-y-8 sm:gap-x-5 lg:grid-cols-3">
                        @foreach ($products as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>

                    <div class="mt-12 border-t border-line pt-6">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>

            <aside class="lg:col-span-3">
                <div class="lg:sticky lg:top-24">
                    <div class="rounded-xl border border-line bg-surface p-5">
                        <p class="eyebrow">Kenapa DigiCell</p>
                        <h2 class="mt-2 text-[15px] font-semibold leading-snug tracking-tight text-ink">
                            Informasi unit ditulis apa adanya
                        </h2>
                        <p class="mt-2 text-[12.5px] leading-6 text-ink-soft">
                            Kami jual iPhone bekas, jadi yang paling penting adalah kejelasan kondisi sebelum kamu bayar.
                        </p>

                        <ul class="mt-5 space-y-4">
                            <li class="flex gap-2.5">
                                <svg class="mt-0.5 h-4 w-4 shrink-0 text-ink-faint" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                    <rect x="2.5" y="8" width="16" height="8" rx="2.5" />
                                    <path stroke-linecap="round" d="M21.5 11v2" />
                                    <path stroke-linecap="round" d="M6.5 12h4" />
                                </svg>
                                <div>
                                    <p class="text-[12.5px] font-medium text-ink">Grade &amp; baterai terukur</p>
                                    <p class="mt-0.5 text-[11.5px] leading-5 text-ink-faint">Kondisi unit dan persentase baterai tercantum di setiap produk.</p>
                                </div>
                            </li>

                            <li class="flex gap-2.5">
                                <svg class="mt-0.5 h-4 w-4 shrink-0 text-ink-faint" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.5 5 6v5.5c0 4 3 6.9 7 9 4-2.1 7-5 7-9V6l-7-2.5Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4" />
                                </svg>
                                <div>
                                    <p class="text-[12.5px] font-medium text-ink">Pembayaran diverifikasi admin</p>
                                    <p class="mt-0.5 text-[11.5px] leading-5 text-ink-faint">Bukti transfer atau e-wallet dicek manual sebelum unit dikirim.</p>
                                </div>
                            </li>

                            <li class="flex gap-2.5">
                                <svg class="mt-0.5 h-4 w-4 shrink-0 text-ink-faint" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h10v9H4z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 10h4l2 3v3h-6" />
                                    <circle cx="7.5" cy="17.5" r="1.6" />
                                    <circle cx="17" cy="17.5" r="1.6" />
                                </svg>
                                <div>
                                    <p class="text-[12.5px] font-medium text-ink">Status pesanan terlacak</p>
                                    <p class="mt-0.5 text-[11.5px] leading-5 text-ink-faint">Setiap perubahan status tercatat pada riwayat pesananmu.</p>
                                </div>
                            </li>

                            <li class="flex gap-2.5">
                                <svg class="mt-0.5 h-4 w-4 shrink-0 text-ink-faint" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m12 3.5 2.6 5.4 5.9.8-4.3 4.1 1.1 5.8-5.3-2.9-5.3 2.9 1.1-5.8L3.5 9.7l5.9-.8L12 3.5Z" />
                                </svg>
                                <div>
                                    <p class="text-[12.5px] font-medium text-ink">Ulasan dari pembeli</p>
                                    <p class="mt-0.5 text-[11.5px] leading-5 text-ink-faint">Ulasan hanya bisa ditulis setelah transaksi selesai.</p>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <dl class="mt-4 rounded-xl border border-line bg-surface-alt px-5 py-4 text-[12px]">
                        <div class="flex items-center justify-between gap-3 py-1">
                            <dt class="text-ink-faint">Unit tersedia</dt>
                            <dd class="font-medium text-ink">{{ $stats['available'] }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3 py-1">
                            <dt class="text-ink-faint">Seri iPhone</dt>
                            <dd class="font-medium text-ink">{{ $stats['series'] }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3 py-1">
                            <dt class="text-ink-faint">Ulasan pembeli</dt>
                            <dd class="font-medium text-ink">{{ $stats['reviews'] }}</dd>
                        </div>
                    </dl>

                    @guest
                        <div class="mt-4 rounded-xl bg-ink px-5 py-4 text-paper">
                            <p class="text-[12.5px] font-medium">Buat akun pembeli</p>
                            <p class="mt-1 text-[11.5px] leading-5 text-paper/70">
                                Ajukan pesanan dan pantau verifikasi pembayaran dari dashboard.
                            </p>
                            <a href="{{ route('register') }}" class="mt-3 inline-block text-[12px] font-medium underline underline-offset-4">Daftar sekarang</a>
                        </div>
                    @else
                        <div class="mt-4 rounded-xl border border-line px-5 py-4">
                            <p class="text-[12.5px] font-medium text-ink">Belum termasuk ongkir</p>
                            <p class="mt-1 text-[11.5px] leading-5 text-ink-faint">
                                Ongkos kirim Rp {{ number_format(\App\Http\Controllers\OrderController::SHIPPING_COST, 0, ',', '.') }} per pesanan.
                            </p>
                        </div>
                    @endguest
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>
