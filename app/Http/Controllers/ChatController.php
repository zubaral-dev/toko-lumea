<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    /**
     * Return chat messages for the authenticated user.
     */
    public function fetch(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'authenticated' => false,
                'messages' => [],
            ]);
        }

        $user = Auth::user();
        $messages = ChatMessage::where('user_id', $user->id)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($msg) {
                return [
                    'id' => $msg->id,
                    'is_admin' => (bool)$msg->is_admin,
                    'message' => $msg->message ?? '',
                    'attachment' => $msg->attachment ? asset('storage/' . $msg->attachment) : null,
                    'time' => $msg->created_at->format('H:i'),
                    'date' => $msg->created_at->format('d M Y'),
                ];
            });

        return response()->json([
            'authenticated' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'messages' => $messages,
        ]);
    }

    /**
     * Store a new chat message from the user, then generate bot reply if in AI mode.
     */
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'error' => 'Silakan masuk / login terlebih dahulu untuk mengirim pesan.',
            ], 401);
        }

        $request->validate([
            'message' => 'nullable|string|max:1000|required_without:attachment',
            'attachment' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:4096',
            'mode' => 'nullable|in:ai,admin',
        ]);

        $userMessage = trim((string)$request->input('message', ''));
        $mode = $request->input('mode', 'ai');

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('chat-attachments', 'public');
        }

        // Save user message
        $chat = ChatMessage::create([
            'user_id' => Auth::id(),
            'is_admin' => false,
            'message' => $userMessage !== '' ? $userMessage : null,
            'attachment' => $attachmentPath,
        ]);

        $attachmentUrl = $attachmentPath ? asset('storage/' . $attachmentPath) : null;

        // If already in admin mode, do NOT auto-reply with bot so admin sees it as unread
        if ($mode === 'admin') {
            return response()->json([
                'success' => true,
                'mode' => 'admin',
                'message' => [
                    'id' => $chat->id,
                    'is_admin' => false,
                    'message' => $chat->message ?? '',
                    'attachment' => $attachmentUrl,
                    'time' => $chat->created_at->format('H:i'),
                    'date' => $chat->created_at->format('d M Y'),
                ],
            ]);
        }

        // Check if user is asking to talk to a human admin
        if ($userMessage !== '' && preg_match('/\b(admin|cs|customer service|operator|manusia|staff|petugas|hubungi admin|chat admin)\b/i', $userMessage)) {
            $handoffReply = "Baik! Percakapan Anda sekarang diteruskan ke Admin / Customer Service LUMÉA. 👩‍💼\n\nSilakan tuliskan detail pertanyaan atau kendala Anda, Admin kami akan segera membalas di chat ini.\n\n(Klik tombol '🤖 AI Bot' di atas kapan saja untuk kembali ke asisten AI.)";
            $botMsg = ChatMessage::create([
                'user_id' => Auth::id(),
                'is_admin' => true,
                'message' => $handoffReply,
            ]);

            return response()->json([
                'success' => true,
                'switch_to_mode' => 'admin',
                'message' => [
                    'id' => $chat->id,
                    'is_admin' => false,
                    'message' => $chat->message ?? '',
                    'attachment' => $attachmentUrl,
                    'time' => $chat->created_at->format('H:i'),
                    'date' => $chat->created_at->format('d M Y'),
                ],
                'bot_reply' => [
                    'id' => $botMsg->id,
                    'is_admin' => true,
                    'message' => $botMsg->message,
                    'attachment' => null,
                    'time' => $botMsg->created_at->format('H:i'),
                    'date' => $botMsg->created_at->format('d M Y'),
                ],
            ]);
        }

        // Generate and save bot reply
        if ($attachmentPath && $userMessage === '') {
            $botReply = "Terima kasih sudah mengirimkan foto! 📸\n\nJika foto ini terkait kendala pesanan, pengajuan retur, atau ingin dicek langsung oleh tim kami, silakan klik tombol '👩‍💼 Chat Admin' di atas agar diteruskan ke Admin LUMÉA.";
        } else {
            $botReply = $this->generateBotReply($userMessage, Auth::user());
        }

        $botMsg = ChatMessage::create([
            'user_id' => Auth::id(),
            'is_admin' => true,
            'message' => $botReply,
        ]);

        return response()->json([
            'success' => true,
            'mode' => 'ai',
            'message' => [
                'id' => $chat->id,
                'is_admin' => false,
                'message' => $chat->message ?? '',
                'attachment' => $attachmentUrl,
                'time' => $chat->created_at->format('H:i'),
                'date' => $chat->created_at->format('d M Y'),
            ],
            'bot_reply' => [
                'id' => $botMsg->id,
                'is_admin' => true,
                'message' => $botMsg->message,
                'attachment' => null,
                'time' => $botMsg->created_at->format('H:i'),
                'date' => $botMsg->created_at->format('d M Y'),
            ],
        ]);
    }

    /**
     * Smart chatbot: generate contextual replies based on keywords.
     */
    private function generateBotReply(string $message, $user): string
    {
        $msg = strtolower($message);

        // ===== Greeting =====
        if (preg_match('/^(hai|halo|hi|hello|hey|selamat|assalamu|good)/i', $msg)) {
            $name = explode(' ', $user->name)[0];
            $replies = [
                "Halo {$name}! 👋 Selamat datang di LUMÉA. Ada yang bisa saya bantu hari ini? Saya bisa membantu Anda tentang produk, pesanan, pengiriman, atau promo terbaru.",
                "Hi {$name}! ✨ Terima kasih sudah menghubungi LUMÉA. Saya asisten virtual yang siap membantu. Silakan tanyakan apa saja!",
                "Selamat datang {$name}! 💎 Senang bisa membantu Anda. Ada pertanyaan tentang koleksi perhiasan kami?",
            ];
            return $replies[array_rand($replies)];
        }

        // ===== Product Inquiry =====
        if (preg_match('/(produk|koleksi|katalog|kalung|cincin|anting|gelang|perhiasan|aksesoris|barang)/i', $msg)) {
            $products = Product::inRandomOrder()->take(3)->get();
            if ($products->isEmpty()) {
                return "Koleksi perhiasan LUMÉA mencakup kalung, cincin, anting, dan gelang dengan desain eksklusif. Silakan cek katalog kami di halaman Beranda! 💎";
            }
            $list = $products->map(fn($p) => "• {$p->name} — Rp" . number_format($p->price, 0, ',', '.'))->implode("\n");
            return "Berikut beberapa produk rekomendasi kami:\n\n{$list}\n\nAnda bisa melihat semua koleksi di halaman Katalog, atau coba fitur Mix & Match untuk memadukan aksesoris! ✨";
        }

        // ===== Price / Harga =====
        if (preg_match('/(harga|berapa|mahal|murah|price|diskon|promo|potongan|flash sale)/i', $msg)) {
            return "Harga produk LUMÉA bervariasi mulai dari Rp50.000 hingga Rp500.000+. Kami juga sering mengadakan Flash Sale dengan diskon hingga 50%! ⚡\n\nCek halaman Flash Sale & Live untuk penawaran terbaru, atau tanyakan produk spesifik yang Anda minati.";
        }

        // ===== Order / Pesanan =====
        if (preg_match('/(pesan|order|beli|checkout|bayar|pembayaran|midtrans|transfer)/i', $msg)) {
            return "Untuk memesan produk:\n\n1️⃣ Pilih produk dan tambahkan ke keranjang\n2️⃣ Klik 'Lanjut Checkout'\n3️⃣ Isi data pengiriman\n4️⃣ Bayar melalui Midtrans (mendukung transfer bank, e-wallet, kartu kredit)\n\nSetelah pembayaran dikonfirmasi, pesanan Anda akan segera diproses. Status pesanan bisa dilihat di halaman Profil Anda.";
        }

        // ===== Shipping =====
        if (preg_match('/(kirim|pengiriman|ongkir|ekspedisi|kurir|sampai|lama|estimasi|tracking|resi)/i', $msg)) {
            return "Informasi pengiriman LUMÉA:\n\n📦 Kami mengirim ke seluruh Indonesia\n🚚 Pengiriman diproses dalam 1-2 hari kerja setelah pembayaran\n⏱️ Estimasi tiba: 2-5 hari kerja (tergantung lokasi)\n📋 Nomor resi akan dikirim setelah barang dikirim\n\nAda pertanyaan lain tentang pengiriman?";
        }

        // ===== Return / Retur =====
        if (preg_match('/(retur|kembalikan|tukar|rusak|cacat|refund|garansi|klaim)/i', $msg)) {
            return "Kebijakan retur LUMÉA:\n\n✅ Produk bisa ditukar/diretur dalam 7 hari setelah diterima\n📸 Sertakan foto produk dan bukti pembelian\n📧 Hubungi kami melalui chat ini untuk proses klaim\n\n⚠️ Produk harus dalam kondisi asli, belum digunakan, dan dengan packaging lengkap.\n\nApakah Anda ingin mengajukan retur?";
        }

        // ===== Mix & Match / AR =====
        if (preg_match('/(mix|match|kombinasi|try.?on|ar|virtual|kamera|coba)/i', $msg)) {
            return "Fitur Mix & Match LUMÉA memungkinkan Anda:\n\n🎨 Memadukan berbagai aksesoris untuk melihat kecocokannya\n📷 Virtual Try-On dengan kamera — coba kalung, anting, cincin, atau gelang langsung di tubuh Anda menggunakan teknologi AI!\n💾 Simpan kombinasi favorit Anda\n\nKunjungi halaman Mix & Match untuk mencobanya! ✨";
        }

        // ===== Size / Ukuran =====
        if (preg_match('/(ukuran|size|panjang|diameter|besar|kecil|pas|fit)/i', $msg)) {
            return "Panduan ukuran perhiasan LUMÉA:\n\n💍 Cincin: Tersedia ukuran 5-12 (US size)\n📿 Kalung: Panjang standar 40-60cm (bisa disesuaikan)\n⌚ Gelang: Tersedia ukuran S, M, L\n👂 Anting: One-size-fits-all dengan pengait universal\n\nGunakan fitur Virtual Try-On di Mix & Match untuk melihat tampilan sebelum membeli!";
        }

        // ===== Contact / Kontak =====
        if (preg_match('/(kontak|hubungi|telepon|email|whatsapp|wa|ig|instagram|sosmed)/i', $msg)) {
            return "Hubungi LUMÉA:\n\n📧 Email: support@lumea.id\n💬 Live Chat: Anda sedang menggunakannya!\n📱 Instagram: @lumea.jewelry\n\nJam layanan: Senin - Sabtu, 09:00 - 21:00 WIB\nDi luar jam tersebut, chatbot kami tetap siap membantu! 🤖";
        }

        // ===== Thank you =====
        if (preg_match('/(terima.?kasih|thanks|makasih|thx|thank)/i', $msg)) {
            return "Sama-sama! 😊 Senang bisa membantu Anda. Jangan ragu untuk bertanya lagi kapan saja. Semoga pengalaman berbelanja di LUMÉA menyenangkan! ✨💎";
        }

        // ===== Goodbye =====
        if (preg_match('/(bye|dah|sampai.?jumpa|selamat.?tinggal|dadah)/i', $msg)) {
            return "Sampai jumpa! 👋 Terima kasih sudah menghubungi LUMÉA. Semoga hari Anda menyenangkan! ✨";
        }

        // ===== Default / Fallback =====
        $fallbacks = [
            "Terima kasih atas pertanyaannya! Saya bisa membantu Anda tentang:\n\n• 💎 Produk & Koleksi\n• 💰 Harga & Promo\n• 📦 Pengiriman\n• 🛒 Cara Pemesanan\n• 📷 Mix & Match / Virtual Try-On\n• 🔄 Retur & Garansi\n\nSilakan tanyakan topik yang Anda butuhkan!",
            "Saya asisten virtual LUMÉA dan siap membantu! 🤖 Coba tanyakan tentang produk, harga, cara order, pengiriman, atau fitur Mix & Match kami.",
            "Maaf, saya belum sepenuhnya memahami pertanyaan Anda. Bisa dijelaskan lebih detail? Atau coba tanyakan tentang: produk, harga, order, pengiriman, atau promo. 😊",
        ];
        return $fallbacks[array_rand($fallbacks)];
    }
}
