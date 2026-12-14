<!-- FLOATING LIVE CHAT WIDGET WITH AI CHATBOT & ADMIN HANDOFF -->
<div id="lumeaChatContainer" class="fixed bottom-6 right-6 z-50 font-sans">
    
    <!-- FLOATING BUTTON -->
    <button type="button"
            id="floatingChatBtn"
            class="group flex items-center gap-2.5 rounded-full bg-stone-900 px-4 py-3 text-white shadow-2xl border border-amber-600/40 hover:bg-amber-800 transition duration-300 hover:scale-105">
        <span class="flex h-3 w-3 relative">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
        </span>
        <svg class="w-5 h-5 text-amber-300 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
        </svg>
        <span class="text-xs font-semibold uppercase tracking-wider">Live Chat</span>
    </button>

    <!-- FLOATING CHAT BOX -->
    <div id="lumeaChatBox"
         class="hidden absolute bottom-16 right-0 w-[92vw] sm:w-96 bg-white rounded-2xl shadow-2xl border border-stone-200 overflow-hidden flex flex-col h-[540px] max-h-[82vh]">
        
        <!-- HEADER -->
        <div class="bg-stone-950 p-4 text-white flex items-center justify-between shrink-0 border-b border-amber-900/30">
            <div class="flex items-center gap-3">
                <div id="chatHeaderAvatar" class="w-9 h-9 rounded-full bg-amber-700 text-white font-serif font-bold text-xs flex items-center justify-center shrink-0 shadow-inner">
                    🤖
                </div>
                <div>
                    <h3 id="chatHeaderTitle" class="font-serif text-sm font-bold tracking-wider text-white">LUMÉA Assistant</h3>
                    <p id="chatHeaderSubtitle" class="text-[10px] text-emerald-400 flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 inline-block"></span>
                        AI Chatbot • Selalu Online
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span id="chatModeBadge" class="bg-amber-500/20 text-amber-300 text-[9px] font-bold px-2 py-0.5 rounded-full uppercase">AI</span>
                <button type="button"
                        id="closeLumeaChat"
                        class="text-stone-400 hover:text-white p-1 rounded-lg hover:bg-stone-800 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        @auth
            <!-- MODE SWITCHER: AI BOT vs ADMIN CS -->
            <div class="bg-stone-100 px-3 py-2 border-b border-stone-200 flex items-center gap-2 shrink-0">
                <button type="button"
                        id="btnModeAI"
                        onclick="setChatMode('ai')"
                        class="flex-1 py-1.5 px-2.5 rounded-lg text-[11px] font-semibold transition flex items-center justify-center gap-1.5 bg-stone-900 text-white shadow-xs">
                    <span>🤖</span>
                    <span>AI Bot</span>
                </button>
                <button type="button"
                        id="btnModeAdmin"
                        onclick="setChatMode('admin')"
                        class="flex-1 py-1.5 px-2.5 rounded-lg text-[11px] font-semibold transition flex items-center justify-center gap-1.5 bg-white text-stone-600 border border-stone-200 hover:bg-amber-50 hover:text-amber-900">
                    <span>👩‍💼</span>
                    <span>Chat Admin</span>
                </button>
            </div>

            <!-- CHAT AREA -->
            <div id="userChatMessages" class="flex-1 p-4 overflow-y-auto space-y-3 bg-stone-50 text-xs">
                <div class="text-center py-4 text-stone-400 text-[11px]">
                    Memuat percakapan...
                </div>
            </div>

            <!-- TYPING INDICATOR -->
            <div id="chatTypingIndicator" class="hidden px-4 py-2 bg-stone-50 border-t border-stone-100">
                <div class="flex items-center gap-2">
                    <div class="w-5 h-5 rounded-full bg-stone-900 text-amber-300 font-bold text-[8px] flex items-center justify-center shrink-0">🤖</div>
                    <div class="flex gap-1 items-center">
                        <span class="w-1.5 h-1.5 bg-stone-400 rounded-full animate-bounce" style="animation-delay:0ms"></span>
                        <span class="w-1.5 h-1.5 bg-stone-400 rounded-full animate-bounce" style="animation-delay:150ms"></span>
                        <span class="w-1.5 h-1.5 bg-stone-400 rounded-full animate-bounce" style="animation-delay:300ms"></span>
                    </div>
                    <span class="text-[10px] text-stone-400">LUMÉA AI sedang mengetik...</span>
                </div>
            </div>

            <!-- ATTACHMENT PREVIEW -->
            <div id="chatAttachmentPreview" class="hidden px-3 py-2 bg-stone-50 border-t border-stone-200 shrink-0">
                <div class="flex items-center justify-between gap-2 bg-white border border-stone-200 rounded-xl p-1.5">
                    <div class="flex items-center gap-2 min-w-0">
                        <img id="chatAttachmentThumb" src="" alt="Preview" class="hidden w-10 h-10 rounded-lg object-cover shrink-0 border border-stone-200">
                        <span id="chatAttachmentIcon" class="hidden w-10 h-10 rounded-lg bg-stone-100 flex items-center justify-center text-lg shrink-0">📄</span>
                        <div class="min-w-0">
                            <p id="chatAttachmentName" class="text-[11px] font-semibold text-stone-700 truncate"></p>
                            <p class="text-[9px] text-stone-400">Siap dikirim bersama pesan</p>
                        </div>
                    </div>
                    <button type="button" id="removeChatAttachment" class="text-stone-400 hover:text-red-600 px-2 py-1 text-sm font-bold" title="Hapus lampiran">&times;</button>
                </div>
            </div>

            <!-- INPUT BAR -->
            <div class="p-3 bg-white border-t border-stone-200 shrink-0">
                <form id="userChatForm" class="flex items-center gap-2">
                    <input type="file" id="userChatAttachment" accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv,.zip" class="hidden">
                    <button type="button"
                            id="userChatAttachBtn"
                            title="Lampirkan foto atau file"
                            class="rounded-xl border border-stone-300 bg-stone-50 p-2.5 text-stone-600 hover:bg-amber-50 hover:text-amber-800 hover:border-amber-300 transition shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </button>

                    <input type="text"
                           id="userChatInput"
                           placeholder="Tanya tentang produk, order, promo..."
                           autocomplete="off"
                           class="flex-1 rounded-xl border border-stone-300 px-3.5 py-2.5 text-xs outline-none focus:border-amber-700 bg-stone-50 focus:bg-white text-stone-800 transition">
                    
                    <button type="submit"
                            id="userChatSendBtn"
                            class="rounded-xl bg-amber-800 p-2.5 text-white hover:bg-amber-900 transition shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </button>
                </form>
                <div id="chatFooterHint" class="text-[9px] text-stone-400 mt-1.5 text-center">
                    Dijawab oleh AI Chatbot • <button type="button" onclick="setChatMode('admin')" class="text-amber-800 font-semibold underline hover:text-amber-900">Hubungkan ke Admin CS</button>
                </div>
            </div>
        @else
            <!-- GUEST NOT LOGGED IN -->
            <div class="flex-1 p-6 flex flex-col items-center justify-center text-center bg-stone-50">
                <div class="w-14 h-14 rounded-full bg-amber-100 text-amber-800 flex items-center justify-center text-2xl mb-4 shadow-xs">
                    💬
                </div>
                <h4 class="font-serif text-base font-bold text-stone-900 mb-2">Halo! Ada yang bisa kami bantu?</h4>
                <p class="text-xs text-stone-500 leading-relaxed mb-6 max-w-xs">
                    Untuk menjamin privasi dan keamanan konsultasi Anda, silakan masuk ke akun LUMÉA Anda sebelum memulai Live Chat.
                </p>
                <a href="{{ route('login') }}"
                   class="w-full max-w-xs rounded-xl bg-stone-900 py-3 text-xs font-semibold uppercase tracking-wider text-white hover:bg-amber-800 transition shadow-sm text-center block">
                    Masuk / Login Akun
                </a>
                <p class="mt-4 text-[11px] text-stone-400">
                    Belum punya akun? <a href="{{ route('register') }}" class="text-amber-800 font-semibold underline">Daftar sekarang</a>
                </p>
            </div>
        @endauth

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const floatBtn = document.getElementById('floatingChatBtn');
        const chatBox = document.getElementById('lumeaChatBox');
        const closeBtn = document.getElementById('closeLumeaChat');
        const messagesDiv = document.getElementById('userChatMessages');
        const form = document.getElementById('userChatForm');
        const input = document.getElementById('userChatInput');
        const sendBtn = document.getElementById('userChatSendBtn');
        const typingIndicator = document.getElementById('chatTypingIndicator');
        const attachInput = document.getElementById('userChatAttachment');
        const attachBtn = document.getElementById('userChatAttachBtn');
        const attachPreview = document.getElementById('chatAttachmentPreview');
        const attachThumb = document.getElementById('chatAttachmentThumb');
        const attachName = document.getElementById('chatAttachmentName');
        const removeAttachBtn = document.getElementById('removeChatAttachment');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        const MODE_KEY = 'lumea_chat_mode';
        let chatMode = localStorage.getItem(MODE_KEY) || 'ai';
        let selectedFile = null;
        let pollTimer = null;

        const clearAttachment = () => {
            selectedFile = null;
            if (attachInput) attachInput.value = '';
            if (attachPreview) attachPreview.classList.add('hidden');
            if (attachThumb) attachThumb.src = '';
        };
        const attachIcon = document.getElementById('chatAttachmentIcon');

        if (attachBtn && attachInput) {
            attachBtn.addEventListener('click', () => attachInput.click());
            attachInput.addEventListener('change', (e) => {
                const file = e.target.files?.[0];
                if (!file) return;
                if (file.size > 5 * 1024 * 1024) {
                    alert('Ukuran file maksimal 5MB.');
                    clearAttachment();
                    return;
                }
                selectedFile = file;
                if (attachName) attachName.textContent = file.name;
                const isImg = file.type.startsWith('image/');
                if (attachThumb) {
                    attachThumb.classList.toggle('hidden', !isImg);
                    attachThumb.src = isImg ? URL.createObjectURL(file) : '';
                }
                if (attachIcon) attachIcon.classList.toggle('hidden', isImg);
                if (attachPreview) attachPreview.classList.remove('hidden');
            });
        }
        if (removeAttachBtn) removeAttachBtn.addEventListener('click', clearAttachment);

        const applyModeUI = (mode) => {
            chatMode = mode;
            localStorage.setItem(MODE_KEY, mode);

            const btnAI = document.getElementById('btnModeAI');
            const btnAdmin = document.getElementById('btnModeAdmin');
            const avatar = document.getElementById('chatHeaderAvatar');
            const title = document.getElementById('chatHeaderTitle');
            const subtitle = document.getElementById('chatHeaderSubtitle');
            const badge = document.getElementById('chatModeBadge');
            const footerHint = document.getElementById('chatFooterHint');

            if (!btnAI || !btnAdmin) return;

            if (mode === 'admin') {
                btnAdmin.className = 'flex-1 py-1.5 px-2.5 rounded-lg text-[11px] font-semibold transition flex items-center justify-center gap-1.5 bg-amber-800 text-white shadow-xs';
                btnAI.className = 'flex-1 py-1.5 px-2.5 rounded-lg text-[11px] font-semibold transition flex items-center justify-center gap-1.5 bg-white text-stone-600 border border-stone-200 hover:bg-stone-50';
                if (avatar) avatar.textContent = '👩‍💼';
                if (title) title.textContent = 'LUMÉA Admin CS';
                if (subtitle) subtitle.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-amber-400 inline-block"></span> Terhubung langsung ke Admin';
                if (badge) { badge.textContent = 'ADMIN'; badge.className = 'bg-emerald-500/20 text-emerald-300 text-[9px] font-bold px-2 py-0.5 rounded-full uppercase'; }
                if (input) input.placeholder = 'Ketik pesan untuk Admin LUMÉA...';
                if (footerHint) footerHint.innerHTML = 'Pesan dikirim langsung ke Admin • <button type="button" onclick="setChatMode(\'ai\')" class="text-amber-800 font-semibold underline hover:text-amber-900">Kembali ke AI Bot</button>';
            } else {
                btnAI.className = 'flex-1 py-1.5 px-2.5 rounded-lg text-[11px] font-semibold transition flex items-center justify-center gap-1.5 bg-stone-900 text-white shadow-xs';
                btnAdmin.className = 'flex-1 py-1.5 px-2.5 rounded-lg text-[11px] font-semibold transition flex items-center justify-center gap-1.5 bg-white text-stone-600 border border-stone-200 hover:bg-amber-50 hover:text-amber-900';
                if (avatar) avatar.textContent = '🤖';
                if (title) title.textContent = 'LUMÉA Assistant';
                if (subtitle) subtitle.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-emerald-400 inline-block"></span> AI Chatbot • Selalu Online';
                if (badge) { badge.textContent = 'AI'; badge.className = 'bg-amber-500/20 text-amber-300 text-[9px] font-bold px-2 py-0.5 rounded-full uppercase'; }
                if (input) input.placeholder = 'Tanya tentang produk, order, promo...';
                if (footerHint) footerHint.innerHTML = 'Dijawab oleh AI Chatbot • <button type="button" onclick="setChatMode(\'admin\')" class="text-amber-800 font-semibold underline hover:text-amber-900">Hubungkan ke Admin CS</button>';
            }
        };

        window.setChatMode = function (mode) {
            applyModeUI(mode);
            if (input) input.focus();
        };

        applyModeUI(chatMode);

        const toggleChat = () => {
            if (chatBox.classList.contains('hidden')) {
                chatBox.classList.remove('hidden');
                if (messagesDiv) {
                    fetchUserMessages();
                    pollTimer = setInterval(fetchUserMessages, 3000);
                }
                if (input) input.focus();
            } else {
                chatBox.classList.add('hidden');
                if (pollTimer) clearInterval(pollTimer);
            }
        };

        if (floatBtn) floatBtn.addEventListener('click', toggleChat);
        if (closeBtn) closeBtn.addEventListener('click', toggleChat);

        // Connect any external button
        document.querySelectorAll('#liveChatBtn, [data-open-chat]').forEach(el => {
            el.addEventListener('click', (e) => {
                e.preventDefault();
                if (chatBox.classList.contains('hidden')) toggleChat();
            });
        });

        const scrollToBottom = () => {
            if (messagesDiv) messagesDiv.scrollTop = messagesDiv.scrollHeight;
        };

        const escapeHtml = (text) => {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        };

        const formatMessage = (text) => {
            return escapeHtml(text).replace(/\n/g, '<br>');
        };

        const renderMessages = (messages) => {
            if (!messagesDiv) return;

            if (!messages || messages.length === 0) {
                messagesDiv.innerHTML = `
                    <div class="h-full flex flex-col items-center justify-center text-center p-6 text-stone-400">
                        <div class="w-10 h-10 rounded-full bg-stone-100 flex items-center justify-center text-lg mb-2">🤖</div>
                        <p class="font-serif font-bold text-stone-700 text-xs">Halo! Saya AI Asisten LUMÉA</p>
                        <p class="text-[11px] text-stone-500 mt-1">Tanyakan tentang produk, harga, cara order, atau hubungkan langsung ke Admin CS!</p>
                        <div class="mt-4 flex flex-wrap gap-1.5 justify-center">
                            <button onclick="quickChat('Hai, ada promo apa?')" class="bg-white border border-stone-200 rounded-full px-3 py-1 text-[10px] font-medium text-stone-600 hover:bg-amber-50 hover:border-amber-300 transition">🏷️ Promo</button>
                            <button onclick="quickChat('Lihat koleksi produk')" class="bg-white border border-stone-200 rounded-full px-3 py-1 text-[10px] font-medium text-stone-600 hover:bg-amber-50 hover:border-amber-300 transition">💎 Produk</button>
                            <button onclick="quickChat('Bagaimana cara pesan?')" class="bg-white border border-stone-200 rounded-full px-3 py-1 text-[10px] font-medium text-stone-600 hover:bg-amber-50 hover:border-amber-300 transition">🛒 Cara Order</button>
                            <button onclick="setChatMode('admin')" class="bg-amber-50 border border-amber-300 rounded-full px-3 py-1 text-[10px] font-semibold text-amber-900 hover:bg-amber-100 transition">👩‍💼 Chat Admin</button>
                        </div>
                    </div>
                `;
                return;
            }

            let html = '';
            messages.forEach(msg => {
                const gap = msg.message ? 'mb-2' : '';
                const attachmentHtml = !msg.attachment ? '' : (msg.attachment_is_image
                    ? `<a href="${escapeHtml(msg.attachment)}" target="_blank" class="block ${gap}">
                           <img src="${escapeHtml(msg.attachment)}" alt="Lampiran" class="max-h-44 max-w-full w-auto rounded-xl object-cover border border-black/10 hover:opacity-90 transition">
                       </a>`
                    : `<a href="${escapeHtml(msg.attachment)}" target="_blank" download="${escapeHtml(msg.attachment_name || '')}" class="flex items-center gap-2 rounded-xl bg-black/10 px-3 py-2 ${gap}">
                           <span>📄</span><span class="truncate underline">${escapeHtml(msg.attachment_name || 'Lampiran')}</span>
                       </a>`);
                const textHtml = msg.message ? `<div>${formatMessage(msg.message)}</div>` : '';

                if (msg.is_admin) {
                    html += `
                        <div class="flex items-start gap-2 mb-2">
                            <div class="w-6 h-6 rounded-full bg-stone-900 text-amber-300 font-bold text-[10px] flex items-center justify-center shrink-0 mt-0.5">
                                CS
                            </div>
                            <div class="max-w-[82%]">
                                <div class="bg-white border border-stone-200 text-stone-800 rounded-2xl rounded-tl-none p-3 shadow-xs text-xs leading-relaxed">
                                    ${attachmentHtml}${textHtml}
                                </div>
                                <span class="text-[9px] text-stone-400 block mt-0.5 ml-1">LUMÉA CS &bull; ${msg.time}</span>
                            </div>
                        </div>
                    `;
                } else {
                    html += `
                        <div class="flex justify-end mb-2">
                            <div class="max-w-[82%]">
                                <div class="bg-amber-800 text-white rounded-2xl rounded-tr-none p-3 shadow-xs text-xs leading-relaxed">
                                    ${attachmentHtml}${textHtml}
                                </div>
                                <span class="text-[9px] text-stone-400 block text-right mt-0.5 mr-1">Anda &bull; ${msg.time}</span>
                            </div>
                        </div>
                    `;
                }
            });

            if (messagesDiv.dataset.count != messages.length) {
                messagesDiv.dataset.count = messages.length;
                messagesDiv.innerHTML = html;
                scrollToBottom();
            }
        };

        const fetchUserMessages = () => {
            fetch('{{ route("chat.fetch") }}')
                .then(res => res.json())
                .then(data => {
                    if (data && data.authenticated && data.messages) {
                        renderMessages(data.messages);
                    }
                })
                .catch(err => console.error('Error fetching chat messages:', err));
        };

        window.quickChat = function(text) {
            if (input) { input.value = text; form.requestSubmit(); }
        };

        if (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                const text = input.value.trim();
                if (!text && !selectedFile) return;

                sendBtn.disabled = true;
                sendBtn.classList.add('opacity-70');

                if (chatMode === 'ai' && typingIndicator) {
                    typingIndicator.classList.remove('hidden');
                }

                const formData = new FormData();
                if (text) formData.append('message', text);
                formData.append('mode', chatMode);
                if (selectedFile) formData.append('attachment', selectedFile);

                fetch('{{ route("chat.store") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    sendBtn.disabled = false;
                    sendBtn.classList.remove('opacity-70');
                    if (typingIndicator) typingIndicator.classList.add('hidden');

                    if (data.success) {
                        input.value = '';
                        clearAttachment();
                        if (data.switch_to_mode === 'admin') {
                            applyModeUI('admin');
                        }
                        fetchUserMessages();
                    }
                })
                .catch(err => {
                    sendBtn.disabled = false;
                    sendBtn.classList.remove('opacity-70');
                    if (typingIndicator) typingIndicator.classList.add('hidden');
                    console.error('Error sending message:', err);
                });
            });
        }
    });
</script>
