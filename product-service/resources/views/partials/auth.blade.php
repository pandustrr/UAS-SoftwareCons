<!-- 4. SECTION AUTH (SPLIT CONTAINER) -->
<section id="view-auth" class="view-section">
    <div
        class="grid grid-cols-1 md:grid-cols-[1.2fr_0.8fr] max-w-[760px] mx-auto bg-white rounded-lg overflow-hidden border border-stone-200 shadow-md">

        <!-- Left: Visual Banner -->
        <div class="bg-cover bg-center p-8 text-white flex flex-col justify-end min-h-[220px] md:min-h-[380px] relative"
            style="background-image: linear-gradient(135deg, rgba(180, 83, 9, 0.85) 0%, rgba(146, 64, 14, 0.95) 100%), url('/images/banner.jpg');">
            <h2 class="text-2xl font-extrabold text-amber-100 mb-1.5">Gabung Sekarang</h2>
            <p class="text-sm text-amber-200 leading-relaxed">Nikmati kemudahan belanja berbagai aksesoris belajar &
                gaming dalam sistem microservices yang terintegrasi, cepat, dan aman.</p>
        </div>

        <!-- Right: Unified Toggleable Form -->
        <div class="p-8 flex flex-col justify-center">
            <div class="auth-tabs flex border-b-2 border-stone-200 mb-5 gap-4">
                <button id="tab-login"
                    class="active text-[1rem] font-bold text-stone-400 cursor-pointer pb-1.5 transition"
                    onclick="setAuthTab('login')">Masuk</button>
                <button id="tab-register" class="text-[1rem] font-bold text-stone-400 cursor-pointer pb-1.5 transition"
                    onclick="setAuthTab('register')">Daftar</button>
            </div>

            <form id="auth-form" onsubmit="handleAuthSubmit(event)">
                <!-- Name field: Hidden on login, shown on register -->
                <div class="mb-3" id="group-name" style="display: none;">
                    <label for="auth-name" class="block mb-1 text-[0.8rem] font-semibold text-earth-900">Nama
                        Lengkap</label>
                    <input type="text" id="auth-name" placeholder="Pandu Satria"
                        class="w-full px-2.5 py-1.5 border border-stone-200 rounded-md text-[0.85rem] bg-stone-50 text-earth-900 focus:outline-none focus:ring-2 focus:ring-earth-700 focus:bg-white">
                </div>

                <div class="mb-3">
                    <label for="auth-username"
                        class="block mb-1 text-[0.8rem] font-semibold text-earth-900">Username</label>
                    <input type="text" id="auth-username" required placeholder="Masukkan username"
                        class="w-full px-2.5 py-1.5 border border-stone-200 rounded-md text-[0.85rem] bg-stone-50 text-earth-900 focus:outline-none focus:ring-2 focus:ring-earth-700 focus:bg-white">
                </div>

                <!-- Phone field: Hidden on login, shown on register -->
                <div class="mb-3" id="group-phone" style="display: none;">
                    <label for="auth-phone" class="block mb-1 text-[0.8rem] font-semibold text-earth-900">Nomor
                        Telepon</label>
                    <input type="text" id="auth-phone" placeholder="081234567890"
                        class="w-full px-2.5 py-1.5 border border-stone-200 rounded-md text-[0.85rem] bg-stone-50 text-earth-900 focus:outline-none focus:ring-2 focus:ring-earth-700 focus:bg-white">
                </div>

                <div class="mb-3">
                    <label for="auth-password"
                        class="block mb-1 text-[0.8rem] font-semibold text-earth-900">Password</label>
                    <input type="password" id="auth-password" required placeholder="Minimal 6 karakter"
                        class="w-full px-2.5 py-1.5 border border-stone-200 rounded-md text-[0.85rem] bg-stone-50 text-earth-900 focus:outline-none focus:ring-2 focus:ring-earth-700 focus:bg-white">
                </div>

                <!-- Password Confirm field: Hidden on login, shown on register -->
                <div class="mb-3" id="group-password-confirm" style="display: none;">
                    <label for="auth-password-confirm"
                        class="block mb-1 text-[0.8rem] font-semibold text-earth-900">Konfirmasi Password</label>
                    <input type="password" id="auth-password-confirm" placeholder="Ulangi password"
                        class="w-full px-2.5 py-1.5 border border-stone-200 rounded-md text-[0.85rem] bg-stone-50 text-earth-900 focus:outline-none focus:ring-2 focus:ring-earth-700 focus:bg-white">
                </div>

                <button type="submit"
                    class="w-full bg-earth-700 hover:bg-earth-800 text-white font-semibold text-[0.85rem] py-2 px-4 rounded-md transition inline-flex items-center justify-center gap-1.5"
                    id="btn-auth-submit">
                    <!-- Heroicons: ArrowRightOnRectangle -->
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                    </svg>
                    Masuk ke Sistem
                </button>
            </form>

            <p class="mt-4 text-[0.8rem] text-center text-stone-500" id="auth-toggle-text">
                Belum punya akun? <a href="#" onclick="event.preventDefault(); setAuthTab('register')"
                    class="text-earth-700 font-semibold hover:underline">Daftar sekarang</a>
            </p>
        </div>

    </div>
</section>
