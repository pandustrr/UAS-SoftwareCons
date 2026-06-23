<!-- 1. SECTION KATALOG PRODUK -->
<section id="view-catalog" class="view-section active">

  <!-- Marketplace Promo Banner -->
  <div class="bg-gradient-to-r from-amber-100 to-amber-200 border border-stone-200 rounded-lg grid grid-cols-1 md:grid-cols-[1.3fr_0.7fr] overflow-hidden mb-6 shadow-sm">
    <div class="p-7 flex flex-col justify-center gap-2">
      <span class="bg-earth-700 text-white px-2.5 py-0.5 rounded-full text-[0.7rem] font-bold w-fit">PROMO MAHASISWA</span>
      <h2 class="text-[1.4rem] font-extrabold text-amber-950 leading-tight">Upgrade Setup Belajar & Gaming Anda!</h2>
      <p class="text-amber-800 text-[0.85rem]">Dapatkan diskon s/d 50% untuk berbagai aksesoris pilihan. Gunakan kesempatan emas ini untuk meningkatkan produktivitas kuliah Anda secara maksimal.</p>
    </div>
    <div class="relative hidden md:block">
      <img src="/images/banner.jpg" alt="Promo Banner" class="w-full h-full object-cover">
    </div>
  </div>

  <div class="flex justify-between items-center mb-4">
    <h2 class="text-[1.2rem] font-bold text-earth-900">Daftar Produk</h2>
    <button class="bg-earth-700 hover:bg-earth-800 text-white border-0 py-1.5 px-3 rounded-md cursor-pointer font-semibold text-[0.85rem] transition inline-flex items-center justify-center gap-1.5" onclick="toggleAddProductForm()" id="btn-add-prod-toggle">
      <!-- Heroicons: Plus -->
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
      </svg>
      Tambah Produk (Admin)
    </button>
  </div>

  <!-- Form Tambah Produk (Laravel POST) -->
  <div id="add-product-form-container" class="bg-white p-5 rounded-md border border-stone-200 shadow-sm mb-8 max-w-[600px]" style="display: none;">
    <h2 id="form-product-title" class="mb-4 text-[1.05rem] font-bold border-b border-stone-200 pb-1.5 text-earth-700">Tambah Produk Baru ke Laravel Service</h2>
    <form id="add-product-form" onsubmit="saveProduct(event)">
      <div class="mb-3">
        <label for="p-name" class="block mb-1 text-[0.8rem] font-semibold text-earth-900">Nama Produk</label>
        <input type="text" id="p-name" required placeholder="Contoh: Keyboard Mechanical" class="w-full px-2.5 py-1.5 border border-stone-200 rounded-md text-[0.85rem] bg-stone-50 text-earth-900 focus:outline-none focus:ring-2 focus:ring-earth-700 focus:bg-white">
      </div>
      <div class="mb-3">
        <label for="p-desc" class="block mb-1 text-[0.8rem] font-semibold text-earth-900">Deskripsi</label>
        <textarea id="p-desc" rows="3" required placeholder="Deskripsi detail produk..." class="w-full px-2.5 py-1.5 border border-stone-200 rounded-md text-[0.85rem] bg-stone-50 text-earth-900 focus:outline-none focus:ring-2 focus:ring-earth-700 focus:bg-white"></textarea>
      </div>
      <div class="mb-3">
        <label for="p-price" class="block mb-1 text-[0.8rem] font-semibold text-earth-900">Harga (Rp)</label>
        <input type="number" id="p-price" required placeholder="Contoh: 450000" class="w-full px-2.5 py-1.5 border border-stone-200 rounded-md text-[0.85rem] bg-stone-50 text-earth-900 focus:outline-none focus:ring-2 focus:ring-earth-700 focus:bg-white">
      </div>
      <div class="mb-3">
        <label for="p-stock" class="block mb-4 text-[0.8rem] font-semibold text-earth-900">Stok Awal</label>
        <input type="number" id="p-stock" required placeholder="Contoh: 15" class="w-full px-2.5 py-1.5 border border-stone-200 rounded-md text-[0.85rem] bg-stone-50 text-earth-900 focus:outline-none focus:ring-2 focus:ring-earth-700 focus:bg-white">
      </div>
      <div class="flex gap-2">
        <button type="button" onclick="cancelProductForm()" id="btn-cancel-product" class="w-1/3 bg-stone-200 hover:bg-stone-300 text-stone-700 py-2 px-4 rounded-md font-semibold text-[0.85rem] transition inline-flex items-center justify-center gap-1" style="display: none;">
          Batal
        </button>
        <button type="submit" id="btn-product-submit" class="w-full bg-earth-700 hover:bg-earth-800 text-white py-2 px-4 rounded-md font-semibold text-[0.85rem] transition inline-flex items-center justify-center gap-1.5">
          <!-- Heroicons: Check -->
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
          </svg>
          <span id="btn-product-submit-text">Simpan ke Product Service (Laravel)</span>
        </button>
      </div>
    </form>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4" id="products-list">
    <!-- Diisi oleh Javascript dari API Laravel -->
    <p class="col-span-full text-center text-stone-500 py-6">Memuat produk dari Laravel service (localhost:8000)...</p>
  </div>
</section>
