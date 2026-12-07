<footer class="w-full bg-stone-950 text-white py-14 font-sans border-t border-[#EAEAEA]">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-10">

        <!-- Brand Info -->
        <div class="space-y-4">
            <h2 class="font-serif text-2xl tracking-[.2em] text-white">LUMÉA</h2>
            <p class="text-sm leading-relaxed">
                Elegansi dalam setiap detail. Temukan koleksi aksesoris premium untuk melengkapi gaya terbaik Anda setiap hari.
            </p>
        </div>

        <!-- Customer Service -->
        <div>
            <h3 class="text-white font-semibold mb-4 uppercase tracking-wider text-xs">Layanan Pelanggan</h3>
            <ul class="space-y-3 text-sm">
                <li>
                    <a href="tel:+6281234567890" class="flex items-center gap-3 hover:text-[#FF9900] transition-colors">
                        <span class="text-lg">📞</span> +62 812-3456-7890
                    </a>
                </li>
                <li>
                    <a href="mailto:support@lumea.id" class="flex items-center gap-3 hover:text-[#FF9900] transition-colors">
                        <span class="text-lg">✉️</span> support@lumea.id
                    </a>
                </li>
                <li>
                    <button type="button" id="liveChatBtn" class="flex items-center gap-3 hover:text-[#FF9900] transition-colors">
                        <span class="text-lg">💬</span> Live Chat
                    </button>
                </li>
            </ul>
        </div>

        <!-- Payment Methods -->
        <div>
            <h3 class="text-white font-semibold mb-4 uppercase tracking-wider text-xs">Pembayaran</h3>
            <div class="flex flex-wrap gap-3">
                <div class="bg-white p-2 rounded border border-[#EAEAEA] hover:border-[#CCCCCC] hover:shadow-md transition duration-300">
                    <img src="{{ asset('images/midtrans.png') }}" alt="Midtrans" class="h-6 w-auto object-contain">
                </div>
                <div class="bg-white p-2 rounded border border-[#EAEAEA] hover:border-[#CCCCCC] hover:shadow-md transition duration-300">
                    <img src="{{ asset('images/visa.png') }}" alt="Visa" class="h-6 w-auto object-contain">
                </div>
                <div class="bg-white p-2 rounded border border-[#EAEAEA] hover:border-[#CCCCCC] hover:shadow-md transition duration-300">
                    <img src="{{ asset('images/qris.png') }}" alt="QRIS" class="h-6 w-auto object-contain">
                </div>
            </div>
        </div>

        <!-- Shipping -->
        <div>
            <h3 class="text-white font-semibold mb-4 uppercase tracking-wider text-xs">Pengiriman</h3>
            <div class="flex flex-wrap gap-3">
                <div class="bg-white p-2 rounded border border-[#EAEAEA] hover:border-[#CCCCCC] hover:shadow-md transition duration-300">
                    <img src="{{ asset('images/jne.png') }}" alt="JNE" class="h-6 w-auto object-contain">
                </div>
                <div class="bg-white p-2 rounded border border-[#EAEAEA] hover:border-[#CCCCCC] hover:shadow-md transition duration-300">
                    <img src="{{ asset('images/jnt.png') }}" alt="J&T" class="h-6 w-auto object-contain">
                </div>
            </div>
        </div>

    </div>

    <!-- Copyright & Links -->
    <div class="max-w-7xl mx-auto px-6 mt-12 pt-8 border-t border-[#EAEAEA] flex flex-col md:flex-row justify-between items-center text-xs">
        <p>&copy; {{ date('Y') }} LUMÉA Accessories. Semua hak cipta dilindungi.</p>
        <div class="flex gap-6 mt-4 md:mt-0">
            <a href="#" class="hover:text-[#FF9900] transition-colors">Kebijakan Privasi</a>
            <a href="#" class="hover:text-[#FF9900] transition-colors">Syarat & Ketentuan</a>
        </div>
    </div>
</footer>

@include('components.live-chat-widget')
