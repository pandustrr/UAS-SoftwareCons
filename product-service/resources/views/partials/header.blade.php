<header class="bg-white border-b border-stone-200 sticky top-0 z-50 py-2.5 px-6">
    <div class="max-w-[1000px] mx-auto flex justify-between items-center">
        <h1 class="text-[1.15rem] text-earth-700 font-bold flex items-center gap-1.5">
            <!-- Heroicons: BookOpen -->
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="w-6 h-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
            </svg>
            Toko Microservices (UAS)
        </h1>
        <nav id="main-nav" class="flex items-center gap-2">
            <button onclick="switchView('catalog')"
                class="active inline-flex items-center gap-1.5 px-3 py-1.5 text-[0.85rem] font-semibold text-stone-500 rounded-md transition duration-200 hover:bg-stone-100 hover:text-stone-900">
                <!-- Heroicons: ShoppingBag -->
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0z" />
                </svg>
                Katalog
            </button>
            <button onclick="switchView('cart')"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-[0.85rem] font-semibold text-stone-500 rounded-md transition duration-200 hover:bg-stone-100 hover:text-stone-900">
                <!-- Heroicons: ShoppingCart -->
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75 7.5 0 1 1-1.5 0 .75.75 0 0 1 1.5 0zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0z" />
                </svg>
                Keranjang (<span id="cart-count">0</span>)
            </button>
            <button onclick="switchView('orders')"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-[0.85rem] font-semibold text-stone-500 rounded-md transition duration-200 hover:bg-stone-100 hover:text-stone-900">
                <!-- Heroicons: ReceiptPercent -->
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9z" />
                </svg>
                Riwayat Order
            </button>
            <button onclick="switchView('auth')" id="nav-auth-btn"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-[0.85rem] font-semibold text-stone-500 rounded-md transition duration-200 hover:bg-stone-100 hover:text-stone-900">
                <!-- Heroicons: User -->
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0zM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                </svg>
                Masuk / Daftar
            </button>
        </nav>
        <div class="user-badge flex items-center gap-2 text-[0.85rem]" id="user-badge" style="display: none;">
            <span>Halo, <strong id="logged-in-username" class="font-bold">User</strong></span>
            <button
                class="bg-red-600 text-white border-0 px-2.5 py-1.2 rounded-md cursor-pointer text-[0.75rem] font-semibold inline-flex items-center gap-1 hover:bg-red-700 transition"
                onclick="logout()">
                <!-- Heroicons: ArrowRightOnRectangle -->
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                </svg>
                Keluar
            </button>
        </div>
    </div>
</header>
