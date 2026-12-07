<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Live Chat Pelanggan — LUMÉA Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-100 text-stone-800">
<div class="min-h-screen md:flex">

    <!-- SIDEBAR -->
    @include('admin.partials.sidebar', ['active' => 'chat'])

    <!-- KONTEN UTAMA -->
    <main class="min-w-0 flex-1 p-5 md:p-8 flex flex-col h-screen overflow-hidden">
        
        <!-- HEADER -->
        <div class="mb-5 flex items-center justify-between">
            <div>
                <p class="text-xs uppercase tracking-[.25em] text-amber-700">Layanan Pelanggan</p>
                <h1 class="mt-1 font-serif text-2xl md:text-3xl font-bold text-stone-900">Live Chat Pelanggan</h1>
            </div>
            <div class="flex items-center gap-2 bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-full text-xs text-emerald-800">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Sistem Chat Realtime Aktif</span>
            </div>
        </div>

        <!-- CHAT INTERFACE CONTAINER -->
        <div class="flex-1 bg-white rounded-xl shadow-sm border border-stone-200 overflow-hidden flex flex-col md:flex-row min-h-0">

            <!-- KOLOM KIRI: DAFTAR PERCAKAPAN PELANGGAN -->
            <div class="w-full md:w-80 lg:w-96 border-r border-stone-200 flex flex-col bg-stone-50/50">
                <!-- Search & Filter -->
                <div class="p-4 border-b border-stone-200 bg-white">
                    <div class="relative">
                        <input type="text"
                               id="customerSearch"
                               placeholder="Cari nama atau email..."
                               class="w-full pl-9 pr-4 py-2 text-xs rounded-lg border border-stone-300 focus:outline-none focus:border-amber-700 bg-stone-50">
                        <svg class="w-4 h-4 text-stone-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                </div>

                <!-- List Pelanggan -->
                <div id="conversationsList" class="flex-1 overflow-y-auto divide-y divide-stone-100">
                    @forelse ($customers as $c)
                        @php
                            $isSelected = $selectedCustomer && $selectedCustomer->id === $c->id;
                            $initials = strtoupper(substr($c->name, 0, 2));
                        @endphp
                        <a href="{{ route('admin.chat.index', ['user_id' => $c->id]) }}"
                           data-customer-id="{{ $c->id }}"
                           data-customer-name="{{ strtolower($c->name) }}"
                           data-customer-email="{{ strtolower($c->email) }}"
                           class="conversation-item block p-4 transition hover:bg-amber-50/50 {{ $isSelected ? 'bg-amber-50/80 border-l-4 border-amber-700' : '' }}">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-full bg-stone-800 text-amber-300 font-serif font-bold text-xs flex items-center justify-center shrink-0">
                                    {{ $initials }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between mb-1">
                                        <h4 class="text-xs font-bold text-stone-900 truncate">{{ $c->name }}</h4>
                                        @if ($c->last_message)
                                            <span class="text-[10px] text-stone-400 shrink-0">
                                                {{ $c->last_message->created_at->format('H:i') }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-[11px] text-stone-500 truncate mb-1">
                                        @if ($c->last_message)
                                            <span class="text-stone-400">{{ $c->last_message->is_admin ? 'Anda: ' : '' }}</span>
                                            {{ $c->last_message->message }}
                                        @else
                                            <span class="text-stone-400 italic">Belum ada obrolan</span>
                                        @endif
                                    </p>
                                    <span class="text-[10px] text-stone-400 block truncate">{{ $c->email }}</span>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="p-8 text-center text-xs text-stone-400">
                            Belum ada pelanggan terdaftar.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- KOLOM KANAN: RUANG CHAT AKTIF -->
            <div class="flex-1 flex flex-col min-h-0 bg-stone-100/30">
                @if ($selectedCustomer)
                    <!-- Header Obrolan -->
                    <div class="p-4 px-6 border-b border-stone-200 bg-white flex items-center justify-between shrink-0">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-amber-800 text-white font-serif font-bold text-xs flex items-center justify-center">
                                {{ strtoupper(substr($selectedCustomer->name, 0, 2)) }}
                            </div>
                            <div>
                                <h2 class="text-sm font-bold text-stone-900 flex items-center gap-2">
                                    <span>{{ $selectedCustomer->name }}</span>
                                    <span class="inline-block w-2 h-2 rounded-full bg-emerald-500"></span>
                                </h2>
                                <p class="text-xs text-stone-500">
                                    {{ $selectedCustomer->email }} &bull; {{ $selectedCustomer->phone ?? 'Tidak ada no. hp' }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.customers.show', $selectedCustomer) }}"
                               target="_blank"
                               class="rounded border border-stone-300 px-3 py-1.5 text-xs text-stone-700 hover:bg-stone-50 transition flex items-center gap-1.5">
                                <span>Profil Pelanggan</span>
                                <span>↗</span>
                            </a>
                        </div>
                    </div>

                    <!-- Area Pesan (Scrollable) -->
                    <div id="chatMessagesArea" class="flex-1 p-6 overflow-y-auto space-y-4">
                        @forelse ($messages as $msg)
                            @if ($msg->is_admin)
                                <!-- Pesan dari Admin -->
                                <div class="flex justify-end items-end gap-2">
                                    <div class="max-w-md">
                                        <div class="bg-amber-800 text-white rounded-2xl rounded-br-none p-3.5 shadow-xs text-xs leading-relaxed">
                                            @if ($msg->attachment)
                                                <a href="{{ asset('storage/' . $msg->attachment) }}" target="_blank" class="block {{ $msg->message ? 'mb-2' : '' }}">
                                                    <img src="{{ asset('storage/' . $msg->attachment) }}" alt="Lampiran" class="max-h-52 rounded-xl object-cover">
                                                </a>
                                            @endif
                                            {{ $msg->message }}
                                        </div>
                                        <div class="flex justify-end items-center gap-1 mt-1 text-[10px] text-stone-400">
                                            <span>Anda (Admin)</span> &bull; <span>{{ $msg->created_at->format('H:i') }}</span>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <!-- Pesan dari Pelanggan -->
                                <div class="flex justify-start items-end gap-2">
                                    <div class="w-7 h-7 rounded-full bg-stone-800 text-white text-[10px] font-bold flex items-center justify-center shrink-0 mb-4">
                                        {{ strtoupper(substr($selectedCustomer->name, 0, 1)) }}
                                    </div>
                                    <div class="max-w-md">
                                        <div class="bg-white border border-stone-200 text-stone-800 rounded-2xl rounded-bl-none p-3.5 shadow-xs text-xs leading-relaxed">
                                            @if ($msg->attachment)
                                                <a href="{{ asset('storage/' . $msg->attachment) }}" target="_blank" class="block {{ $msg->message ? 'mb-2' : '' }}">
                                                    <img src="{{ asset('storage/' . $msg->attachment) }}" alt="Lampiran" class="max-h-52 rounded-xl object-cover">
                                                </a>
                                            @endif
                                            {{ $msg->message }}
                                        </div>
                                        <div class="flex items-center gap-1 mt-1 text-[10px] text-stone-400">
                                            <span>{{ $selectedCustomer->name }}</span> &bull; <span>{{ $msg->created_at->format('H:i') }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @empty
                            <div id="noMessagesPlaceholder" class="h-full flex flex-col items-center justify-center text-center p-8 text-stone-400">
                                <div class="w-12 h-12 rounded-full bg-stone-100 flex items-center justify-center text-xl mb-2">💬</div>
                                <p class="text-xs">Belum ada percakapan dengan {{ $selectedCustomer->name }}.</p>
                                <p class="text-[11px] text-stone-400 mt-1">Kirim pesan pertama untuk menyapa pelanggan.</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- Input Bar Balasan -->
                    <div class="p-4 border-t border-stone-200 bg-white shrink-0">
                        <form id="adminReplyForm" class="flex items-center gap-2">
                            <input type="text"
                                   id="replyInput"
                                   placeholder="Ketik balasan untuk {{ $selectedCustomer->name }}..."
                                   autocomplete="off"
                                   required
                                   class="flex-1 rounded-lg border border-stone-300 p-3 text-xs outline-none focus:border-amber-700 bg-stone-50 focus:bg-white transition">
                            
                            <button type="submit"
                                    id="replyBtn"
                                    class="rounded-lg bg-stone-900 px-5 py-3 text-xs font-semibold uppercase tracking-wider text-white hover:bg-amber-800 transition flex items-center gap-2 shrink-0">
                                <span>Kirim</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </button>
                        </form>
                    </div>

                @else
                    <!-- Jika belum ada pelanggan yang dipilih -->
                    <div class="h-full flex flex-col items-center justify-center text-center p-8 text-stone-400">
                        <div class="w-16 h-16 rounded-full bg-stone-100 flex items-center justify-center text-3xl mb-3">💬</div>
                        <h3 class="font-serif text-lg font-bold text-stone-700">Pilih Percakapan Pelanggan</h3>
                        <p class="text-xs text-stone-400 max-w-sm mt-1">
                            Pilih salah satu pelanggan dari daftar di sebelah kiri untuk membaca dan membalas pesan secara live.
                        </p>
                    </div>
                @endif
            </div>

        </div>
    </main>
</div>

@if ($selectedCustomer)
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const selectedCustomerId = {{ $selectedCustomer->id }};
        const messagesArea = document.getElementById('chatMessagesArea');
        const replyForm = document.getElementById('adminReplyForm');
        const replyInput = document.getElementById('replyInput');
        const replyBtn = document.getElementById('replyBtn');
        const customerSearch = document.getElementById('customerSearch');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        // Scroll to bottom helper
        const scrollToBottom = () => {
            if (messagesArea) {
                messagesArea.scrollTop = messagesArea.scrollHeight;
            }
        };
        scrollToBottom();

        // Search customer in sidebar list
        if (customerSearch) {
            customerSearch.addEventListener('input', function (e) {
                const query = e.target.value.toLowerCase().trim();
                document.querySelectorAll('.conversation-item').forEach(item => {
                    const name = item.dataset.customerName || '';
                    const email = item.dataset.customerEmail || '';
                    if (name.includes(query) || email.includes(query)) {
                        item.classList.remove('hidden');
                    } else {
                        item.classList.add('hidden');
                    }
                });
            });
        }

        // Render messages
        const renderMessages = (messages) => {
            if (!messages || messages.length === 0) return;
            
            const placeholder = document.getElementById('noMessagesPlaceholder');
            if (placeholder) placeholder.remove();

            let html = '';
            messages.forEach(msg => {
                const attachmentHtml = msg.attachment
                    ? `<a href="${escapeHtml(msg.attachment)}" target="_blank" class="block ${msg.message ? 'mb-2' : ''}">
                           <img src="${escapeHtml(msg.attachment)}" alt="Lampiran" class="max-h-52 rounded-xl object-cover border border-black/10">
                       </a>`
                    : '';
                const textHtml = msg.message ? `<div>${escapeHtml(msg.message)}</div>` : '';

                if (msg.is_admin) {
                    html += `
                        <div class="flex justify-end items-end gap-2">
                            <div class="max-w-md">
                                <div class="bg-amber-800 text-white rounded-2xl rounded-br-none p-3.5 shadow-xs text-xs leading-relaxed">
                                    ${attachmentHtml}${textHtml}
                                </div>
                                <div class="flex justify-end items-center gap-1 mt-1 text-[10px] text-stone-400">
                                    <span>Anda (Admin)</span> &bull; <span>${msg.time}</span>
                                </div>
                            </div>
                        </div>
                    `;
                } else {
                    html += `
                        <div class="flex justify-start items-end gap-2">
                            <div class="w-7 h-7 rounded-full bg-stone-800 text-white text-[10px] font-bold flex items-center justify-center shrink-0 mb-4">
                                {{ strtoupper(substr($selectedCustomer->name, 0, 1)) }}
                            </div>
                            <div class="max-w-md">
                                <div class="bg-white border border-stone-200 text-stone-800 rounded-2xl rounded-bl-none p-3.5 shadow-xs text-xs leading-relaxed">
                                    ${attachmentHtml}${textHtml}
                                </div>
                                <div class="flex items-center gap-1 mt-1 text-[10px] text-stone-400">
                                    <span>{{ $selectedCustomer->name }}</span> &bull; <span>${msg.time}</span>
                                </div>
                            </div>
                        </div>
                    `;
                }
            });

            // Only update DOM if content changed or message count increased
            if (messagesArea.dataset.count != messages.length) {
                messagesArea.dataset.count = messages.length;
                messagesArea.innerHTML = html;
                scrollToBottom();
            }
        };

        const escapeHtml = (text) => {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        };

        // Poll messages every 3 seconds
        const fetchMessages = () => {
            fetch(`/admin/chat/${selectedCustomerId}/messages`)
                .then(res => res.json())
                .then(data => {
                    if (data && data.messages) {
                        renderMessages(data.messages);
                    }
                })
                .catch(err => console.error('Error fetching admin chat messages:', err));
        };

        const pollInterval = setInterval(fetchMessages, 3000);

        // Send reply
        replyForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const text = replyInput.value.trim();
            if (!text) return;

            replyBtn.disabled = true;
            replyBtn.classList.add('opacity-70');

            fetch(`/admin/chat/${selectedCustomerId}/reply`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ message: text })
            })
            .then(res => res.json())
            .then(data => {
                replyBtn.disabled = false;
                replyBtn.classList.remove('opacity-70');
                if (data.success) {
                    replyInput.value = '';
                    fetchMessages();
                }
            })
            .catch(err => {
                replyBtn.disabled = false;
                replyBtn.classList.remove('opacity-70');
                console.error('Error sending reply:', err);
            });
        });
    });
</script>
@endif

</body>
</html>
