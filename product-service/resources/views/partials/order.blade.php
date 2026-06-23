<!-- 2. SECTION KERANJANG BELANJA -->
<section id="view-cart" class="view-section">
    <h2 class="text-[1.2rem] font-bold text-earth-900 mb-4">Keranjang Belanja</h2>
    <div class="mt-4">
        <div class="overflow-x-auto border border-stone-200 rounded-lg">
            <table class="w-full border-collapse bg-white">
                <thead>
                    <tr
                        class="bg-stone-50 border-b border-stone-200 text-left text-[0.85rem] font-semibold text-stone-500">
                        <th class="p-3">Produk</th>
                        <th class="p-3">Harga Satuan</th>
                        <th class="p-3">Jumlah</th>
                        <th class="p-3">Total</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody id="cart-items" class="divide-y divide-stone-150">
                    <tr>
                        <td colspan="5" class="p-4 text-center text-stone-500">Keranjang belanja kosong.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="text-right text-[1.1rem] font-bold mt-4 mb-4 text-earth-700" id="cart-total-price">Total: Rp 0</div>

        <button
            class="bg-green-700 hover:bg-green-800 text-white font-semibold text-[0.85rem] py-2 px-4 rounded-md transition inline-flex items-center justify-center gap-1.5 float-right"
            onclick="checkout()">
            <!-- Heroicons: CreditCard -->
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                stroke="currentColor" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M2.25 8.25h19.5M2.25 9h19.5m-19.5 8.25h19.5m-19.5 0H2.25m0 0h2.25m-2.25 0v-7.5A2.25 2.25 0 0 1 4.5 6h15a2.25 2.25 0 0 1 2.25 2.25v7.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25zm3 0h3M9 16.5h3" />
            </svg>
            Selesaikan Pembelian (Checkout via Order Service)
        </button>
        <div class="clear-both"></div>
    </div>
</section>

<!-- 3. SECTION RIWAYAT ORDER -->
<section id="view-orders" class="view-section">
    <h2 class="text-[1.2rem] font-bold text-earth-900 mb-4">Riwayat Pemesanan Anda</h2>
    <div class="mt-4 flex flex-col gap-4" id="orders-list">
        <p class="text-stone-500">Silakan masuk untuk melihat riwayat order Anda.</p>
    </div>
</section>
