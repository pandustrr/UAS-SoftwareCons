<script>
    // URLs microservices
    const AUTH_URL = 'http://localhost:3001/api';
    const PRODUCT_URL = '/api'; 
    const ORDER_URL = 'http://localhost:3003/api';

    // State aplikasi
    let token = localStorage.getItem('token') || null;
    let user = JSON.parse(localStorage.getItem('user')) || null;
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    let editProductId = null;

    // Inisialisasi
    document.addEventListener('DOMContentLoaded', () => {
        checkAuthStatus();
        loadProducts();
        updateCartCount();
    });

    function showAlert(message, type = 'success') {
        const box = document.getElementById('alert-box');
        const bgClass = type === 'success' ? 'bg-green-100 text-green-800 border-green-200' :
            'bg-red-100 text-red-800 border-red-200';
        const icon = type === 'success' ?
            `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 flex-shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" /></svg>` :
            `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 flex-shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" /></svg>`;
        box.innerHTML =
            `<div class="p-3 rounded-md mb-4 text-[0.85rem] flex items-center gap-2 border ${bgClass}">${icon} <span>${message}</span></div>`;
        setTimeout(() => {
            box.innerHTML = '';
        }, 5000);
    }

    // Pindah Tab / View
    function switchView(viewName) {
        document.querySelectorAll('.view-section').forEach(sec => sec.classList.remove('active'));
        document.querySelectorAll('#main-nav button').forEach(btn => btn.classList.remove('active'));

        document.getElementById(`view-${viewName}`).classList.add('active');

        // Highlight button navigasi
        const buttons = document.querySelectorAll('#main-nav button');
        buttons.forEach(btn => {
            if (btn.getAttribute('onclick').includes(viewName)) {
                btn.classList.add('active');
            }
        });

        if (viewName === 'cart') {
            renderCart();
        } else if (viewName === 'orders') {
            loadOrders();
        }
    }

    // Toggle Form Tambah Produk
    function toggleAddProductForm() {
        const container = document.getElementById('add-product-form-container');
        container.style.display = container.style.display === 'none' ? 'block' : 'none';
    }

    // Status Autentikasi
    function checkAuthStatus() {
        const btnAddToggle = document.getElementById('btn-add-prod-toggle');
        if (token && user) {
            document.getElementById('nav-auth-btn').style.display = 'none';
            document.getElementById('user-badge').style.display = 'flex';
            document.getElementById('logged-in-username').innerText = user.name + ` (${user.role})`;

            // Show/Hide Admin Product CRUD button based on role
            if (user.role === 'admin') {
                if (btnAddToggle) btnAddToggle.style.display = 'inline-flex';
            } else {
                if (btnAddToggle) btnAddToggle.style.display = 'none';
                const container = document.getElementById('add-product-form-container');
                if (container) container.style.display = 'none';
            }
        } else {
            document.getElementById('nav-auth-btn').style.display = 'block';
            document.getElementById('user-badge').style.display = 'none';
            if (btnAddToggle) btnAddToggle.style.display = 'none';
            const container = document.getElementById('add-product-form-container');
            if (container) container.style.display = 'none';
        }
    }

    // State Autentikasi Form (Tab Toggle)
    let authMode = 'login';

    function setAuthTab(mode) {
        authMode = mode;

        const tabLogin = document.getElementById('tab-login');
        const tabRegister = document.getElementById('tab-register');
        const btnSubmit = document.getElementById('btn-auth-submit');
        const toggleText = document.getElementById('auth-toggle-text');

        const groupName = document.getElementById('group-name');
        const groupPhone = document.getElementById('group-phone');
        const groupPasswordConfirm = document.getElementById('group-password-confirm');
        const authName = document.getElementById('auth-name');
        const authPhone = document.getElementById('auth-phone');
        const authPasswordConfirm = document.getElementById('auth-password-confirm');

        if (mode === 'login') {
            tabLogin.classList.add('active');
            tabRegister.classList.remove('active');

            groupName.style.display = 'none';
            groupPhone.style.display = 'none';
            groupPasswordConfirm.style.display = 'none';
            authName.required = false;
            authPhone.required = false;
            authPasswordConfirm.required = false;

            btnSubmit.innerHTML = `
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
        </svg>
        Masuk ke Sistem
      `;
            toggleText.innerHTML =
                `Belum punya akun? <a href="#" onclick="event.preventDefault(); setAuthTab('register')" class="text-earth-700 font-semibold hover:underline">Daftar sekarang</a>`;
        } else {
            tabLogin.classList.remove('active');
            tabRegister.classList.add('active');

            groupName.style.display = 'block';
            groupPhone.style.display = 'block';
            groupPasswordConfirm.style.display = 'block';
            authName.required = true;
            authPhone.required = true;
            authPasswordConfirm.required = true;

            btnSubmit.innerHTML = `
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
          <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0zM4 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 10.374 21c-2.331 0-4.512-.645-6.374-1.766z" />
        </svg>
        Daftar Akun Baru
      `;
            toggleText.innerHTML =
                `Sudah memiliki akun? <a href="#" onclick="event.preventDefault(); setAuthTab('login')" class="text-earth-700 font-semibold hover:underline">Masuk di sini</a>`;
        }
    }

    async function handleAuthSubmit(e) {
        e.preventDefault();

        const email = document.getElementById('auth-username').value;
        const password = document.getElementById('auth-password').value;

        if (authMode === 'login') {
            try {
                const res = await fetch(`${AUTH_URL}/auth/login`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        email,
                        password
                    })
                });
                const data = await res.json();

                if (!res.ok) throw new Error(data.message || 'Username atau password salah');

                token = data.token;
                user = data.user;
                localStorage.setItem('token', token);
                localStorage.setItem('user', JSON.stringify(user));

                showAlert(`Selamat datang kembali, ${user.name}!`);
                checkAuthStatus();
                loadProducts();
                switchView('catalog');
                document.getElementById('auth-form').reset();
            } catch (err) {
                showAlert(err.message, 'error');
            }
        } else {
            const name = document.getElementById('auth-name').value;
            const phone = document.getElementById('auth-phone').value;
            const passwordConfirm = document.getElementById('auth-password-confirm').value;

            if (password !== passwordConfirm) {
                showAlert('Password dan konfirmasi password tidak cocok!', 'error');
                return;
            }

            try {
                const res = await fetch(`${AUTH_URL}/auth/register`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        name,
                        email,
                        phone,
                        password
                    })
                });
                const data = await res.json();

                if (!res.ok) throw new Error(data.message || 'Gagal melakukan registrasi');

                showAlert('Pendaftaran akun berhasil! Silakan masuk menggunakan form login.');
                setAuthTab('login');
                document.getElementById('auth-form').reset();
            } catch (err) {
                showAlert(err.message, 'error');
            }
        }
    }

    // LOGIC: LOGOUT
    function logout() {
        token = null;
        user = null;
        localStorage.removeItem('token');
        localStorage.removeItem('user');
        showAlert('Anda berhasil logout.');
        cancelProductForm();
        checkAuthStatus();
        loadProducts();
        switchView('catalog');
    }

    // LOGIC: LOAD PRODUCTS (Laravel) - Render with Tailwind
    async function loadProducts() {
        const container = document.getElementById('products-list');
        try {
            const res = await fetch(`${PRODUCT_URL}/products`);
            if (!res.ok) throw new Error('Gagal mengambil data produk dari Laravel');
            const products = await res.json();

            if (products.length === 0) {
                container.innerHTML = `<p class="col-span-full text-center text-stone-500 py-6">
          Katalog produk kosong. Silakan tambah produk baru menggunakan form di atas!
        </p>`;
                return;
            }

            container.innerHTML = products.map(prod => `
        <div class="bg-white border border-stone-200 rounded-lg p-4 shadow-sm flex flex-col justify-between" id="product-card-${prod.id}"
             data-name="${prod.name.replace(/"/g, '&quot;')}"
             data-desc="${prod.description.replace(/"/g, '&quot;')}"
             data-price="${prod.price}"
             data-stock="${prod.stock}">
          <div>
            <div class="text-[0.95rem] font-bold text-earth-900 mb-1">${prod.name}</div>
            <div class="text-earth-muted text-[0.8rem] mb-3">${prod.description}</div>
          </div>
          <div>
            <div class="text-[1.05rem] font-bold text-earth-700 mb-0.5">Rp ${prod.price.toLocaleString('id-ID')}</div>
            <div class="text-[0.75rem] text-stone-500 mb-3">Sisa stok: <strong>${prod.stock}</strong></div>
            <div class="flex gap-1.5 items-center">
              <input type="number" id="qty-${prod.id}" value="1" min="1" max="${prod.stock}" class="w-[50px] p-1.5 border border-stone-200 rounded-md text-center bg-stone-50 text-[0.85rem] focus:outline-none focus:ring-1 focus:ring-earth-700">
              <button class="w-full bg-earth-700 hover:bg-earth-800 text-white border-0 py-1.5 px-3 rounded-md cursor-pointer font-semibold text-[0.85rem] transition inline-flex items-center justify-center gap-1.5" onclick="addToCart(${prod.id}, '${prod.name}', ${prod.price}, ${prod.stock})">
                <!-- Heroicons: ShoppingCart (Mini) -->
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75 7.5 0 1 1-1.5 0 .75.75 0 0 1 1.5 0zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0z" />
                </svg>
                Beli
              </button>
            </div>
            ${user && user.role === 'admin' ? `
            <div class="flex gap-1.5 mt-3 pt-3 border-t border-stone-100">
              <button class="w-1/2 bg-amber-600 hover:bg-amber-700 text-white border-0 py-1.5 px-2.5 rounded-md cursor-pointer font-semibold text-[0.8rem] transition inline-flex items-center justify-center gap-1" onclick="editProductFromCard(${prod.id})">
                <!-- Heroicons: PencilSquare -->
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                </svg>
                Edit
              </button>
              <button class="w-1/2 bg-red-600 hover:bg-red-700 text-white border-0 py-1.5 px-2.5 rounded-md cursor-pointer font-semibold text-[0.8rem] transition inline-flex items-center justify-center gap-1" onclick="deleteProduct(${prod.id})">
                <!-- Heroicons: Trash -->
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                </svg>
                Hapus
              </button>
            </div>
            ` : ''}
          </div>
        </div>
      `).join('');
        } catch (err) {
            container.innerHTML = `<p class="col-span-full text-center text-red-600 font-semibold py-6">
        Error: Gagal memuat produk (${err.message}). Pastikan Product Service (Laravel) berjalan di port 8000.
      </p>`;
        }
    }

    // LOGIC: EDIT PRODUCT MODE
    function editProductFromCard(id) {
        const card = document.getElementById(`product-card-${id}`);
        const name = card.getAttribute('data-name');
        const description = card.getAttribute('data-desc');
        const price = parseInt(card.getAttribute('data-price'));
        const stock = parseInt(card.getAttribute('data-stock'));
        editProduct(id, name, description, price, stock);
    }

    function editProduct(id, name, description, price, stock) {
        editProductId = id;
        document.getElementById('form-product-title').innerText = `Edit Produk (ID: ${id})`;
        document.getElementById('p-name').value = name;
        document.getElementById('p-desc').value = description;
        document.getElementById('p-price').value = price;
        document.getElementById('p-stock').value = stock;

        document.getElementById('btn-product-submit-text').innerText = 'Simpan Perubahan';
        document.getElementById('btn-cancel-product').style.display = 'inline-flex';

        const formContainer = document.getElementById('add-product-form-container');
        formContainer.style.display = 'block';
        formContainer.scrollIntoView({ behavior: 'smooth' });
    }

    // LOGIC: CANCEL PRODUCT FORM
    function cancelProductForm() {
        editProductId = null;
        document.getElementById('form-product-title').innerText = 'Tambah Produk Baru ke Laravel Service';
        document.getElementById('add-product-form').reset();
        document.getElementById('btn-product-submit-text').innerText = 'Simpan ke Product Service (Laravel)';
        document.getElementById('btn-cancel-product').style.display = 'none';
        document.getElementById('add-product-form-container').style.display = 'none';
    }

    // LOGIC: SAVE PRODUCT (ADD OR UPDATE)
    async function saveProduct(e) {
        e.preventDefault();
        const name = document.getElementById('p-name').value;
        const description = document.getElementById('p-desc').value;
        const price = parseInt(document.getElementById('p-price').value);
        const stock = parseInt(document.getElementById('p-stock').value);

        const method = editProductId ? 'PUT' : 'POST';
        const url = editProductId ? `${PRODUCT_URL}/products/${editProductId}` : `${PRODUCT_URL}/products`;

        try {
            const res = await fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`
                },
                body: JSON.stringify({
                    name,
                    description,
                    price,
                    stock
                })
            });
            const data = await res.json();

            if (!res.ok) throw new Error(data.message || 'Gagal menyimpan produk');

            if (editProductId) {
                showAlert('Produk berhasil diubah!');
            } else {
                showAlert('Produk baru berhasil ditambahkan ke Laravel Service!');
            }

            cancelProductForm();
            loadProducts(); // Refresh list produk
        } catch (err) {
            showAlert(err.message, 'error');
        }
    }

    // LOGIC: DELETE PRODUCT (Laravel)
    async function deleteProduct(id) {
        if (!confirm('Apakah Anda yakin ingin menghapus produk ini?')) {
            return;
        }

        try {
            const res = await fetch(`${PRODUCT_URL}/products/${id}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`
                }
            });
            const data = await res.json();

            if (!res.ok) throw new Error(data.message || 'Gagal menghapus produk');

            showAlert('Produk berhasil dihapus!');
            loadProducts(); // Refresh list produk
        } catch (err) {
            showAlert(err.message, 'error');
        }
    }

    // LOGIC: SHOPPING CART
    function updateCartCount() {
        const count = cart.reduce((total, item) => total + item.quantity, 0);
        document.getElementById('cart-count').innerText = count;
    }

    function addToCart(id, name, price, stock) {
        const qtyInput = document.getElementById(`qty-${id}`);
        const quantity = parseInt(qtyInput.value);

        if (quantity <= 0 || quantity > stock) {
            showAlert('Jumlah pembelian tidak valid atau melebihi stok yang tersedia', 'error');
            return;
        }

        const existingIndex = cart.findIndex(item => item.product_id === id);
        if (existingIndex > -1) {
            if (cart[existingIndex].quantity + quantity > stock) {
                showAlert('Total barang di keranjang melebihi stok yang tersedia!', 'error');
                return;
            }
            cart[existingIndex].quantity += quantity;
        } else {
            cart.push({
                product_id: id,
                name,
                price,
                quantity
            });
        }

        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartCount();
        showAlert(`Berhasil menambahkan ${quantity} '${name}' ke keranjang.`);
    }

    function removeFromCart(id) {
        cart = cart.filter(item => item.product_id !== id);
        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartCount();
        renderCart();
    }

    function renderCart() {
        const container = document.getElementById('cart-items');
        if (cart.length === 0) {
            container.innerHTML =
                `<tr><td colspan="5" class="p-4 text-center text-stone-500">Keranjang belanja kosong.</td></tr>`;
            document.getElementById('cart-total-price').innerText = 'Total: Rp 0';
            return;
        }

        let total = 0;
        container.innerHTML = cart.map(item => {
            const itemTotal = item.price * item.quantity;
            total += itemTotal;
            return `
        <tr class="border-b border-stone-200">
          <td class="p-3"><strong>${item.name}</strong></td>
          <td class="p-3">Rp ${item.price.toLocaleString('id-ID')}</td>
          <td class="p-3">${item.quantity}</td>
          <td class="p-3">Rp ${itemTotal.toLocaleString('id-ID')}</td>
          <td class="p-3">
            <button class="bg-red-600 text-white border-0 px-2.5 py-1 rounded-md cursor-pointer text-[0.75rem] font-semibold hover:bg-red-700 transition" onclick="removeFromCart(${item.product_id})">Hapus</button>
          </td>
        </tr>
      `;
        }).join('');

        document.getElementById('cart-total-price').innerText = `Total: Rp ${total.toLocaleString('id-ID')}`;
    }

    // LOGIC: CHECKOUT (Order Service Express.js -> calls product & auth)
    async function checkout() {
        if (!token) {
            showAlert('Anda harus masuk/login terlebih dahulu untuk melakukan checkout!', 'error');
            switchView('auth');
            return;
        }

        if (cart.length === 0) {
            showAlert('Keranjang Anda masih kosong!', 'error');
            return;
        }

        try {
            const res = await fetch(`${ORDER_URL}/orders`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${token}`
                },
                body: JSON.stringify({
                    items: cart
                })
            });

            if (!res.ok) {
                const errData = await res.json();
                throw new Error(errData.message || 'Checkout gagal diproses');
            }

            showAlert('Pemesanan Anda berhasil dibuat dan stok produk telah dikurangi!');
            // Kosongkan keranjang
            cart = [];
            localStorage.removeItem('cart');
            updateCartCount();
            switchView('orders');
        } catch (err) {
            showAlert(err.message, 'error');
        }
    }

    // LOGIC: LOAD ORDERS HISTORY (Order Service) - Render with Tailwind
    async function loadOrders() {
        const container = document.getElementById('orders-list');
        if (!token) {
            container.innerHTML =
                `<p class="text-stone-500">Silakan masuk/login untuk melihat riwayat pembelian Anda.</p>`;
            return;
        }

        try {
            const res = await fetch(`${ORDER_URL}/orders`, {
                headers: {
                    'Authorization': `Bearer ${token}`
                }
            });
            if (!res.ok) throw new Error('Gagal mengambil riwayat order');
            const orders = await res.json();

            if (orders.length === 0) {
                container.innerHTML = `<p class="text-stone-500">Anda belum melakukan pemesanan apa pun.</p>`;
                return;
            }

            container.innerHTML = orders.map(ord => `
        <div class="bg-white border border-stone-200 rounded-lg p-4 shadow-sm">
          <div class="flex justify-between border-b border-stone-200 pb-2.5 mb-3 text-[0.85rem]">
            <div>No. Order: <span class="font-bold text-earth-700">#${ord.id}</span> | Tanggal: ${new Date(ord.createdAt).toLocaleString('id-ID')}</div>
            <div>Status: <span class="px-2.5 py-0.5 rounded-full text-[0.75rem] font-semibold bg-green-100 text-green-800">${ord.status.toUpperCase()}</span></div>
          </div>
          <table class="w-full text-[0.9rem] border-collapse">
            <thead>
              <tr class="border-b border-stone-200 text-left text-stone-500 text-[0.85rem] font-semibold">
                <th class="pb-2">Nama Produk</th>
                <th class="pb-2">Harga</th>
                <th class="pb-2">Qty</th>
                <th class="pb-2">Total</th>
              </tr>
            </thead>
            <tbody>
              ${ord.items.map(item => `
                <tr class="border-b border-dashed border-stone-100 text-stone-700 text-[0.85rem]">
                  <td class="py-2 font-medium">${item.product_name}</td>
                  <td class="py-2">Rp ${item.price.toLocaleString('id-ID')}</td>
                  <td class="py-2">${item.quantity}</td>
                  <td class="py-2 font-semibold">Rp ${(item.price * item.quantity).toLocaleString('id-ID')}</td>
                </tr>
              `).join('')}
            </tbody>
          </table>
          <div class="text-right mt-4 font-bold text-[1.05rem] text-stone-900">
            Total Bayar: <span class="text-earth-700">Rp ${ord.total_price.toLocaleString('id-ID')}</span>
          </div>
        </div>
      `).join('');
        } catch (err) {
            container.innerHTML =
                `<p class="text-red-600 font-semibold">Error: Gagal memuat data order (${err.message}).</p>`;
        }
    }
</script>
